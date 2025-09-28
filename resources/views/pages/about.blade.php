<x-app-layout>
    <div class="bg-gray-100 min-h-screen py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold text-gray-800 mb-8 px-4 sm:px-0">{{ __('about.about_eatzhub') }}</h1>
            
            <!-- Sección principal sobre nosotros -->
            <div class="bg-white overflow-hidden shadow-md sm:rounded-lg mb-8">
                <div class="p-6">
                    <div class="flex flex-col md:flex-row items-center mb-8">
                        <div class="md:w-1/3 mb-6 md:mb-0 md:pr-8">
                            <img src="{{ asset('images/about-us.jpg') }}" alt="EatzHub Team" class="rounded-lg shadow-md w-full h-auto">
                        </div>
                        <div class="md:w-2/3">
                            <h2 class="text-2xl font-bold text-gray-800 mb-4">{{ __('about.our_history') }}</h2>
                            <p class="text-gray-600 mb-4">
                                {{ __('about.history_p1') }}
                            </p>
                            <p class="text-gray-600">
                                {{ __('about.history_p2') }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Misión, Visión y Valores -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white overflow-hidden shadow-md sm:rounded-lg">
                    <div class="p-6">
                        <div class="w-12 h-12 bg-indigo-100 rounded-full flex items-center justify-center text-indigo-500 mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">{{ __('about.our_mission') }}</h3>
                        <p class="text-gray-600">
                            {{ __('about.mission_text') }}
                        </p>
                    </div>
                </div>
                
                <div class="bg-white overflow-hidden shadow-md sm:rounded-lg">
                    <div class="p-6">
                        <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center text-green-500 mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">{{ __('about.our_vision') }}</h3>
                        <p class="text-gray-600">
                            {{ __('about.vision_text') }}
                        </p>
                    </div>
                </div>
                
                <div class="bg-white overflow-hidden shadow-md sm:rounded-lg">
                    <div class="p-6">
                        <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center text-yellow-500 mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800 mb-2">{{ __('about.our_values') }}</h3>
                        <ul class="text-gray-600 list-disc pl-5 space-y-1">
                            <li>{{ __('about.value_innovation') }}</li>
                            <li>{{ __('about.value_service') }}</li>
                            <li>{{ __('about.value_transparency') }}</li>
                            <li>{{ __('about.value_sustainability') }}</li>
                            <li>{{ __('about.value_commitment') }}</li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <!-- Equipo -->
            <div class="bg-white overflow-hidden shadow-md sm:rounded-lg mb-8">
                <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                    <h3 class="text-lg font-medium leading-6 text-gray-900">{{ __('about.our_team') }}</h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="text-center">
                            <div class="mx-auto h-32 w-32 rounded-full overflow-hidden mb-4">
                                <img src="{{ asset('images/team-1.jpg') }}" alt="CEO" class="w-full h-full object-cover">
                            </div>
                            <h4 class="text-lg font-bold">John Smith</h4>
                            <p class="text-gray-500">CEO & Founder</p>
                        </div>
                        
                        <div class="text-center">
                            <div class="mx-auto h-32 w-32 rounded-full overflow-hidden mb-4">
                                <img src="{{ asset('images/team-2.jpg') }}" alt="CTO" class="w-full h-full object-cover">
                            </div>
                            <h4 class="text-lg font-bold">Mary Johnson</h4>
                            <p class="text-gray-500">CTO</p>
                        </div>
                        
                        <div class="text-center">
                            <div class="mx-auto h-32 w-32 rounded-full overflow-hidden mb-4">
                                <img src="{{ asset('images/team-3.jpg') }}" alt="CMO" class="w-full h-full object-cover">
                            </div>
                            <h4 class="text-lg font-bold">Charles Williams</h4>
                            <p class="text-gray-500">CMO</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Contáctanos -->
            <div class="bg-white overflow-hidden shadow-md sm:rounded-lg">
                <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                    <h3 class="text-lg font-medium leading-6 text-gray-900">{{ __('about.contact_us') }}</h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h4 class="text-lg font-semibold mb-4">{{ __('about.contact_info') }}</h4>
                            <ul class="space-y-3">
                                <li class="flex items-start">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-indigo-500 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <span class="text-gray-600">123 Technology Ave., Innovation City</span>
                                </li>
                                <li class="flex items-start">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-indigo-500 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                    <span class="text-gray-600">contact@eatzhub.com</span>
                                </li>
                                <li class="flex items-start">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-indigo-500 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                    </svg>
                                    <span class="text-gray-600">+1 234 567 890</span>
                                </li>
                            </ul>
                        </div>
                        
                        <div>
                            <h4 class="text-lg font-semibold mb-4">{{ __('about.send_message') }}</h4>
                            <form action="#" method="POST" class="space-y-4">
                                @csrf
                                <div>
                                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">{{ __('about.name') }}</label>
                                    <input type="text" name="name" id="name" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                </div>
                                <div>
                                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">{{ __('about.email') }}</label>
                                    <input type="email" name="email" id="email" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                </div>
                                <div>
                                    <label for="message" class="block text-sm font-medium text-gray-700 mb-1">{{ __('about.message') }}</label>
                                    <textarea name="message" id="message" rows="4" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"></textarea>
                                </div>
                                <div>
                                    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition">
                                        {{ __('about.send_message_btn') }}
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout> 