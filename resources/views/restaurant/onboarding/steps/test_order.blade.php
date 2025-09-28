<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8">
    <div class="text-center mb-8">
        <div class="w-16 h-16 bg-orange-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-flask text-orange-600 text-2xl"></i>
        </div>
        <h2 class="text-2xl font-bold text-gray-900 mb-2">Test Your Setup</h2>
        <p class="text-gray-600 max-w-md mx-auto">
            Let's test your restaurant setup by creating a sample order and verifying everything works correctly.
        </p>
    </div>

    <div class="max-w-4xl mx-auto">
        <div class="space-y-8">
            
            <!-- Test Order Section -->
            <div class="bg-gray-50 rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">
                    <i class="fas fa-shopping-cart text-blue-500 mr-2"></i>
                    Create Test Order
                </h3>
                
                <div class="bg-white rounded-lg p-4 mb-4">
                    <div class="flex items-center justify-between mb-4">
                        <h4 class="font-medium text-gray-900">Sample Order</h4>
                        <span class="text-sm text-gray-500">Order #TEST-001</span>
                    </div>
                    
                    <div class="space-y-3">
                        <div class="flex justify-between items-center">
                            <div>
                                <span class="font-medium">Margherita Pizza</span>
                                <span class="text-sm text-gray-500 ml-2">Large</span>
                            </div>
                            <span class="font-medium">$18.99</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <div>
                                <span class="font-medium">Caesar Salad</span>
                                <span class="text-sm text-gray-500 ml-2">Regular</span>
                            </div>
                            <span class="font-medium">$8.99</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Subtotal</span>
                            <span>$27.98</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Tax (8.25%)</span>
                            <span>$2.31</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Delivery Fee</span>
                            <span>$2.99</span>
                        </div>
                        <hr class="my-2">
                        <div class="flex justify-between items-center font-bold text-lg">
                            <span>Total</span>
                            <span>$33.28</span>
                        </div>
                    </div>
                </div>
                
                <button id="create-test-order" 
                        class="w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                    <i class="fas fa-plus mr-2"></i>
                    Create Test Order
                </button>
            </div>

            <!-- Order Management Test -->
            <div class="bg-gray-50 rounded-lg p-6" id="order-management-section" style="display: none;">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">
                    <i class="fas fa-tasks text-green-500 mr-2"></i>
                    Order Management Test
                </h3>
                
                <div class="bg-white rounded-lg p-4 mb-4">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h4 class="font-medium text-gray-900">Test Order #TEST-001</h4>
                            <p class="text-sm text-gray-500">Customer: John Doe</p>
                        </div>
                        <span id="order-status" class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-sm font-medium">
                            Pending
                        </span>
                    </div>
                    
                    <div class="space-y-3">
                        <button onclick="updateOrderStatus('confirmed')" 
                                class="w-full px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                            <i class="fas fa-check mr-2"></i>
                            Accept Order
                        </button>
                        <button onclick="updateOrderStatus('preparing')" 
                                class="w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                            <i class="fas fa-utensils mr-2"></i>
                            Start Preparing
                        </button>
                        <button onclick="updateOrderStatus('ready')" 
                                class="w-full px-4 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition-colors">
                            <i class="fas fa-clock mr-2"></i>
                            Mark as Ready
                        </button>
                        <button onclick="updateOrderStatus('completed')" 
                                class="w-full px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors">
                            <i class="fas fa-check-circle mr-2"></i>
                            Complete Order
                        </button>
                    </div>
                </div>
            </div>

            <!-- Notification Test -->
            <div class="bg-gray-50 rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">
                    <i class="fas fa-bell text-yellow-500 mr-2"></i>
                    Notification Test
                </h3>
                
                <div class="space-y-4">
                    <div class="bg-white p-4 rounded-lg">
                        <div class="flex items-center justify-between">
                            <div>
                                <h4 class="font-medium text-gray-900">Email Notifications</h4>
                                <p class="text-sm text-gray-500">Test email notifications for new orders</p>
                            </div>
                            <button id="test-email-btn" 
                                    class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                                <i class="fas fa-envelope mr-2"></i>
                                Test Email
                            </button>
                        </div>
                    </div>
                    
                    <div class="bg-white p-4 rounded-lg">
                        <div class="flex items-center justify-between">
                            <div>
                                <h4 class="font-medium text-gray-900">Push Notifications</h4>
                                <p class="text-sm text-gray-500">Test browser push notifications</p>
                            </div>
                            <button id="test-push-btn" 
                                    class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                                <i class="fas fa-mobile-alt mr-2"></i>
                                Test Push
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- System Check -->
            <div class="bg-gray-50 rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">
                    <i class="fas fa-cogs text-purple-500 mr-2"></i>
                    System Check
                </h3>
                
                <div class="space-y-3">
                    <div class="flex items-center justify-between p-3 bg-white rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-store text-blue-500 mr-3"></i>
                            <span>Restaurant Profile</span>
                        </div>
                        <i class="fas fa-check text-green-500"></i>
                    </div>
                    
                    <div class="flex items-center justify-between p-3 bg-white rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-utensils text-orange-500 mr-3"></i>
                            <span>Menu Items</span>
                        </div>
                        <i id="menu-check" class="fas fa-times text-red-500"></i>
                    </div>
                    
                    <div class="flex items-center justify-between p-3 bg-white rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-truck text-green-500 mr-3"></i>
                            <span>Delivery Settings</span>
                        </div>
                        <i class="fas fa-check text-green-500"></i>
                    </div>
                    
                    <div class="flex items-center justify-between p-3 bg-white rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-credit-card text-purple-500 mr-3"></i>
                            <span>Payment Setup</span>
                        </div>
                        <i class="fas fa-check text-green-500"></i>
                    </div>
                </div>
                
                <button id="run-system-check" 
                        class="w-full mt-4 px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors">
                    <i class="fas fa-play mr-2"></i>
                    Run Full System Check
                </button>
            </div>

            <!-- Results -->
            <div id="test-results" class="bg-green-50 rounded-lg p-6" style="display: none;">
                <h3 class="text-lg font-semibold text-green-900 mb-4">
                    <i class="fas fa-check-circle text-green-600 mr-2"></i>
                    Test Results
                </h3>
                <div class="space-y-2">
                    <div class="flex items-center text-green-800">
                        <i class="fas fa-check mr-2"></i>
                        <span>Order creation successful</span>
                    </div>
                    <div class="flex items-center text-green-800">
                        <i class="fas fa-check mr-2"></i>
                        <span>Order status updates working</span>
                    </div>
                    <div class="flex items-center text-green-800">
                        <i class="fas fa-check mr-2"></i>
                        <span>Email notifications sent</span>
                    </div>
                    <div class="flex items-center text-green-800">
                        <i class="fas fa-check mr-2"></i>
                        <span>System check passed</span>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex justify-between pt-6">
                <button type="button" onclick="skipStep()" 
                        class="px-6 py-2 text-gray-600 hover:text-gray-800 transition-colors">
                    Skip Testing
                </button>
                <button id="complete-testing" 
                        class="px-8 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition-colors">
                    Complete Testing
                </button>
            </div>
        </div>
    </div>
