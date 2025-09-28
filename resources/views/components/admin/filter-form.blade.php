@props(['action', 'fields' => []])

<div class="bg-white shadow rounded-lg mb-6">
    <div class="px-4 py-5 sm:p-6">
        <form method="GET" action="{{ $action }}" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-{{ count($fields) + 1 }} gap-4">
                @foreach($fields as $field)
                    <div>
                        <label for="{{ $field['name'] }}" class="block text-sm font-medium text-gray-700">{{ $field['label'] }}</label>
                        @if($field['type'] === 'select')
                            <select name="{{ $field['name'] }}" id="{{ $field['name'] }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
                                @foreach($field['options'] as $value => $label)
                                    <option value="{{ $value }}" {{ request($field['name']) == $value ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        @elseif($field['type'] === 'text')
                            <input type="text" name="{{ $field['name'] }}" id="{{ $field['name'] }}" value="{{ request($field['name']) }}" 
                                placeholder="{{ $field['placeholder'] ?? '' }}" 
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
                        @endif
                    </div>
                @endforeach

                <div class="flex items-end">
                    <button type="submit" class="w-full px-4 py-2 bg-primary text-white rounded-md hover:bg-primary-dark">
                        <i class="fas fa-search mr-1"></i> Filter
                    </button>
                </div>
            </div>
        </form>
    </div>
</div> 