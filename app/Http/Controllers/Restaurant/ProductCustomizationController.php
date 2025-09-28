<?php

namespace App\Http\Controllers\Restaurant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductOption;
use App\Models\ProductOptionValue;
use App\Models\CustomizationGroup;
use App\Models\Ingredient;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use App\Models\Restaurant;

class ProductCustomizationController extends Controller
{
    /**
     * Mostrar la página de personalización de un producto
     */
    public function edit($productId)
    {
        $product = Product::with(['productOptions.optionValues', 'customizationGroups.ingredients'])
            ->findOrFail($productId);
            
        // Verificar que el producto pertenece al restaurante del usuario
        $restaurant = Restaurant::where('user_id', Auth::id())->first();
        $restaurantId = $restaurant ? $restaurant->id : null;
        
        if (!$restaurantId || $product->restaurant_id != $restaurantId) {
            return redirect()->route('restaurant.products.index')
                ->with('error', __('No tienes permiso para editar este producto.'));
        }
        
        return view('restaurant.products.customize', compact('product'));
    }
    
    /**
     * Guardar las opciones de personalización del producto
     */
    public function updateCustomization(Request $request, $productId)
    {
        $product = Product::findOrFail($productId);
        
        // Verificar que el producto pertenece al restaurante del usuario
        $restaurant = Restaurant::where('user_id', Auth::id())->first();
        $restaurantId = $restaurant ? $restaurant->id : null;
        
        if (!$restaurantId || $product->restaurant_id != $restaurantId) {
            return redirect()->route('restaurant.products.index')
                ->with('error', __('No tienes permiso para editar este producto.'));
        }
        
        // Actualizar la opción is_customizable
        $product->is_customizable = $request->boolean('is_customizable', false);
        $product->save();
        
        return redirect()->route('restaurant.products.customize.edit', $product->id)
            ->with('success', __('La configuración de personalización ha sido guardada.'));
    }
    
