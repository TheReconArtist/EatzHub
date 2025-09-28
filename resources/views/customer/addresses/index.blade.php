@extends('layouts.customer')

@section('title', 'Saved Addresses')

@section('content')
    <div class="py-12 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-6">
                <h1 class="text-3xl font-bold text-gray-800">{{ __('Saved Addresses') }}</h1>
                <button onclick="openAddAddressModal()" class="btn-primary">
                    <i class="fas fa-plus mr-2"></i>{{ __('Add New Address') }}
                </button>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($addresses as $address)
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <div class="flex items-start justify-between mb-4">
                            <div class="flex-1">
                                <h3 class="font-semibold text-gray-900 mb-2">{{ $address['name'] }}</h3>
                                <p class="text-gray-600 text-sm">{{ $address['street'] }}</p>
                                <p class="text-gray-600 text-sm">{{ $address['city'] }}, {{ $address['state'] }} {{ $address['zip_code'] }}</p>
                                @if($address['is_default'])
                                    <span class="inline-block mt-2 px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">{{ __('Default') }}</span>
                                @endif
                            </div>
                            <div class="flex space-x-2">
                                <button onclick="editAddress('{{ $address['id'] }}')" class="text-blue-600 hover:text-blue-800">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button onclick="deleteAddress('{{ $address['id'] }}')" class="text-red-600 hover:text-red-800">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full">
                        <div class="bg-white rounded-lg shadow-md p-8 text-center">
                            <i class="fas fa-map-marker-alt text-4xl text-gray-400 mb-4"></i>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">{{ __('No addresses saved') }}</h3>
                            <p class="text-gray-600 mb-4">{{ __('Add your first address to make ordering easier.') }}</p>
                            <button onclick="openAddAddressModal()" class="btn-primary">
                                <i class="fas fa-plus mr-2"></i>{{ __('Add Address') }}
                            </button>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Add/Edit Address Modal -->
    <div id="addressModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
                <div class="flex items-center justify-between p-6 border-b">
                    <h3 id="modalTitle" class="text-lg font-semibold text-gray-900">{{ __('Add New Address') }}</h3>
                    <button onclick="closeAddressModal()" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                
                <form id="addressForm" method="POST" action="{{ route('customer.addresses.store') }}" class="p-6">
                    @csrf
                    <input type="hidden" id="addressId" name="address_id">
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('Address Name') }}</label>
                            <input type="text" name="name" id="addressName" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" placeholder="{{ __('e.g., Home, Work') }}">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('Street Address') }}</label>
                            <input type="text" name="street" id="addressStreet" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" placeholder="{{ __('123 Main Street') }}">
                        </div>
                        
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('City') }}</label>
                                <input type="text" name="city" id="addressCity" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('State') }}</label>
                                <input type="text" name="state" id="addressState" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('ZIP Code') }}</label>
                            <input type="text" name="zip_code" id="addressZip" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                        </div>
                        
                        <div class="flex items-center">
                            <input type="checkbox" name="is_default" id="addressDefault" class="rounded border-gray-300 text-primary focus:ring-primary">
                            <label for="addressDefault" class="ml-2 text-sm text-gray-700">{{ __('Set as default address') }}</label>
                        </div>
                    </div>
                    
                    <div class="flex justify-end space-x-3 mt-6">
                        <button type="button" onclick="closeAddressModal()" class="btn-secondary">
                            {{ __('Cancel') }}
                        </button>
                        <button type="submit" class="btn-primary">
                            {{ __('Save Address') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openAddAddressModal() {
            document.getElementById('modalTitle').textContent = '{{ __("Add New Address") }}';
            document.getElementById('addressForm').action = '{{ route("customer.addresses.store") }}';
            document.getElementById('addressForm').method = 'POST';
            document.getElementById('addressId').value = '';
            document.getElementById('addressForm').reset();
            document.getElementById('addressModal').classList.remove('hidden');
        }

        function editAddress(addressId) {
            // Find the address data and populate the form
            const addresses = @json($addresses);
            const address = addresses.find(addr => addr.id === addressId);
            
            if (address) {
                document.getElementById('modalTitle').textContent = '{{ __("Edit Address") }}';
                document.getElementById('addressForm').action = '/customer/addresses/' + addressId;
                document.getElementById('addressForm').method = 'POST';
                document.getElementById('addressForm').innerHTML += '<input type="hidden" name="_method" value="PUT">';
                document.getElementById('addressId').value = addressId;
                document.getElementById('addressName').value = address.name;
                document.getElementById('addressStreet').value = address.street;
                document.getElementById('addressCity').value = address.city;
                document.getElementById('addressState').value = address.state;
                document.getElementById('addressZip').value = address.zip_code;
                document.getElementById('addressDefault').checked = address.is_default;
                document.getElementById('addressModal').classList.remove('hidden');
            }
        }

        function closeAddressModal() {
            document.getElementById('addressModal').classList.add('hidden');
        }

        function deleteAddress(addressId) {
            if (confirm('{{ __("Are you sure you want to delete this address?") }}')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '/customer/addresses/' + addressId;
                form.innerHTML = `
                    @csrf
                    <input type="hidden" name="_method" value="DELETE">
                `;
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
@endsection 