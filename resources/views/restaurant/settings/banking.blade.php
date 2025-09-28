@extends('layouts.restaurant')

@section('title', 'Banking Information')

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                    <i class="fas fa-university mr-2 text-green-600"></i> Banking Information
                </h3>
                <p class="text-sm text-gray-600 mt-1">Configure your banking details for fund transfers and payouts</p>
            </div>
            <div class="p-6">
                @if(session('success'))
                    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4 rounded">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle mr-2"></i>
                            <p>{{ session('success') }}</p>
                        </div>
                    </div>
                @endif

                @if(session('error'))
                    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 rounded">
                        <div class="flex items-center">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            <p>{{ session('error') }}</p>
                        </div>
                    </div>
                @endif

                <!-- Estado de Banking -->
                @if($bankingInfo && $bankingInfo->isComplete())
                    <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle mr-2"></i>
                            <div>
                                <p class="font-medium">Banking Information Complete</p>
                                <p class="text-sm">
                                    @if($bankingInfo->isVerified())
                                        ✅ Verified on {{ $bankingInfo->verified_at->format('M d, Y') }}
                                    @else
                                        ⏳ Pending verification
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="bg-yellow-50 border-l-4 border-yellow-400 text-yellow-700 p-4 mb-6 rounded">
                        <div class="flex items-center">
                            <i class="fas fa-exclamation-triangle mr-2"></i>
                            <div>
                                <p class="font-medium">Banking Information Required</p>
                                <p class="text-sm">Complete your banking information to receive payouts</p>
                            </div>
                        </div>
                    </div>
                @endif

                <form action="{{ route('restaurant.settings.banking.update') }}" method="POST">
                    @csrf
                    
                    <!-- Información Bancaria Principal -->
                    <div class="mb-8">
                        <h4 class="text-lg font-medium text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-university mr-2 text-green-600"></i>
                            Bank Account Information
                        </h4>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="bank_name" class="block text-sm font-medium text-gray-700 mb-1">Bank Name</label>
                                <input type="text" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-green-500 focus:border-green-500 sm:text-sm" 
                                    id="bank_name" name="bank_name" value="{{ old('bank_name', $bankingInfo->bank_name ?? '') }}"
                                    placeholder="e.g., Bank of America">
                                @error('bank_name')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="account_holder_name" class="block text-sm font-medium text-gray-700 mb-1">Account Holder Name</label>
                                <input type="text" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-green-500 focus:border-green-500 sm:text-sm" 
                                    id="account_holder_name" name="account_holder_name" value="{{ old('account_holder_name', $bankingInfo->account_holder_name ?? auth()->user()->restaurant->name) }}"
                                    placeholder="Legal name on account">
                                @error('account_holder_name')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-4">
                            <div>
                                <label for="account_number" class="block text-sm font-medium text-gray-700 mb-1">Account Number</label>
                                <input type="text" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-green-500 focus:border-green-500 sm:text-sm" 
                                    id="account_number" name="account_number" value="{{ old('account_number', $bankingInfo->account_number ?? '') }}"
                                    placeholder="Account number">
                                @error('account_number')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                                @if($bankingInfo && $bankingInfo->account_number)
                                    <p class="mt-1 text-xs text-gray-500">Currently: {{ $bankingInfo->masked_account_number }}</p>
                                @endif
                            </div>
                            <div>
                                <label for="routing_number" class="block text-sm font-medium text-gray-700 mb-1">Routing Number</label>
                                <input type="text" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-green-500 focus:border-green-500 sm:text-sm" 
                                    id="routing_number" name="routing_number" value="{{ old('routing_number', $bankingInfo->routing_number ?? '') }}"
                                    placeholder="9-digit routing number">
                                @error('routing_number')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="account_type" class="block text-sm font-medium text-gray-700 mb-1">Account Type</label>
                                <select class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-green-500 focus:border-green-500 sm:text-sm" 
                                    id="account_type" name="account_type">
                                    @foreach(\App\Models\RestaurantBankingInfo::getAccountTypes() as $key => $label)
                                        <option value="{{ $key }}" {{ old('account_type', $bankingInfo->account_type ?? 'checking') === $key ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('account_type')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Información Fiscal -->
                    <div class="mb-8">
                        <h4 class="text-lg font-medium text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-receipt mr-2 text-blue-600"></i>
                            Tax Information
                        </h4>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="tax_id_type" class="block text-sm font-medium text-gray-700 mb-1">Tax ID Type</label>
                                <select class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" 
                                    id="tax_id_type" name="tax_id_type">
                                    @foreach(\App\Models\RestaurantBankingInfo::getTaxIdTypes() as $key => $label)
                                        <option value="{{ $key }}" {{ old('tax_id_type', $bankingInfo->tax_id_type ?? 'ein') === $key ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('tax_id_type')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="tax_id" class="block text-sm font-medium text-gray-700 mb-1">Tax ID Number</label>
                                <input type="text" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" 
                                    id="tax_id" name="tax_id" value="{{ old('tax_id', $bankingInfo->tax_id ?? '') }}"
                                    placeholder="Tax ID number">
                                @error('tax_id')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Información Adicional (Opcional) -->
                    <div class="mb-8">
                        <h4 class="text-lg font-medium text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-plus-circle mr-2 text-gray-600"></i>
                            Additional Information <span class="text-sm font-normal text-gray-500">(Optional)</span>
                        </h4>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="swift_code" class="block text-sm font-medium text-gray-700 mb-1">SWIFT Code</label>
                                <input type="text" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-gray-500 focus:border-gray-500 sm:text-sm" 
                                    id="swift_code" name="swift_code" value="{{ old('swift_code', $bankingInfo->swift_code ?? '') }}"
                                    placeholder="For international transfers">
                                @error('swift_code')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="bank_country" class="block text-sm font-medium text-gray-700 mb-1">Bank Country</label>
                                <select class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-gray-500 focus:border-gray-500 sm:text-sm" 
                                    id="bank_country" name="bank_country">
                                    <option value="US" {{ old('bank_country', $bankingInfo->bank_country ?? 'US') === 'US' ? 'selected' : '' }}>United States</option>
                                    <option value="MX" {{ old('bank_country', $bankingInfo->bank_country ?? 'US') === 'MX' ? 'selected' : '' }}>Mexico</option>
                                    <option value="CA" {{ old('bank_country', $bankingInfo->bank_country ?? 'US') === 'CA' ? 'selected' : '' }}>Canada</option>
                                </select>
                                @error('bank_country')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 flex justify-between items-center">
                        <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                            <i class="fas fa-save mr-2"></i>
                            Save Banking Information
                        </button>
                        
                        @if($bankingInfo && !$bankingInfo->isVerified())
                            <div class="text-sm text-yellow-600">
                                <i class="fas fa-clock mr-1"></i>
                                Verification pending
                            </div>
                        @endif
                    </div>
                </form>

                <!-- Información de Seguridad -->
                <hr class="my-8 border-gray-200">
                
                <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded">
                    <h5 class="font-medium text-blue-800 mb-2 flex items-center">
                        <i class="fas fa-shield-alt mr-2"></i>
                        Security & Privacy
                    </h5>
                    <ul class="text-sm text-blue-700 space-y-1">
                        <li>• Your banking information is encrypted and stored securely</li>
                        <li>• Account numbers are masked in the interface for security</li>
                        <li>• Only authorized personnel can access this information</li>
                        <li>• Banking verification may take 1-3 business days</li>
                        <li>• All transfers comply with banking regulations</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 