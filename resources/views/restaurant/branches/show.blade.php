@extends('layouts.restaurant')

@section('title', __('branches.branch_details'))

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center mb-6">
            <a href="{{ route('restaurant.branches.index') }}" class="text-indigo-600 hover:text-indigo-900 mr-2">
                <i class="fas fa-arrow-left"></i>
            </a>
            <h1 class="text-3xl font-bold text-gray-800">{{ $branch->name }}</h1>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6" role="alert">
                <p>{{ session('success') }}</p>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6" role="alert">
                <p>{{ session('error') }}</p>
            </div>
        @endif

        <div class="bg-white shadow-md rounded-lg overflow-hidden mb-6">
            <div class="p-6 bg-gray-50 border-b border-gray-200">
                <h2 class="text-xl font-semibold text-gray-800">{{ __('branches.branch_information') }}</h2>
            </div>
            
            <div class="p-6">
                <div class="flex flex-col md:flex-row">
                    <div class="md:w-1/3 flex justify-center mb-6 md:mb-0">
                        @if($branch->logo)
                            <img class="w-48 h-48 object-cover rounded" src="{{ asset('storage/' . $branch->logo) }}" alt="{{ $branch->name }}">
                        @else
                            <div class="w-48 h-48 bg-gray-200 rounded flex items-center justify-center">
                                <i class="fas fa-store text-gray-400 text-5xl"></i>
                            </div>
                        @endif
                    </div>
                    
                    <div class="md:w-2/3">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <h3 class="text-sm font-medium text-gray-500">{{ __('branches.name') }}</h3>
                                <p class="mt-1 text-lg text-gray-900">{{ $branch->name }}</p>
                            </div>
                            
                            <div>
                                <h3 class="text-sm font-medium text-gray-500">{{ __('branches.email') }}</h3>
                                <p class="mt-1 text-lg text-gray-900">{{ $branch->email }}</p>
                            </div>
                            
                            <div>
                                <h3 class="text-sm font-medium text-gray-500">{{ __('branches.phone') }}</h3>
                                <p class="mt-1 text-lg text-gray-900">{{ $branch->phone }}</p>
                            </div>
                            
                            <div>
                                <h3 class="text-sm font-medium text-gray-500">{{ __('branches.address') }}</h3>
                                <p class="mt-1 text-lg text-gray-900">{{ $branch->address }}</p>
                            </div>
                            
                            <div>
                                <h3 class="text-sm font-medium text-gray-500">{{ __('branches.state') }}</h3>
                                <p class="mt-1">
                                    @if($branch->is_active)
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">{{ __('branches.active') }}</span>
                                    @else
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">{{ __('branches.inactive') }}</span>
                                    @endif
                                </p>
                            </div>
                            
                            <div>
                                <h3 class="text-sm font-medium text-gray-500">{{ __('branches.has_own_user') }}</h3>
                                <p class="mt-1">
                                    @if($branch->user_id)
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">{{ __('branches.yes') }}</span>
                                    @else
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">{{ __('branches.no') }}</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                        
                        <div class="mt-6">
                            <h3 class="text-sm font-medium text-gray-500">{{ __('branches.description') }}</h3>
                            <p class="mt-1 text-gray-900">{{ $branch->description ?: __('branches.no_description_available') }}</p>
                        </div>
                        
                        <div class="mt-6 flex flex-wrap gap-2">
                            <a href="{{ route('restaurant.branches.edit', $branch->id) }}" class="inline-flex items-center px-4 py-2 bg-yellow-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-yellow-700 active:bg-yellow-900 focus:outline-none focus:border-yellow-900 focus:ring ring-yellow-300 disabled:opacity-25 transition ease-in-out duration-150">
                                <i class="fas fa-edit mr-2"></i>{{ __('branches.edit') }}
                            </a>
                            
                            <form action="{{ route('restaurant.branches.sync-products', $branch->id) }}" method="POST" class="inline-block">
                                @csrf
                                <button type="submit" onclick="return confirm('{{ __('branches.confirm_sync_products') }}')" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:border-indigo-900 focus:ring ring-indigo-300 disabled:opacity-25 transition ease-in-out duration-150">
                                    <i class="fas fa-sync-alt mr-2"></i>{{ __('branches.sync_products') }}
                                </button>
                            </form>
                            
                            <form action="{{ route('restaurant.branches.destroy', $branch->id) }}" method="POST" class="inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('{{ __('branches.confirm_delete_branch') }}')" class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 active:bg-red-900 focus:outline-none focus:border-red-900 focus:ring ring-red-300 disabled:opacity-25 transition ease-in-out duration-150">
                                    <i class="fas fa-trash mr-2"></i>{{ __('branches.delete') }}
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Productos de la Sucursal -->
        <div class="bg-white shadow-md rounded-lg overflow-hidden">
            <div class="p-6 bg-gray-50 border-b border-gray-200 flex justify-between items-center">
                <div>
                    <h2 class="text-xl font-semibold text-gray-800">{{ __('branches.branch_products') }}</h2>
                    <p class="text-gray-600 mt-1">{{ __('branches.total') }}: {{ $branch->products->count() }} {{ __('branches.products') }}</p>
                </div>
                <a href="{{ route('restaurant.products.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:border-indigo-900 focus:ring ring-indigo-300 disabled:opacity-25 transition ease-in-out duration-150">
                    <i class="fas fa-plus mr-2"></i>{{ __('branches.add_product') }}
                </a>
            </div>
            
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('branches.product') }}</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('branches.category') }}</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('branches.price') }}</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('branches.state') }}</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('branches.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($branch->products as $product)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        @if($product->image)
                                            <img class="h-10 w-10 rounded-full object-cover mr-3" src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                                        @else
                                            <div class="h-10 w-10 rounded-full bg-gray-200 flex items-center justify-center mr-3">
                                                <i class="fas fa-utensils text-gray-400"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <div class="text-sm font-medium text-gray-900">{{ $product->name }}</div>
                                            <div class="text-sm text-gray-500">{{ Str::limit($product->description, 50) }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $product->category->name ?? __('branches.no_category') }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">${{ number_format($product->price, 2) }}</div>
                                    @if($product->discount_price)
                                        <div class="text-xs text-green-600">${{ number_format($product->discount_price, 2) }} {{ __('branches.discount') }}</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($product->is_available)
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">{{ __('branches.available') }}</span>
                                    @else
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">{{ __('branches.not_available') }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex space-x-2">
                                        <a href="{{ route('restaurant.products.show', $product->id) }}" class="text-indigo-600 hover:text-indigo-900" title="{{ __('branches.view_details') }}">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('restaurant.products.edit', $product->id) }}" class="text-yellow-600 hover:text-yellow-900" title="{{ __('branches.edit') }}">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        @if($product->is_customizable)
                                            <a href="{{ route('restaurant.products.customize.edit', $product->id) }}" class="text-blue-600 hover:text-blue-900" title="{{ __('branches.customize') }}">
                                                <i class="fas fa-sliders-h"></i>
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">
                                    {{ __('branches.no_products_for_branch') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection 