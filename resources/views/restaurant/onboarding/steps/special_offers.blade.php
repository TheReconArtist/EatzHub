<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8">
    <div class="text-center mb-8">
        <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-tags text-red-600 text-2xl"></i>
        </div>
        <h2 class="text-2xl font-bold text-gray-900 mb-2">Create Special Offers</h2>
        <p class="text-gray-600 max-w-md mx-auto">
            Attract customers with special offers, discounts, and promotions to boost your initial sales.
        </p>
    </div>

    <div class="max-w-4xl mx-auto">
        <form id="special-offers-form" class="space-y-8">
            @csrf
            
            <!-- Quick Offer Templates -->
            <div class="bg-gray-50 rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">
                    <i class="fas fa-magic text-purple-500 mr-2"></i>
                    Quick Offer Templates
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <button type="button" onclick="applyTemplate('grand_opening')" 
                            class="p-4 bg-white border-2 border-gray-200 rounded-lg hover:border-red-500 transition-colors text-left">
                        <div class="flex items-center mb-2">
                            <i class="fas fa-star text-yellow-500 mr-2"></i>
                            <h4 class="font-medium text-gray-900">Grand Opening</h4>
                        </div>
                        <p class="text-sm text-gray-500">20% off first 50 orders</p>
                    </button>
                    
                    <button type="button" onclick="applyTemplate('free_delivery')" 
                            class="p-4 bg-white border-2 border-gray-200 rounded-lg hover:border-blue-500 transition-colors text-left">
                        <div class="flex items-center mb-2">
                            <i class="fas fa-truck text-blue-500 mr-2"></i>
                            <h4 class="font-medium text-gray-900">Free Delivery</h4>
                        </div>
                        <p class="text-sm text-gray-500">Free delivery on orders $25+</p>
                    </button>
                    
                    <button type="button" onclick="applyTemplate('bogo')" 
                            class="p-4 bg-white border-2 border-gray-200 rounded-lg hover:border-green-500 transition-colors text-left">
                        <div class="flex items-center mb-2">
                            <i class="fas fa-gift text-green-500 mr-2"></i>
                            <h4 class="font-medium text-gray-900">BOGO Deal</h4>
                        </div>
                        <p class="text-sm text-gray-500">Buy one, get one 50% off</p>
                    </button>
                </div>
            </div>

            <!-- Create Custom Offer -->
            <div class="bg-gray-50 rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">
                    <i class="fas fa-plus-circle text-blue-500 mr-2"></i>
                    Create Custom Offer
                </h3>
                
                <div class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Offer Title
                            </label>
                            <input type="text" id="offer_title" placeholder="e.g., Welcome Discount" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Offer Type
                            </label>
                            <select id="offer_type" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="percentage">Percentage Discount</option>
                                <option value="fixed">Fixed Amount Off</option>
                                <option value="free_delivery">Free Delivery</option>
                                <option value="bogo">Buy One Get One</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Discount Value
                            </label>
                            <div class="relative">
                                <input type="number" id="discount_value" min="1" max="100" placeholder="20" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <span id="discount_unit" class="absolute right-3 top-2 text-gray-500">%</span>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Minimum Order
                            </label>
                            <div class="relative">
                                <span class="absolute left-3 top-2 text-gray-500">$</span>
                                <input type="number" id="minimum_order" min="0" step="0.01" placeholder="25.00" 
                                       class="w-full pl-8 pr-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Start Date
                            </label>
                            <input type="date" id="start_date" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                End Date
                            </label>
                            <input type="date" id="end_date" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Description
                        </label>
                        <textarea id="offer_description" rows="3" placeholder="Describe your offer to customers..." 
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                    </div>
                </div>
                
                <button type="button" onclick="previewOffer()" 
                        class="mt-4 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                    <i class="fas fa-eye mr-2"></i>
                    Preview Offer
                </button>
            </div>

            <!-- Offer Preview -->
            <div id="offer-preview" class="bg-gradient-to-r from-red-500 to-pink-500 rounded-lg p-6 text-white" style="display: none;">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 id="preview-title" class="text-xl font-bold mb-2">Welcome Discount</h3>
                        <p id="preview-description" class="text-red-100 mb-2">Get started with our delicious food!</p>
                        <div class="flex items-center space-x-4">
                            <span id="preview-discount" class="text-2xl font-bold">20% OFF</span>
                            <span id="preview-minimum" class="text-red-100">on orders $25+</span>
                        </div>
                        <p class="text-red-100 text-sm mt-2">
                            Valid until: <span id="preview-end-date">Dec 31, 2024</span>
                        </p>
                    </div>
                    <div class="text-right">
                        <i class="fas fa-tags text-6xl text-red-200"></i>
                    </div>
                </div>
            </div>

            <!-- Marketing Tips -->
            <div class="bg-gray-50 rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">
                    <i class="fas fa-lightbulb text-yellow-500 mr-2"></i>
                    Marketing Tips
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="bg-white p-4 rounded-lg">
                        <h4 class="font-medium text-gray-900 mb-2">
                            <i class="fas fa-rocket text-blue-500 mr-2"></i>
                            Launch Strategy
                        </h4>
                        <p class="text-sm text-gray-600">
                            Start with a grand opening offer to attract initial customers and build momentum.
                        </p>
                    </div>
                    
                    <div class="bg-white p-4 rounded-lg">
                        <h4 class="font-medium text-gray-900 mb-2">
                            <i class="fas fa-clock text-orange-500 mr-2"></i>
                            Limited Time
                        </h4>
                        <p class="text-sm text-gray-600">
                            Create urgency with time-limited offers to encourage quick decisions.
                        </p>
                    </div>
                    
                    <div class="bg-white p-4 rounded-lg">
                        <h4 class="font-medium text-gray-900 mb-2">
                            <i class="fas fa-share text-green-500 mr-2"></i>
                            Social Media
                        </h4>
                        <p class="text-sm text-gray-600">
                            Share your offers on social media to reach a wider audience.
                        </p>
                    </div>
                    
                    <div class="bg-white p-4 rounded-lg">
                        <h4 class="font-medium text-gray-900 mb-2">
                            <i class="fas fa-users text-purple-500 mr-2"></i>
                            Customer Loyalty
                        </h4>
                        <p class="text-sm text-gray-600">
                            Use offers to build customer loyalty and encourage repeat orders.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Active Offers -->
            <div class="bg-gray-50 rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">
                    <i class="fas fa-list text-green-500 mr-2"></i>
                    Active Offers
                </h3>
                <div id="active-offers" class="space-y-3">
                    <div class="bg-white p-4 rounded-lg flex items-center justify-between">
                        <div>
                            <h4 class="font-medium text-gray-900">No active offers yet</h4>
                            <p class="text-sm text-gray-500">Create your first offer above</p>
                        </div>
                        <i class="fas fa-plus text-gray-400 text-2xl"></i>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex justify-between pt-6">
                <button type="button" onclick="skipStep()" 
                        class="px-6 py-2 text-gray-600 hover:text-gray-800 transition-colors">
                    Skip for now
                </button>
                <button type="submit" 
                        class="px-8 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                    Save Offers & Continue
                </button>
            </div>
        </form>
    </div>