    /**
     * Añadir una nueva opción al producto (como tamaño o tipo de masa)
     */
    public function addOption(Request $request, $productId)
    {
        $product = Product::findOrFail($productId);
        
        // Verificar que el producto pertenece al restaurante del usuario
        $restaurant = Restaurant::where('user_id', Auth::id())->first();
        $restaurantId = $restaurant ? $restaurant->id : null;
        
        if (!$restaurantId || $product->restaurant_id != $restaurantId) {
            return response()->json(['error' => __('No tienes permiso para editar este producto.')], 403);
        }
        
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_required' => 'boolean',
            'min_selections' => 'required|integer|min:0',
            'max_selections' => 'required|integer|min:1',
        ]);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        
        $option = new ProductOption();
        $option->product_id = $product->id;
        $option->name = $request->name;
        $option->description = $request->description;
        $option->is_required = $request->boolean('is_required', false);
        $option->min_selections = $request->min_selections;
        $option->max_selections = $request->max_selections;
        $option->sort_order = ProductOption::where('product_id', $product->id)->max('sort_order') + 1;
        $option->save();
        
        return response()->json(['success' => true, 'option' => $option]);
    }
    
    /**
     * Añadir un valor a una opción (como "Pequeña", "Mediana", "Grande")
     */
    public function addOptionValue(Request $request, $optionId)
    {
        $option = ProductOption::findOrFail($optionId);
        
        // Verificar que la opción pertenece al restaurante del usuario
        $restaurant = Restaurant::where('user_id', Auth::id())->first();
        $restaurantId = $restaurant ? $restaurant->id : null;
        
        if (!$restaurantId || $option->product->restaurant_id != $restaurantId) {
            return response()->json(['error' => __('No tienes permiso para editar esta opción.')], 403);
        }
        
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price_adjustment' => 'required|numeric|min:0',
            'is_default' => 'boolean',
        ]);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        
        $value = new ProductOptionValue();
        $value->product_option_id = $option->id;
        $value->name = $request->name;
        $value->description = $request->description;
        $value->price_adjustment = $request->price_adjustment;
        $value->is_default = $request->boolean('is_default', false);
        $value->sort_order = ProductOptionValue::where('product_option_id', $option->id)->max('sort_order') + 1;
        $value->save();
        
        // Si este valor es el predeterminado, actualizar otros valores
        if ($value->is_default) {
            ProductOptionValue::where('product_option_id', $option->id)
                ->where('id', '!=', $value->id)
                ->update(['is_default' => false]);
        }
        
        return response()->json(['success' => true, 'value' => $value]);
    }
    
    /**
     * Añadir un grupo de personalización (como "Ingredientes", "Salsas")
     */
    public function addCustomizationGroup(Request $request, $productId)
    {
        $product = Product::findOrFail($productId);
        
        // Verificar que el producto pertenece al restaurante del usuario
        $restaurant = Restaurant::where('user_id', Auth::id())->first();
        $restaurantId = $restaurant ? $restaurant->id : null;
        
        if (!$restaurantId || $product->restaurant_id != $restaurantId) {
            return response()->json(['error' => __('No tienes permiso para editar este producto.')], 403);
        }
        
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_required' => 'boolean',
            'min_selections' => 'required|integer|min:0',
            'max_selections' => 'required|integer|min:0',
        ]);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        
        $group = new CustomizationGroup();
        $group->product_id = $product->id;
        $group->name = $request->name;
        $group->description = $request->description;
        $group->is_required = $request->boolean('is_required', false);
        $group->min_selections = $request->min_selections;
        $group->max_selections = $request->max_selections;
        $group->sort_order = CustomizationGroup::where('product_id', $product->id)->max('sort_order') + 1;
        $group->save();
        
        return response()->json(['success' => true, 'group' => $group]);
    }
    
    /**
     * Añadir un ingrediente a un grupo de personalización
     */
    public function addIngredient(Request $request, $groupId)
    {
        $group = CustomizationGroup::findOrFail($groupId);
        
        // Verificar que el grupo pertenece al restaurante del usuario
        $restaurant = Restaurant::where('user_id', Auth::id())->first();
        $restaurantId = $restaurant ? $restaurant->id : null;
        
        if (!$restaurantId || $group->product->restaurant_id != $restaurantId) {
            return response()->json(['error' => __('No tienes permiso para editar este grupo.')], 403);
        }
        
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price_adjustment' => 'required|numeric',
            'image' => 'nullable|image|max:2048',
            'is_default' => 'boolean',
            'is_available' => 'boolean',
        ]);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        
        $ingredient = new Ingredient();
        $ingredient->customization_group_id = $group->id;
        $ingredient->name = $request->name;
        $ingredient->description = $request->description;
        $ingredient->price_adjustment = $request->price_adjustment;
        $ingredient->is_default = $request->boolean('is_default', false);
        $ingredient->is_available = $request->boolean('is_available', true);
        $ingredient->sort_order = Ingredient::where('customization_group_id', $group->id)->max('sort_order') + 1;
        
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('ingredients', 'public');
            $ingredient->image = $imagePath;
        }
        
        $ingredient->save();
        
        return response()->json(['success' => true, 'ingredient' => $ingredient]);
    }
    
    /**
     * Eliminar una opción del producto
     */
    public function deleteOption($optionId)
    {
        $option = ProductOption::findOrFail($optionId);
        
        // Verificar que la opción pertenece al restaurante del usuario
        $restaurant = Restaurant::where('user_id', Auth::id())->first();
        $restaurantId = $restaurant ? $restaurant->id : null;
        
        if (!$restaurantId || $option->product->restaurant_id != $restaurantId) {
            return response()->json(['error' => __('No tienes permiso para eliminar esta opción.')], 403);
        }
        
        $option->delete();
        
        return response()->json(['success' => true]);
    }
    
    /**
     * Eliminar un valor de opción
     */
    public function deleteOptionValue($valueId)
    {
        $value = ProductOptionValue::findOrFail($valueId);
        
        // Verificar que el valor pertenece al restaurante del usuario
        $restaurant = Restaurant::where('user_id', Auth::id())->first();
        $restaurantId = $restaurant ? $restaurant->id : null;
        
        if (!$restaurantId || $value->productOption->product->restaurant_id != $restaurantId) {
            return response()->json(['error' => __('No tienes permiso para eliminar este valor.')], 403);
        }
        
        $value->delete();
        
        return response()->json(['success' => true]);
    }
    
    /**
     * Eliminar un grupo de personalización
     */
    public function deleteCustomizationGroup($groupId)
    {
        $group = CustomizationGroup::findOrFail($groupId);
        
        // Verificar que el grupo pertenece al restaurante del usuario
        $restaurant = Restaurant::where('user_id', Auth::id())->first();
        $restaurantId = $restaurant ? $restaurant->id : null;
        
        if (!$restaurantId || $group->product->restaurant_id != $restaurantId) {
            return response()->json(['error' => __('No tienes permiso para eliminar este grupo.')], 403);
        }
        
        $group->delete();
        
        return response()->json(['success' => true]);
    }
    
    /**
     * Eliminar un ingrediente
     */
    public function deleteIngredient($ingredientId)
    {
        $ingredient = Ingredient::findOrFail($ingredientId);
        
        // Verificar que el ingrediente pertenece al restaurante del usuario
        $restaurant = Restaurant::where('user_id', Auth::id())->first();
        $restaurantId = $restaurant ? $restaurant->id : null;
        
        if (!$restaurantId || $ingredient->customizationGroup->product->restaurant_id != $restaurantId) {
            return response()->json(['error' => __('No tienes permiso para eliminar este ingrediente.')], 403);
        }
        
        // Eliminar imagen si existe
        if ($ingredient->image) {
            Storage::disk('public')->delete($ingredient->image);
        }
        
        $ingredient->delete();
        
        return response()->json(['success' => true]);
    }
    
    /**
     * Obtener datos de una opción de producto para editar
     */
    public function getProductOption($optionId)
    {
        try {
            $option = ProductOption::with('optionValues')->findOrFail($optionId);
            
            // Verificar que la opción pertenece al restaurante del usuario
            $restaurant = Restaurant::where('user_id', Auth::id())->first();
            $restaurantId = $restaurant ? $restaurant->id : null;
            
            if (!$restaurantId || $option->product->restaurant_id != $restaurantId) {
                return response()->json(['success' => false, 'error' => __('No tienes permiso para editar esta opción.')], 403);
            }
            
            // Asegurar que los valores tengan los campos necesarios
            $processedOptionValues = $option->optionValues->map(function($value) {
                return [
                    'id' => $value->id,
                    'name' => $value->name,
                    'price_adjustment' => $value->price_adjustment,
                    'is_default' => $value->is_default,
                    'sort_order' => $value->sort_order
                ];
            });
            
            $optionData = $option->toArray();
            $optionData['optionValues'] = $processedOptionValues;
            
            return response()->json([
                'success' => true, 
                'option' => $optionData
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false, 
                'error' => __('Error al cargar la opción: ') . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Obtener datos de un grupo de personalización para editar
     */
    public function getCustomizationGroup($groupId)
    {
        $group = CustomizationGroup::with('ingredients')->findOrFail($groupId);
        
        // Verificar que el grupo pertenece al restaurante del usuario
        $restaurant = Restaurant::where('user_id', Auth::id())->first();
        $restaurantId = $restaurant ? $restaurant->id : null;
        
        if (!$restaurantId || $group->product->restaurant_id != $restaurantId) {
            return response()->json(['success' => false, 'error' => __('No tienes permiso para editar este grupo.')], 403);
        }
        
        return response()->json(['success' => true, 'group' => $group]);
    }
    
    /**
     * Actualizar el orden de las opciones
     */
    public function updateOptionOrder(Request $request)
    {
        $restaurant = Restaurant::where('user_id', Auth::id())->first();
        $restaurantId = $restaurant ? $restaurant->id : null;
        
        $validator = Validator::make($request->all(), [
            'options' => 'required|array',
            'options.*' => 'required|integer|exists:product_options,id',
        ]);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        
        foreach ($request->options as $index => $optionId) {
            $option = ProductOption::find($optionId);
            
            // Verificar que la opción pertenece al restaurante del usuario
            if (!$option || $option->product->restaurant_id != $restaurantId) {
                continue;
            }
            
            $option->sort_order = $index;
            $option->save();
        }
        
        return response()->json(['success' => true]);
    }
    
    /**
     * Actualizar el orden de los valores de una opción
     */
    public function updateOptionValueOrder(Request $request)
    {
        $restaurant = Restaurant::where('user_id', Auth::id())->first();
        $restaurantId = $restaurant ? $restaurant->id : null;
        
        $validator = Validator::make($request->all(), [
            'values' => 'required|array',
            'values.*' => 'required|integer|exists:product_option_values,id',
        ]);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        
        foreach ($request->values as $index => $valueId) {
            $value = ProductOptionValue::find($valueId);
            
            // Verificar que el valor pertenece al restaurante del usuario
            if (!$value || $value->productOption->product->restaurant_id != $restaurantId) {
                continue;
            }
            
            $value->sort_order = $index;
            $value->save();
        }
        
        return response()->json(['success' => true]);
    }
    
    /**
     * Actualizar el orden de los grupos de personalización
     */
    public function updateGroupOrder(Request $request)
    {
        $restaurant = Restaurant::where('user_id', Auth::id())->first();
        $restaurantId = $restaurant ? $restaurant->id : null;
        
        $validator = Validator::make($request->all(), [
            'groups' => 'required|array',
            'groups.*' => 'required|integer|exists:customization_groups,id',
        ]);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        
        foreach ($request->groups as $index => $groupId) {
            $group = CustomizationGroup::find($groupId);
            
            // Verificar que el grupo pertenece al restaurante del usuario
            if (!$group || $group->product->restaurant_id != $restaurantId) {
                continue;
            }
            
            $group->sort_order = $index;
            $group->save();
        }
        
        return response()->json(['success' => true]);
    }
    
    /**
     * Actualizar el orden de los ingredientes
     */
    public function updateIngredientOrder(Request $request)
    {
        $restaurant = Restaurant::where('user_id', Auth::id())->first();
        $restaurantId = $restaurant ? $restaurant->id : null;
        
        $validator = Validator::make($request->all(), [
            'ingredients' => 'required|array',
            'ingredients.*' => 'required|integer|exists:ingredients,id',
        ]);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        
        foreach ($request->ingredients as $index => $ingredientId) {
            $ingredient = Ingredient::find($ingredientId);
            
            // Verificar que el ingrediente pertenece al restaurante del usuario
            if (!$ingredient || $ingredient->customizationGroup->product->restaurant_id != $restaurantId) {
                continue;
            }
            
            $ingredient->sort_order = $index;
            $ingredient->save();
        }
        
        return response()->json(['success' => true]);
    }
    
    /**
     * Actualizar opciones de un producto
     */
    public function updateOptions(Request $request, $productId)
    {
        $product = Product::findOrFail($productId);
        
        // Verificar que el producto pertenece al restaurante del usuario
        $restaurant = Restaurant::where('user_id', Auth::id())->first();
        $restaurantId = $restaurant ? $restaurant->id : null;
        
        if (!$restaurantId || $product->restaurant_id != $restaurantId) {
            return redirect()->route('restaurant.products.customize.edit', $product->id)
                ->with('error', __('No tienes permiso para editar este producto.'));
        }
        
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_required' => 'required|in:0,1',
            'min_selections' => 'required|integer|min:0',
            'max_selections' => 'required|integer|min:1',
            'sort_order' => 'nullable|integer|min:0',
            'option_id' => 'nullable|exists:product_options,id',
        ]);
        
        if ($validator->fails()) {
            return redirect()->route('restaurant.products.customize.edit', $product->id)
                ->withErrors($validator)
                ->withInput();
        }
        
        // Si existe option_id, actualizar la opción existente
        if ($request->filled('option_id')) {
            $option = ProductOption::findOrFail($request->option_id);
            
            // Verificar que la opción pertenece al restaurante del usuario
            if ($option->product->restaurant_id != $restaurantId) {
                return redirect()->route('restaurant.products.customize.edit', $product->id)
                    ->with('error', __('No tienes permiso para editar esta opción.'));
            }
            
            $option->name = $request->name;
            $option->description = $request->description;
            $option->is_required = $request->boolean('is_required', false);
            $option->min_selections = $request->min_selections;
            $option->max_selections = $request->max_selections;
            
            if ($request->filled('sort_order')) {
                $option->sort_order = $request->sort_order;
            }
            
            $option->save();
            
            // Procesar valores de la opción si se proporcionan
            if ($request->has('values')) {
                // IMPORTANTE: Obtener IDs de valores actuales enviados en el formulario
                $sentValueIds = [];
                foreach ($request->values as $valueData) {
                    if (isset($valueData['id']) && !empty($valueData['id'])) {
                        $sentValueIds[] = $valueData['id'];
                    }
                }
                
                // Eliminar valores que ya no están en la lista (fueron borrados del formulario)
                $option->optionValues()->whereNotIn('id', $sentValueIds)->delete();
                
                // Actualizar o crear valores
                foreach ($request->values as $index => $valueData) {
                    // Solo procesar valores que tienen nombre válido
                    if (empty($valueData['name']) || !is_string($valueData['name'])) {
                        continue;
                    }
                    
                    // Validar que el precio sea numérico
                    $price = 0;
                    if (isset($valueData['price']) && is_numeric($valueData['price'])) {
                        $price = (float) $valueData['price'];
                    }
                    
                    if (isset($valueData['id']) && !empty($valueData['id'])) {
                        // Actualizar valor existente
                        $value = ProductOptionValue::find($valueData['id']);
                        if ($value && $value->product_option_id == $option->id) {
                            $value->name = $valueData['name'];
                            $value->price_adjustment = $price;
                            $value->is_default = isset($valueData['is_default']) ? true : false;
                            $value->sort_order = $index;
                            $value->save();
                        }
                    } else {
                        // Crear nuevo valor
                        $value = new ProductOptionValue();
                        $value->product_option_id = $option->id;
                        $value->name = $valueData['name'];
                        $value->price_adjustment = $price;
                        $value->is_default = isset($valueData['is_default']) ? true : false;
                        $value->sort_order = $index;
                        $value->save();
                    }
                }
            } else {
                // Si no se enviaron valores, eliminar todos los valores existentes
                $option->optionValues()->delete();
            }
            
            return redirect()->route('restaurant.products.customize.edit', $product->id)
                ->with('success', __('Opción actualizada correctamente.'));
        } else {
            // Crear nueva opción
            $option = new ProductOption();
            $option->product_id = $product->id;
            $option->name = $request->name;
            $option->description = $request->description;
            $option->is_required = $request->boolean('is_required', false);
            $option->min_selections = $request->min_selections;
            $option->max_selections = $request->max_selections;
            $option->sort_order = $request->filled('sort_order') 
                ? $request->sort_order 
                : ProductOption::where('product_id', $product->id)->max('sort_order') + 1;
            $option->save();
            
            // Procesar valores de la opción si se proporcionan
            if ($request->has('values')) {
                foreach ($request->values as $index => $valueData) {
                    // Solo procesar valores que tienen nombre válido
                    if (empty($valueData['name']) || !is_string($valueData['name'])) {
                        continue;
                    }
                    
                    // Validar que el precio sea numérico
                    $price = 0;
                    if (isset($valueData['price']) && is_numeric($valueData['price'])) {
                        $price = (float) $valueData['price'];
                    }
                    
                    $value = new ProductOptionValue();
                    $value->product_option_id = $option->id;
                    $value->name = $valueData['name'];
                    $value->price_adjustment = $price;
                    $value->is_default = isset($valueData['is_default']) ? true : false;
                    $value->sort_order = $index;
                    $value->save();
                }
            }
            
            return redirect()->route('restaurant.products.customize.edit', $product->id)
                ->with('success', __('Opción creada correctamente.'));
        }
    }
    
    /**
     * Actualizar grupos de personalización de un producto
     */
    public function updateCustomizationGroups(Request $request, $productId)
    {
        $product = Product::findOrFail($productId);
        
        // Verificar que el producto pertenece al restaurante del usuario
        $restaurant = Restaurant::where('user_id', Auth::id())->first();
        $restaurantId = $restaurant ? $restaurant->id : null;
        
        if (!$restaurantId || $product->restaurant_id != $restaurantId) {
            return redirect()->route('restaurant.products.customize.edit', $product->id)
                ->with('error', __('No tienes permiso para editar este producto.'));
        }
        
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_required' => 'nullable|in:0,1',
            'min_selections' => 'required|integer|min:0',
            'max_selections' => 'required|integer|min:0',
            'sort_order' => 'nullable|integer|min:0',
            'group_id' => 'nullable|exists:customization_groups,id',
        ]);
        
        if ($validator->fails()) {
            return redirect()->route('restaurant.products.customize.edit', $product->id)
                ->withErrors($validator)
                ->withInput();
        }
        
        // Si existe group_id, actualizar el grupo existente
        if ($request->filled('group_id')) {
            $group = CustomizationGroup::findOrFail($request->group_id);
            
            // Verificar que el grupo pertenece al restaurante del usuario
            if ($group->product->restaurant_id != $restaurantId) {
                return redirect()->route('restaurant.products.customize.edit', $product->id)
                    ->with('error', __('No tienes permiso para editar este grupo.'));
            }
            
            $group->name = $request->name;
            $group->description = $request->description;
            $group->is_required = $request->boolean('is_required', false);
            $group->min_selections = $request->min_selections;
            $group->max_selections = $request->max_selections;
            
            if ($request->filled('sort_order')) {
                $group->sort_order = $request->sort_order;
            }
            
            $group->save();
            
            // Procesar ingredientes si se proporcionan
            if ($request->has('ingredients')) {
                foreach ($request->ingredients as $index => $ingredientData) {
                    if (isset($ingredientData['id'])) {
                        // Actualizar ingrediente existente
                        $ingredient = Ingredient::findOrFail($ingredientData['id']);
                        $ingredient->name = $ingredientData['name'];
                        $ingredient->price_adjustment = $ingredientData['price'];
                        $ingredient->is_default = isset($ingredientData['is_default']) ? true : false;
                        $ingredient->is_available = isset($ingredientData['is_available']) ? true : false;
                        $ingredient->sort_order = $index;
                        $ingredient->save();
                    } else {
                        // Crear nuevo ingrediente
                        $ingredient = new Ingredient();
                        $ingredient->customization_group_id = $group->id;
                        $ingredient->name = $ingredientData['name'];
                        $ingredient->price_adjustment = $ingredientData['price'];
                        $ingredient->is_default = isset($ingredientData['is_default']) ? true : false;
                        $ingredient->is_available = isset($ingredientData['is_available']) ? true : false;
                        $ingredient->sort_order = $index;
                        $ingredient->save();
                    }
                }
            }
            
            return redirect()->route('restaurant.products.customize.edit', $product->id)
                ->with('success', __('Grupo actualizado correctamente.'));
        } else {
            // Crear nuevo grupo
            $group = new CustomizationGroup();
            $group->product_id = $product->id;
            $group->name = $request->name;
            $group->description = $request->description;
            $group->is_required = $request->boolean('is_required', false);
            $group->min_selections = $request->min_selections;
            $group->max_selections = $request->max_selections;
            $group->sort_order = $request->filled('sort_order') 
                ? $request->sort_order 
                : CustomizationGroup::where('product_id', $product->id)->max('sort_order') + 1;
            $group->save();
            
            // Procesar ingredientes si se proporcionan
            if ($request->has('ingredients')) {
                foreach ($request->ingredients as $index => $ingredientData) {
                    $ingredient = new Ingredient();
                    $ingredient->customization_group_id = $group->id;
                    $ingredient->name = $ingredientData['name'];
                    $ingredient->price_adjustment = $ingredientData['price'];
                    $ingredient->is_default = isset($ingredientData['is_default']) ? true : false;
                    $ingredient->is_available = isset($ingredientData['is_available']) ? true : false;
                    $ingredient->sort_order = $index;
                    $ingredient->save();
                }
            }
            
            return redirect()->route('restaurant.products.customize.edit', $product->id)
                ->with('success', __('Grupo creado correctamente.'));
        }
    }
}
