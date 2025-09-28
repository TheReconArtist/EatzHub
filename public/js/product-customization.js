document.addEventListener('DOMContentLoaded', function() {
    // Toggle de la sección de personalización basado en el checkbox
    const isCustomizableCheckbox = document.getElementById('is_customizable');
    const customizationContainer = document.getElementById('customization-container');
    
    if (isCustomizableCheckbox) {
        isCustomizableCheckbox.addEventListener('change', function() {
            if (this.checked) {
                customizationContainer.classList.remove('hidden');
            } else {
                customizationContainer.classList.add('hidden');
            }
        });
    }
    
    // ========== OPCIONES ==========
    
    // Modal de nueva opción
    const addOptionBtn = document.getElementById('add-option-btn');
    const optionModal = document.getElementById('option-modal');
    const closeOptionModal = document.getElementById('close-option-modal');
    const optionForm = document.getElementById('option-form');
    
    if (addOptionBtn) {
        addOptionBtn.addEventListener('click', function() {
            optionModal.classList.remove('hidden');
        });
    }
    
    if (closeOptionModal) {
        closeOptionModal.addEventListener('click', function() {
            optionModal.classList.add('hidden');
        });
    }
    
    // Manejar envío del formulario de opción
    if (optionForm) {
        optionForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(optionForm);
            const url = optionForm.getAttribute('action');
            
            fetch(url, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Crear elemento de opción
                    const optionsContainer = document.getElementById('options-container');
                    const noOptionsMsg = optionsContainer.querySelector('p.italic');
                    if (noOptionsMsg) {
                        noOptionsMsg.remove();
                    }
                    
                    const optionItem = document.createElement('div');
                    optionItem.className = 'option-item border border-gray-200 rounded-lg p-4';
                    optionItem.setAttribute('data-option-id', data.option.id);
                    
                    optionItem.innerHTML = `
                        <div class="flex justify-between items-start mb-2">
                            <div>
                                <h3 class="font-medium text-gray-800">${data.option.name}</h3>
                                ${data.option.description ? `<p class="text-sm text-gray-600">${data.option.description}</p>` : ''}
                            </div>
                            <div class="flex space-x-2">
                                <button type="button" class="add-value-btn text-sm text-green-600 hover:text-green-800" data-option-id="${data.option.id}">
                                    Añadir Valor
                                </button>
                                <button type="button" class="delete-option-btn text-sm text-red-600 hover:text-red-800" data-option-id="${data.option.id}">
                                    Eliminar
                                </button>
                            </div>
                        </div>
                        
                        <div class="text-xs text-gray-500 mb-2 flex space-x-4">
                            <span>Requerido: ${data.option.is_required ? 'Sí' : 'No'}</span>
                            <span>Mín: ${data.option.min_selections}</span>
                            <span>Máx: ${data.option.max_selections}</span>
                        </div>
                        
                        <div class="option-values-container mt-3 space-y-2">
                            <p class="text-sm text-gray-500 italic">No hay valores para esta opción.</p>
                        </div>
                    `;
                    
                    optionsContainer.appendChild(optionItem);
                    
                    // Agregar evento al botón de añadir valor
                    const addValueBtn = optionItem.querySelector('.add-value-btn');
                    addValueBtn.addEventListener('click', function() {
                        const optionId = this.getAttribute('data-option-id');
                        document.getElementById('option_id').value = optionId;
                        document.getElementById('value-modal').classList.remove('hidden');
                    });
                    
                    // Agregar evento al botón de eliminar
                    const deleteBtn = optionItem.querySelector('.delete-option-btn');
                    deleteBtn.addEventListener('click', function() {
                        if (confirm('¿Estás seguro de eliminar esta opción?')) {
                            const optionId = this.getAttribute('data-option-id');
                            
                            fetch(`/restaurant/products/options/${optionId}`, {
                                method: 'DELETE',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-Requested-With': 'XMLHttpRequest',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                                }
                            })
                            .then(response => response.json())
                            .then(data => {
                                if (data.success) {
                                    optionItem.remove();
                                } else {
                                    alert(data.error || 'Error al eliminar la opción');
                                }
                            })
                            .catch(error => {
                                console.error('Error:', error);
                                alert('Error al eliminar la opción');
                            });
                        }
                    });
                    
                    // Cerrar modal y limpiar formulario
                    optionModal.classList.add('hidden');
                    optionForm.reset();
                } else {
                    alert(data.error || 'Error al añadir la opción');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error al añadir la opción');
            });
        });
    }
    
    // ========== VALORES ==========
    
    // Agregar eventos a botones existentes de añadir valor
    document.querySelectorAll('.add-value-btn').forEach(button => {
        button.addEventListener('click', function() {
            const optionId = this.getAttribute('data-option-id');
            document.getElementById('option_id').value = optionId;
            document.getElementById('value-modal').classList.remove('hidden');
        });
    });

    // Modal de nuevo valor
    const valueModal = document.getElementById('value-modal');
    const closeValueModal = document.getElementById('close-value-modal');
    const valueForm = document.getElementById('value-form');
    
    if (closeValueModal) {
        closeValueModal.addEventListener('click', function() {
            valueModal.classList.add('hidden');
        });
    }

    // Manejar envío del formulario de valor
    if (valueForm) {
        valueForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(valueForm);
            const optionId = formData.get('option_id');
            
            fetch(`/restaurant/products/options/${optionId}/values`, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Buscar el contenedor de valores
                    const optionItem = document.querySelector(`.option-item[data-option-id="${optionId}"]`);
                    const valuesContainer = optionItem.querySelector('.option-values-container');
                    
                    // Eliminar mensaje de "No hay valores" si existe
                    const noValuesMsg = valuesContainer.querySelector('p.italic');
                    if (noValuesMsg) {
                        noValuesMsg.remove();
                    }
                    
                    // Crear elemento de valor
                    const valueItem = document.createElement('div');
                    valueItem.className = 'option-value-item flex justify-between items-center p-2 bg-gray-50 rounded';
                    valueItem.setAttribute('data-value-id', data.value.id);
                    
                    valueItem.innerHTML = `
                        <div>
                            <span class="font-medium">${data.value.name}</span>
                            ${data.value.price_adjustment > 0 ? `<span class="text-sm text-gray-600 ml-2">+$${parseFloat(data.value.price_adjustment).toFixed(2)}</span>` : ''}
                            ${data.value.is_default ? `<span class="text-xs text-indigo-600 ml-2">Predeterminado</span>` : ''}
                        </div>
                        <button type="button" class="delete-value-btn text-sm text-red-600 hover:text-red-800" data-value-id="${data.value.id}">
                            Eliminar
                        </button>
                    `;
                    
                    valuesContainer.appendChild(valueItem);
                    
                    // Agregar evento al botón de eliminar valor
                    const deleteValueBtn = valueItem.querySelector('.delete-value-btn');
                    deleteValueBtn.addEventListener('click', function() {
                        if (confirm('¿Estás seguro de eliminar este valor?')) {
                            const valueId = this.getAttribute('data-value-id');
                            
                            fetch(`/restaurant/products/values/${valueId}`, {
                                method: 'DELETE',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-Requested-With': 'XMLHttpRequest',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                                }
                            })
                            .then(response => response.json())
                            .then(data => {
                                if (data.success) {
                                    valueItem.remove();
                                    
                                    // Si no quedan valores, mostrar el mensaje de nuevo
                                    if (valuesContainer.children.length === 0) {
                                        valuesContainer.innerHTML = '<p class="text-sm text-gray-500 italic">No hay valores para esta opción.</p>';
                                    }
                                } else {
                                    alert(data.error || 'Error al eliminar el valor');
                                }
                            })
                            .catch(error => {
                                console.error('Error:', error);
                                alert('Error al eliminar el valor');
                            });
                        }
                    });
                    
                    // Cerrar modal y limpiar formulario
                    valueModal.classList.add('hidden');
                    valueForm.reset();
                } else {
                    alert(data.error || 'Error al añadir el valor');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error al añadir el valor');
            });
        });
    }
    
    // Agregar eventos a botones existentes de eliminar valor
    document.querySelectorAll('.delete-value-btn').forEach(button => {
        button.addEventListener('click', function() {
            if (confirm('¿Estás seguro de eliminar este valor?')) {
                const valueId = this.getAttribute('data-value-id');
                const valueItem = this.closest('.option-value-item');
                const valuesContainer = valueItem.parentElement;
                
                fetch(`/restaurant/products/values/${valueId}`, {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        valueItem.remove();
                        
                        // Si no quedan valores, mostrar el mensaje
                        if (valuesContainer.children.length === 0) {
                            valuesContainer.innerHTML = '<p class="text-sm text-gray-500 italic">No hay valores para esta opción.</p>';
                        }
                    } else {
                        alert(data.error || 'Error al eliminar el valor');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error al eliminar el valor');
                });
            }
        });
    });
    
    // ========== GRUPOS DE INGREDIENTES ==========
    
    // Modal de nuevo grupo
    const addGroupBtn = document.getElementById('add-group-btn');
    const groupModal = document.getElementById('group-modal');
    const closeGroupModal = document.getElementById('close-group-modal');
    const groupForm = document.getElementById('group-form');
    
    if (addGroupBtn) {
        addGroupBtn.addEventListener('click', function() {
            groupModal.classList.remove('hidden');
        });
    }
    
    if (closeGroupModal) {
        closeGroupModal.addEventListener('click', function() {
            groupModal.classList.add('hidden');
        });
    }
    
    // Manejar envío del formulario de grupo
    if (groupForm) {
        groupForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(groupForm);
            const url = groupForm.getAttribute('action');
            
            fetch(url, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Crear elemento de grupo
                    const groupsContainer = document.getElementById('groups-container');
                    const noGroupsMsg = groupsContainer.querySelector('p.italic');
                    if (noGroupsMsg) {
                        noGroupsMsg.remove();
                    }
                    
                    const groupItem = document.createElement('div');
                    groupItem.className = 'group-item border border-gray-200 rounded-lg p-4';
                    groupItem.setAttribute('data-group-id', data.group.id);
                    
                    groupItem.innerHTML = `
                        <div class="flex justify-between items-start mb-2">
                            <div>
                                <h3 class="font-medium text-gray-800">${data.group.name}</h3>
                                ${data.group.description ? `<p class="text-sm text-gray-600">${data.group.description}</p>` : ''}
                            </div>
                            <div class="flex space-x-2">
                                <button type="button" class="add-ingredient-btn text-sm text-green-600 hover:text-green-800" data-group-id="${data.group.id}">
                                    Añadir Ingrediente
                                </button>
                                <button type="button" class="delete-group-btn text-sm text-red-600 hover:text-red-800" data-group-id="${data.group.id}">
                                    Eliminar
                                </button>
                            </div>
                        </div>
                        
                        <div class="text-xs text-gray-500 mb-2 flex space-x-4">
                            <span>Requerido: ${data.group.is_required ? 'Sí' : 'No'}</span>
                            <span>Mín: ${data.group.min_selections}</span>
                            <span>Máx: ${data.group.max_selections == 0 ? 'Sin límite' : data.group.max_selections}</span>
                        </div>
                        
                        <div class="ingredients-container mt-3 space-y-2">
                            <p class="text-sm text-gray-500 italic">No hay ingredientes en este grupo.</p>
                        </div>
                    `;
                    
                    groupsContainer.appendChild(groupItem);
                    
                    // Agregar evento al botón de añadir ingrediente
                    const addIngredientBtn = groupItem.querySelector('.add-ingredient-btn');
                    addIngredientBtn.addEventListener('click', function() {
                        const groupId = this.getAttribute('data-group-id');
                        document.getElementById('group_id').value = groupId;
                        document.getElementById('ingredient-form').setAttribute('action', `/restaurant/products/groups/${groupId}/ingredients`);
                        document.getElementById('ingredient-modal').classList.remove('hidden');
                    });
                    
                    // Agregar evento al botón de eliminar grupo
                    const deleteGroupBtn = groupItem.querySelector('.delete-group-btn');
                    deleteGroupBtn.addEventListener('click', function() {
                        if (confirm('¿Estás seguro de eliminar este grupo y todos sus ingredientes?')) {
                            const groupId = this.getAttribute('data-group-id');
                            
                            fetch(`/restaurant/products/groups/${groupId}`, {
                                method: 'DELETE',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-Requested-With': 'XMLHttpRequest',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                                }
                            })
                            .then(response => response.json())
                            .then(data => {
                                if (data.success) {
                                    groupItem.remove();
                                    
                                    // Si no quedan grupos, mostrar el mensaje
                                    if (groupsContainer.children.length === 0) {
                                        groupsContainer.innerHTML = '<p class="text-gray-500 italic">No hay grupos de personalización configurados para este producto.</p>';
                                    }
                                } else {
                                    alert(data.error || 'Error al eliminar el grupo');
                                }
                            })
                            .catch(error => {
                                console.error('Error:', error);
                                alert('Error al eliminar el grupo');
                            });
                        }
                    });
                    
                    // Cerrar modal y limpiar formulario
                    groupModal.classList.add('hidden');
                    groupForm.reset();
                } else {
                    alert(data.error || 'Error al añadir el grupo');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error al añadir el grupo');
            });
        });
    }
    
    // Agregar eventos a botones existentes de añadir ingrediente
    document.querySelectorAll('.add-ingredient-btn').forEach(button => {
        button.addEventListener('click', function() {
            const groupId = this.getAttribute('data-group-id');
            document.getElementById('group_id').value = groupId;
            document.getElementById('ingredient-form').setAttribute('action', `/restaurant/products/groups/${groupId}/ingredients`);
            document.getElementById('ingredient-modal').classList.remove('hidden');
        });
    });
    
    // Agregar eventos a botones existentes de eliminar grupo
    document.querySelectorAll('.delete-group-btn').forEach(button => {
        button.addEventListener('click', function() {
            if (confirm('¿Estás seguro de eliminar este grupo y todos sus ingredientes?')) {
                const groupId = this.getAttribute('data-group-id');
                const groupItem = this.closest('.group-item');
                const groupsContainer = groupItem.parentElement;
                
                fetch(`/restaurant/products/groups/${groupId}`, {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        groupItem.remove();
                        
                        // Si no quedan grupos, mostrar el mensaje
                        if (groupsContainer.children.length === 0) {
                            groupsContainer.innerHTML = '<p class="text-gray-500 italic">No hay grupos de personalización configurados para este producto.</p>';
                        }
                    } else {
                        alert(data.error || 'Error al eliminar el grupo');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error al eliminar el grupo');
                });
            }
        });
    });
    
    // ========== INGREDIENTES ==========
    
    // Modal de nuevo ingrediente
    const ingredientModal = document.getElementById('ingredient-modal');
    const closeIngredientModal = document.getElementById('close-ingredient-modal');
    const ingredientForm = document.getElementById('ingredient-form');
    
    if (closeIngredientModal) {
        closeIngredientModal.addEventListener('click', function() {
            ingredientModal.classList.add('hidden');
        });
    }
    
    // Manejar envío del formulario de ingrediente
    if (ingredientForm) {
        ingredientForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(ingredientForm);
            const url = ingredientForm.getAttribute('action');
            
            fetch(url, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Buscar el contenedor de ingredientes
                    const groupId = formData.get('group_id');
                    const groupItem = document.querySelector(`.group-item[data-group-id="${groupId}"]`);
                    const ingredientsContainer = groupItem.querySelector('.ingredients-container');
                    
                    // Eliminar mensaje de "No hay ingredientes" si existe
                    const noIngredientsMsg = ingredientsContainer.querySelector('p.italic');
                    if (noIngredientsMsg) {
                        noIngredientsMsg.remove();
                    }
                    
                    // Crear elemento de ingrediente
                    const ingredientItem = document.createElement('div');
                    ingredientItem.className = 'ingredient-item flex justify-between items-center p-2 bg-gray-50 rounded';
                    ingredientItem.setAttribute('data-ingredient-id', data.ingredient.id);
                    
                    let imageHtml = '';
                    if (data.ingredient.image) {
                        imageHtml = `<img src="/storage/${data.ingredient.image}" alt="${data.ingredient.name}" class="h-8 w-8 object-cover rounded mr-3">`;
                    }
                    
                    ingredientItem.innerHTML = `
                        <div class="flex items-center">
                            ${imageHtml}
                            <div>
                                <span class="font-medium">${data.ingredient.name}</span>
                                ${data.ingredient.price_adjustment != 0 ? `<span class="text-sm text-gray-600 ml-2">${data.ingredient.price_adjustment > 0 ? '+' : ''}$${parseFloat(data.ingredient.price_adjustment).toFixed(2)}</span>` : ''}
                                ${!data.ingredient.is_available ? `<span class="text-xs text-red-600 ml-2">No disponible</span>` : ''}
                                ${data.ingredient.is_default ? `<span class="text-xs text-indigo-600 ml-2">Predeterminado</span>` : ''}
                            </div>
                        </div>
                        <button type="button" class="delete-ingredient-btn text-sm text-red-600 hover:text-red-800" data-ingredient-id="${data.ingredient.id}">
                            Eliminar
                        </button>
                    `;
                    
                    ingredientsContainer.appendChild(ingredientItem);
                    
                    // Agregar evento al botón de eliminar ingrediente
                    const deleteIngredientBtn = ingredientItem.querySelector('.delete-ingredient-btn');
                    deleteIngredientBtn.addEventListener('click', function() {
                        if (confirm('¿Estás seguro de eliminar este ingrediente?')) {
                            const ingredientId = this.getAttribute('data-ingredient-id');
                            
                            fetch(`/restaurant/products/ingredients/${ingredientId}`, {
                                method: 'DELETE',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-Requested-With': 'XMLHttpRequest',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                                }
                            })
                            .then(response => response.json())
                            .then(data => {
                                if (data.success) {
                                    ingredientItem.remove();
                                    
                                    // Si no quedan ingredientes, mostrar el mensaje
                                    if (ingredientsContainer.children.length === 0) {
                                        ingredientsContainer.innerHTML = '<p class="text-sm text-gray-500 italic">No hay ingredientes en este grupo.</p>';
                                    }
                                } else {
                                    alert(data.error || 'Error al eliminar el ingrediente');
                                }
                            })
                            .catch(error => {
                                console.error('Error:', error);
                                alert('Error al eliminar el ingrediente');
                            });
                        }
                    });
                    
                    // Cerrar modal y limpiar formulario
                    ingredientModal.classList.add('hidden');
                    ingredientForm.reset();
                } else {
                    alert(data.error || 'Error al añadir el ingrediente');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error al añadir el ingrediente');
            });
        });
    }
    
    // Agregar eventos a botones existentes de eliminar ingrediente
    document.querySelectorAll('.delete-ingredient-btn').forEach(button => {
        button.addEventListener('click', function() {
            if (confirm('¿Estás seguro de eliminar este ingrediente?')) {
                const ingredientId = this.getAttribute('data-ingredient-id');
                const ingredientItem = this.closest('.ingredient-item');
                const ingredientsContainer = ingredientItem.parentElement;
                
                fetch(`/restaurant/products/ingredients/${ingredientId}`, {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        ingredientItem.remove();
                        
                        // Si no quedan ingredientes, mostrar el mensaje
                        if (ingredientsContainer.children.length === 0) {
                            ingredientsContainer.innerHTML = '<p class="text-sm text-gray-500 italic">No hay ingredientes en este grupo.</p>';
                        }
                    } else {
                        alert(data.error || 'Error al eliminar el ingrediente');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error al eliminar el ingrediente');
                });
            }
        });
    });
}); 