</div>

<script>
let activeOffers = [];

function applyTemplate(template) {
    const templates = {
        grand_opening: {
            title: 'Grand Opening Special',
            type: 'percentage',
            value: 20,
            minimum: 15,
            description: 'Welcome to our restaurant! Enjoy 20% off your first order with us.'
        },
        free_delivery: {
            title: 'Free Delivery',
            type: 'free_delivery',
            value: 0,
            minimum: 25,
            description: 'Free delivery on all orders over $25. No delivery fees!'
        },
        bogo: {
            title: 'Buy One Get One 50% Off',
            type: 'bogo',
            value: 50,
            minimum: 0,
            description: 'Buy any item and get the second one at 50% off!'
        }
    };
    
    const t = templates[template];
    document.getElementById('offer_title').value = t.title;
    document.getElementById('offer_type').value = t.type;
    document.getElementById('discount_value').value = t.value;
    document.getElementById('minimum_order').value = t.minimum;
    document.getElementById('offer_description').value = t.description;
    
    // Set dates
    const today = new Date();
    const nextMonth = new Date(today.getFullYear(), today.getMonth() + 1, today.getDate());
    document.getElementById('start_date').value = today.toISOString().split('T')[0];
    document.getElementById('end_date').value = nextMonth.toISOString().split('T')[0];
    
    updateDiscountUnit();
    previewOffer();
}

