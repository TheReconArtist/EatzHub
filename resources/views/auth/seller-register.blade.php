<x-guest-layout>
    <div class="mb-8">
        <h2 class="text-3xl font-bold text-gray-800 mb-2">{{ __('Registro de Repartidor') }}</h2>
        <p class="text-gray-600">{{ __('Únete a EatzHub como repartidor y genera ingresos extra') }}</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="bg-white p-8 rounded-xl shadow-lg">
        @csrf

        <!-- Role Hidden Input -->
        <input type="hidden" name="role" value="seller">

        <!-- Name -->
        <div class="mb-5">
            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">{{ __('Nombre completo') }}</label>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                    </svg>
                </span>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                    class="form-input pl-10 @error('name') border-red-500 @enderror" placeholder="{{ __('Tu nombre completo') }}" />
            </div>
            @error('name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Email Address -->
        <div class="mb-5">
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">{{ __('Correo electrónico') }}</label>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" />
                        <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" />
                    </svg>
                </span>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                    class="form-input pl-10 @error('email') border-red-500 @enderror" placeholder="{{ __('tu.email@ejemplo.com') }}" />
            </div>
            @error('email')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Phone Number -->
        <div class="mb-5">
            <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">{{ __('Número de teléfono') }}</label>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z" />
                    </svg>
                </span>
                <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" required
                    class="form-input pl-10 @error('phone') border-red-500 @enderror" placeholder="{{ __('+1 234 567 890') }}" />
            </div>
            @error('phone')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Address -->
        <div class="mb-5">
            <label for="address" class="block text-sm font-medium text-gray-700 mb-1">{{ __('Dirección') }}</label>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd" />
                    </svg>
                </span>
                <input id="address" type="text" name="address" value="{{ old('address') }}" required
                    class="form-input pl-10 @error('address') border-red-500 @enderror" placeholder="{{ __('Tu dirección completa') }}" />
            </div>
            @error('address')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Vehicle Type -->
        <div class="mb-5">
            <label for="vehicle_type" class="block text-sm font-medium text-gray-700 mb-1">{{ __('Tipo de vehículo') }}</label>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M8 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM15 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z" />
                        <path d="M3 4a1 1 0 00-1 1v10a1 1 0 001 1h1.05a2.5 2.5 0 014.9 0H11a1 1 0 001-1v-1h3.05a2.5 2.5 0 014.9 0H19a1 1 0 001-1v-6a1 1 0 00-.234-.645l-3.01-3.346A2 2 0 0015.272 3H4a1 1 0 00-1 1zm1 7V5h10.428l2.646 2.942L17 11H4z" />
                    </svg>
                </span>
                <select id="vehicle_type" name="vehicle_type" required
                    class="form-select pl-10 @error('vehicle_type') border-red-500 @enderror">
                    <option value="">{{ __('Selecciona un tipo de vehículo') }}</option>
                    <option value="bicycle" {{ old('vehicle_type') == 'bicycle' ? 'selected' : '' }}>{{ __('Bicicleta') }}</option>
                    <option value="motorcycle" {{ old('vehicle_type') == 'motorcycle' ? 'selected' : '' }}>{{ __('Motocicleta') }}</option>
                    <option value="car" {{ old('vehicle_type') == 'car' ? 'selected' : '' }}>{{ __('Automóvil') }}</option>
                    <option value="van" {{ old('vehicle_type') == 'van' ? 'selected' : '' }}>{{ __('Camioneta') }}</option>
                </select>
            </div>
            @error('vehicle_type')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password -->
        <div class="mb-5">
            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">{{ __('Contraseña') }}</label>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                    </svg>
                </span>
                <input id="password" type="password" name="password" required autocomplete="new-password"
                    class="form-input pl-10 @error('password') border-red-500 @enderror" placeholder="••••••••" />
            </div>
            @error('password')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div class="mb-5">
            <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">{{ __('Confirmar Contraseña') }}</label>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                    </svg>
                </span>
                <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                    class="form-input pl-10" placeholder="••••••••" />
            </div>
        </div>

        <!-- Terms and Conditions -->
        <div class="mb-8">
            <div class="flex items-start">
                <div class="flex items-center h-5">
                    <input id="terms" name="terms" type="checkbox" required class="form-checkbox @error('terms') border-red-500 @enderror">
                </div>
                <div class="ml-3 text-sm">
                    <label for="terms" class="text-gray-700">
                        {{ __('Acepto los') }} <a href="#" class="text-indigo-600 hover:text-indigo-500">{{ __('Términos y Condiciones') }}</a> {{ __('y la') }} <a href="#" class="text-indigo-600 hover:text-indigo-500">{{ __('Política de Privacidad') }}</a>
                    </label>
                </div>
            </div>
            @error('terms')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <button type="submit" class="w-full flex justify-center items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 px-4 rounded-md transition duration-300">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path d="M8 9a3 3 0 100-6 3 3 0 000 6zM8 11a6 6 0 016 6H2a6 6 0 016-6z" />
                    <path d="M16 7a1 1 0 10-2 0v1h-1a1 1 0 100 2h1v1a1 1 0 102 0v-1h1a1 1 0 100-2h-1V7z" />
                </svg>
                {{ __('Registrarse como Repartidor') }}
            </button>
        </div>

        <div class="text-center text-gray-600 text-sm">
            {{ __('¿Ya tienes una cuenta?') }} 
            <a href="{{ route('login') }}" class="text-indigo-600 hover:underline font-medium">{{ __('Iniciar sesión') }}</a>
        </div>
    </form>
</x-guest-layout> 