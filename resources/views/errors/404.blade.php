<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Not Found - EatzHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#FF6B35',
                        'primary-dark': '#E55A2B',
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center">
    <div class="max-w-md w-full mx-auto px-6">
        <div class="bg-white rounded-lg shadow-lg p-8 text-center">
            <!-- Logo/Icon -->
            <div class="mb-6">
                <div class="w-20 h-20 mx-auto bg-yellow-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-search text-yellow-500 text-3xl"></i>
                </div>
            </div>
            
            <!-- Error Message -->
            <h1 class="text-3xl font-bold text-gray-800 mb-2">404</h1>
            <h2 class="text-xl font-semibold text-gray-700 mb-4">Page Not Found</h2>
            <p class="text-gray-600 mb-6">
                The page you're looking for doesn't exist or has been moved. Let's get you back on track!
            </p>
            
            <!-- Search Suggestions -->
            <div class="mb-6">
                <p class="text-sm text-gray-500 mb-3">Looking for something specific?</p>
                <div class="grid grid-cols-2 gap-2 text-sm">
                    <a href="{{ route('restaurants.index') }}" 
                       class="bg-gray-50 hover:bg-gray-100 p-2 rounded-lg transition">
                        <i class="fas fa-utensils text-primary mr-1"></i>
                        Restaurants
                    </a>
                    <a href="{{ route('home') }}#featured" 
                       class="bg-gray-50 hover:bg-gray-100 p-2 rounded-lg transition">
                        <i class="fas fa-star text-primary mr-1"></i>
                        Featured
                    </a>
                </div>
            </div>
            
            <!-- Actions -->
            <div class="space-y-3">
                <a href="{{ route('home') }}" 
                   class="block w-full bg-primary hover:bg-primary-dark text-white font-medium py-3 px-4 rounded-lg transition duration-200">
                    <i class="fas fa-home mr-2"></i>
                    Go to Homepage
                </a>
                
                <button onclick="history.back()" 
                        class="w-full bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-3 px-4 rounded-lg transition duration-200">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Go Back
                </button>
            </div>
            
            <!-- Additional Help -->
            <div class="mt-6 pt-6 border-t border-gray-200">
                <p class="text-sm text-gray-500 mb-3">Still can't find what you need?</p>
                <div class="flex justify-center space-x-4">
                    <a href="mailto:support@eatzhub.net" 
                       class="text-primary hover:text-primary-dark text-sm">
                        <i class="fas fa-envelope mr-1"></i>
                        Contact Support
                    </a>
                    <a href="{{ route('home') }}#help" 
                       class="text-primary hover:text-primary-dark text-sm">
                        <i class="fas fa-question-circle mr-1"></i>
                        Help Center
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="text-center mt-8">
            <p class="text-gray-400 text-sm">
                © {{ date('Y') }} EatzHub. All rights reserved.
            </p>
        </div>
    </div>
</body>
</html>