document.getElementById('offer_type').addEventListener('change', updateDiscountUnit);

function updateDiscountUnit() {
    const type = document.getElementById('offer_type').value;
    const unit = document.getElementById('discount_unit');
    
    if (type === 'percentage' || type === 'bogo') {
        unit.textContent = '%';
    } else if (type === 'fixed') {
        unit.textContent = '$';
    } else {
        unit.textContent = '';
    }
}

function previewOffer() {
    const title = document.getElementById('offer_title').value || 'Your Offer';
    const type = document.getElementById('offer_type').value;
    const value = document.getElementById('discount_value').value || '0';
    const minimum = document.getElementById('minimum_order').value || '0';
    const description = document.getElementById('offer_description').value || 'Special offer for our customers!';
    const endDate = document.getElementById('end_date').value || new Date().toISOString().split('T')[0];
    
    document.getElementById('preview-title').textContent = title;
    document.getElementById('preview-description').textContent = description;
    
    let discountText = '';
    if (type === 'percentage') {
        discountText = `${value}% OFF`;
    } else if (type === 'fixed') {
        discountText = `$${value} OFF`;
    } else if (type === 'free_delivery') {
        discountText = 'FREE DELIVERY';
    } else if (type === 'bogo') {
        discountText = `BOGO ${value}% OFF`;
    }
    
    document.getElementById('preview-discount').textContent = discountText;
    document.getElementById('preview-minimum').textContent = minimum > 0 ? `on orders $${minimum}+` : '';
    document.getElementById('preview-end-date').textContent = new Date(endDate).toLocaleDateString();
    document.getElementById('offer-preview').style.display = 'block';
}

document.getElementById('special-offers-form').addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Add current offer to active offers if fields are filled
    const title = document.getElementById('offer_title').value;
    if (title) {
        const offer = {
            title: title,
            type: document.getElementById('offer_type').value,
            value: document.getElementById('discount_value').value,
            minimum: document.getElementById('minimum_order').value,
            description: document.getElementById('offer_description').value,
            start_date: document.getElementById('start_date').value,
            end_date: document.getElementById('end_date').value
        };
        
        activeOffers.push(offer);
        updateActiveOffersList();
    }
    
    // Mark step as completed
    completeStep('special_offers', { offers: activeOffers });
});

function updateActiveOffersList() {
    const container = document.getElementById('active-offers');
    
    if (activeOffers.length === 0) {
        container.innerHTML = `
            <div class="bg-white p-4 rounded-lg flex items-center justify-between">
                <div>
                    <h4 class="font-medium text-gray-900">No active offers yet</h4>
                    <p class="text-sm text-gray-500">Create your first offer above</p>
                </div>
                <i class="fas fa-plus text-gray-400 text-2xl"></i>
            </div>
        `;
        return;
    }
    
    container.innerHTML = activeOffers.map(offer => `
        <div class="bg-white p-4 rounded-lg flex items-center justify-between">
            <div>
                <h4 class="font-medium text-gray-900">${offer.title}</h4>
                <p class="text-sm text-gray-500">${offer.description}</p>
                <p class="text-xs text-gray-400">Valid until: ${new Date(offer.end_date).toLocaleDateString()}</p>
            </div>
            <div class="flex items-center space-x-2">
                <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-sm">Active</span>
                <i class="fas fa-tags text-red-500"></i>
            </div>
        </div>
    `).join('');
}

function skipStep() {
    completeStep('special_offers', { skipped: true });
}

// Set default dates
const today = new Date();
const nextWeek = new Date(today.getFullYear(), today.getMonth(), today.getDate() + 7);
document.getElementById('start_date').value = today.toISOString().split('T')[0];
document.getElementById('end_date').value = nextWeek.toISOString().split('T')[0];
</script> 