<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8">
    <div class="text-center mb-8">
        <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-university text-green-600 text-2xl"></i>
        </div>
        <h2 class="text-2xl font-bold text-gray-900 mb-2">Payment & Banking Setup</h2>
        <p class="text-gray-600 max-w-md mx-auto">
            Configure your payment methods and banking information to receive payments from customers.
        </p>
    </div>

    <div class="max-w-4xl mx-auto">
        <form id="banking-setup-form" class="space-y-8">
            @csrf
            
            <!-- Payment Methods -->
            <div class="bg-gray-50 rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">
                    <i class="fas fa-credit-card text-blue-500 mr-2"></i>
                    Accepted Payment Methods
                </h3>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <label class="flex items-center p-3 bg-white border-2 border-gray-200 rounded-lg cursor-pointer hover:border-blue-500">
                        <input type="checkbox" id="accept_cash" class="mr-3" checked>
                        <div class="text-center">
                            <i class="fas fa-money-bill-wave text-green-500 text-xl mb-1"></i>
                            <div class="text-sm font-medium">Cash</div>
                        </div>
                    </label>
                    <label class="flex items-center p-3 bg-white border-2 border-gray-200 rounded-lg cursor-pointer hover:border-blue-500">
                        <input type="checkbox" id="accept_card" class="mr-3" checked>
                        <div class="text-center">
                            <i class="fas fa-credit-card text-blue-500 text-xl mb-1"></i>
                            <div class="text-sm font-medium">Cards</div>
                        </div>
                    </label>
                    <label class="flex items-center p-3 bg-white border-2 border-gray-200 rounded-lg cursor-pointer hover:border-blue-500">
                        <input type="checkbox" id="accept_paypal" class="mr-3">
                        <div class="text-center">
                            <i class="fab fa-paypal text-blue-600 text-xl mb-1"></i>
                            <div class="text-sm font-medium">PayPal</div>
                        </div>
                    </label>
                    <label class="flex items-center p-3 bg-white border-2 border-gray-200 rounded-lg cursor-pointer hover:border-blue-500">
                        <input type="checkbox" id="accept_apple_pay" class="mr-3">
                        <div class="text-center">
                            <i class="fab fa-apple-pay text-gray-800 text-xl mb-1"></i>
                            <div class="text-sm font-medium">Apple Pay</div>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Stripe Integration -->
            <div class="bg-gray-50 rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">
                    <i class="fab fa-stripe text-purple-500 mr-2"></i>
                    Stripe Payment Processing
                </h3>
                <div class="space-y-4">
                    <div class="bg-white p-4 rounded-lg border">
                        <div class="flex items-center justify-between">
                            <div>
                                <h4 class="font-medium text-gray-900">Stripe Account</h4>
                                <p class="text-sm text-gray-500">Connect your Stripe account to process payments</p>
                            </div>
                            <button type="button" id="stripe-connect-btn" 
                                    class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors">
                                <i class="fab fa-stripe mr-2"></i>
                                Connect Stripe
                            </button>
                        </div>
                    </div>
                    
                    <div class="bg-blue-50 p-4 rounded-lg">
                        <div class="flex items-start">
                            <i class="fas fa-info-circle text-blue-500 mt-1 mr-3"></i>
                            <div class="text-sm text-blue-800">
                                <strong>Why Stripe?</strong> Stripe handles secure payment processing, reduces fraud, and ensures PCI compliance. 
                                Funds are typically deposited to your bank account within 2 business days.
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bank Account Information -->
            <div class="bg-gray-50 rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">
                    <i class="fas fa-university text-green-500 mr-2"></i>
                    Bank Account Information
                </h3>
                <div class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Bank Name
                            </label>
                            <input type="text" id="bank_name" placeholder="e.g., Chase, Bank of America" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Account Holder Name
                            </label>
                            <input type="text" id="account_holder" placeholder="Full name on account" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>
                    
                    <div class="bg-yellow-50 p-4 rounded-lg">
                        <div class="flex items-start">
                            <i class="fas fa-shield-alt text-yellow-500 mt-1 mr-3"></i>
                            <div class="text-sm text-yellow-800">
                                <strong>Security Note:</strong> Your banking information is encrypted and secure. 
                                This information is only used for payment processing and will never be shared.
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tax Information -->
            <div class="bg-gray-50 rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">
                    <i class="fas fa-receipt text-orange-500 mr-2"></i>
                    Tax Settings
                </h3>
                <div class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Tax Rate (%)
                            </label>
                            <input type="number" id="tax_rate" min="0" max="20" step="0.01" value="8.25" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Tax ID / EIN
                            </label>
                            <input type="text" id="tax_id" placeholder="XX-XXXXXXX" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>
                    
                    <div class="flex items-center">
                        <input type="checkbox" id="tax_inclusive" class="mr-3">
                        <label for="tax_inclusive" class="text-sm text-gray-700">
                            Prices include tax (tax-inclusive pricing)
                        </label>
                    </div>
                </div>
            </div>

            <!-- Service Fees -->
            <div class="bg-gray-50 rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">
                    <i class="fas fa-percentage text-blue-500 mr-2"></i>
                    Service Fees
                </h3>
                <div class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Service Fee (%)
                            </label>
                            <input type="number" id="service_fee" min="0" max="10" step="0.1" value="2.5" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Processing Fee (%)
                            </label>
                            <input type="number" id="processing_fee" min="0" max="5" step="0.1" value="2.9" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>
                    
                    <div class="bg-green-50 p-4 rounded-lg">
                        <div class="flex items-start">
                            <i class="fas fa-calculator text-green-500 mt-1 mr-3"></i>
                            <div class="text-sm text-green-800">
                                <strong>Fee Calculator:</strong> For a $20 order, you'll receive approximately $18.42 
                                after platform fees (2.5%) and processing fees (2.9% + $0.30).
                            </div>
                        </div>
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
                        class="px-8 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                    Save & Continue
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('stripe-connect-btn').addEventListener('click', function() {
    // Simulate Stripe connection
    alert('Stripe connection would be handled here. For demo purposes, we\'ll mark it as connected.');
    this.innerHTML = '<i class="fas fa-check text-white mr-2"></i>Connected';
    this.classList.remove('bg-purple-600', 'hover:bg-purple-700');
    this.classList.add('bg-green-600');
    this.disabled = true;
});

document.getElementById('banking-setup-form').addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Collect form data
    const formData = {
        accept_cash: document.getElementById('accept_cash').checked,
        accept_card: document.getElementById('accept_card').checked,
        accept_paypal: document.getElementById('accept_paypal').checked,
        accept_apple_pay: document.getElementById('accept_apple_pay').checked,
        bank_name: document.getElementById('bank_name').value,
        account_holder: document.getElementById('account_holder').value,
        tax_rate: document.getElementById('tax_rate').value,
        tax_id: document.getElementById('tax_id').value,
        tax_inclusive: document.getElementById('tax_inclusive').checked,
        service_fee: document.getElementById('service_fee').value,
        processing_fee: document.getElementById('processing_fee').value
    };
    
    // Mark step as completed
    completeStep('banking_setup', formData);
});

function skipStep() {
    completeStep('banking_setup', { skipped: true });
}
</script> 