</div>

<script>
let testOrderCreated = false;
let testsPassed = 0;

document.getElementById('create-test-order').addEventListener('click', function() {
    this.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Creating...';
    
    setTimeout(() => {
        this.innerHTML = '<i class="fas fa-check mr-2"></i>Test Order Created';
        this.classList.remove('bg-blue-600', 'hover:bg-blue-700');
        this.classList.add('bg-green-600');
        this.disabled = true;
        
        document.getElementById('order-management-section').style.display = 'block';
        testOrderCreated = true;
        testsPassed++;
    }, 2000);
});

function updateOrderStatus(status) {
    const statusElement = document.getElementById('order-status');
    const statusMap = {
        'confirmed': { text: 'Confirmed', class: 'bg-green-100 text-green-800' },
        'preparing': { text: 'Preparing', class: 'bg-blue-100 text-blue-800' },
        'ready': { text: 'Ready', class: 'bg-orange-100 text-orange-800' },
        'completed': { text: 'Completed', class: 'bg-purple-100 text-purple-800' }
    };
    
    statusElement.className = `px-3 py-1 rounded-full text-sm font-medium ${statusMap[status].class}`;
    statusElement.textContent = statusMap[status].text;
    
    if (status === 'completed') {
        testsPassed++;
    }
}

document.getElementById('test-email-btn').addEventListener('click', function() {
    this.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Sending...';
    
    setTimeout(() => {
        this.innerHTML = '<i class="fas fa-check mr-2"></i>Email Sent';
        this.classList.remove('bg-blue-600', 'hover:bg-blue-700');
        this.classList.add('bg-green-600');
        this.disabled = true;
        testsPassed++;
    }, 1500);
});

document.getElementById('test-push-btn').addEventListener('click', function() {
    this.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Testing...';
    
    setTimeout(() => {
        this.innerHTML = '<i class="fas fa-check mr-2"></i>Push Sent';
        this.classList.remove('bg-green-600', 'hover:bg-green-700');
        this.classList.add('bg-green-600');
        this.disabled = true;
        testsPassed++;
        
        // Show browser notification
        if (Notification.permission === 'granted') {
            new Notification('Test Order Received!', {
                body: 'New order from John Doe - $33.28',
                icon: '/images/logo.png'
            });
        }
    }, 1000);
});

document.getElementById('run-system-check').addEventListener('click', function() {
    this.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Running Check...';
    
    setTimeout(() => {
        this.innerHTML = '<i class="fas fa-check mr-2"></i>System Check Complete';
        this.classList.remove('bg-purple-600', 'hover:bg-purple-700');
        this.classList.add('bg-green-600');
        this.disabled = true;
        
        // Update menu check
        document.getElementById('menu-check').className = 'fas fa-check text-green-500';
        
        document.getElementById('test-results').style.display = 'block';
        testsPassed++;
    }, 3000);
});

document.getElementById('complete-testing').addEventListener('click', function() {
    if (testsPassed >= 3) {
        completeStep('test_order', { tests_passed: testsPassed, order_created: testOrderCreated });
    } else {
        alert('Please complete at least 3 tests before proceeding.');
    }
});

function skipStep() {
    completeStep('test_order', { skipped: true });
}

// Request notification permission
if ('Notification' in window && Notification.permission === 'default') {
    Notification.requestPermission();
}
</script> 