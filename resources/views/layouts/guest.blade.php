<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'EatzHub') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

        <!-- Vite Assets -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Alpine.js via CDN -->
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3/dist/cdn.min.js"></script>

        <!-- Custom Styles -->
        <style type="text/tailwindcss">
            @theme {
                --color-primary: #b3e142;
                --color-primary-dark: #9cc936;
                --color-secondary: #222222;
                --color-accent: #ff6b6b;
            }
            
            body {
                font-family: 'Poppins', sans-serif;
                background-color: #f5f5f5;
            }
            
            .btn-primary {
                @apply bg-primary hover:bg-primary-dark text-white font-bold py-3 px-6 rounded-md transition duration-300;
            }
            
            .form-input {
                @apply w-full px-4 py-3 rounded-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-primary;
            }
            
            .auth-card {
                @apply w-full max-w-md bg-white/95 backdrop-blur-sm rounded-xl shadow-xl overflow-hidden;
            }
            
            .logo-animation {
                @apply transition-transform duration-300 ease-in-out;
            }
            
            .logo-animation:hover {
                @apply transform scale-110;
            }
            
            .login-container {
                background: linear-gradient(135deg, #f5f7fa 0%, #e4e9f2 100%);
                min-height: 100vh;
            }
            
            .login-box {
                @apply bg-white rounded-xl shadow-2xl;
            }
            
            .auth-container {
                @apply flex min-h-screen;
                background-color: #f8f9fa;
            }
            
            .left-side {
                @apply bg-secondary text-white w-1/2 flex flex-col items-center justify-center p-12 relative overflow-hidden;
                background: linear-gradient(135deg, #1e1e1e 0%, #2d2d2d 100%);
            }
            
            .left-side::after {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background-image: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM12 86c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm28-65c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm23-11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-6 60c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm29 22c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM32 63c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm57-13c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-9-21c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM60 91c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM35 41c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM12 60c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2z' fill='%23b3e142' fill-opacity='0.1' fill-rule='evenodd'/%3E%3C/svg%3E");
                opacity: 0.5;
                z-index: 0;
            }
            
            .right-side {
                @apply w-1/2 p-12 flex items-center justify-center;
            }
            
            @media (max-width: 1023px) {
                .auth-container {
                    @apply flex-col;
                }
                
                .left-side, .right-side {
                    @apply w-full;
                }
                
                .left-side {
                    @apply py-12 px-6;
                }
                
                .right-side {
                    @apply py-12 px-6;
                }
            }
            
            .social-btn {
                @apply flex items-center justify-center gap-2 py-2.5 px-4 rounded-md font-medium transition-all duration-300;
            }
            
            .social-btn-facebook {
                @apply bg-blue-600 hover:bg-blue-700 text-white;
            }
            
            .social-btn-google {
                @apply bg-red-600 hover:bg-red-700 text-white;
            }
        </style>
    </head>
    <body>
        <div class="auth-container">
            <!-- Left side: Logo and image -->
            <div class="left-side">
                <div class="relative z-10 text-center">
                    <a href="/" class="block mb-8">
                        <img src="{{ asset('images/logo.svg') }}" alt="EatzHub" class="h-32 mx-auto logo-animation">
                    </a>
                    <h1 class="text-4xl font-bold mb-3">Login</h1>
                    <p class="text-lg text-gray-300 mb-10 max-w-md mx-auto">
                        No commissions or hidden fees
                    </p>
                    <img src="{{ asset('images/food-delivery.jpg') }}" alt="Food Delivery" class="w-full max-w-sm mx-auto rounded-lg shadow-2xl">
                </div>
            </div>
            
            <!-- Right side: Form -->
            <div class="right-side">
                <div class="w-full max-w-md">
                    {{ $slot }}
                    
                    <!-- Footer -->
                    <div class="text-center mt-10 text-gray-500 text-sm">
                        <p>© {{ date('Y') }} EatzHub. All rights reserved</p>
                        <div class="flex justify-center mt-2 space-x-4">
                            <a href="#" class="text-gray-500 hover:text-primary transition">Terms</a>
                            <a href="#" class="text-gray-500 hover:text-primary transition">Privacy</a>
                            <a href="#" class="text-gray-500 hover:text-primary transition">Contact</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
