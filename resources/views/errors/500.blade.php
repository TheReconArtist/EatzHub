<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Server Error - EatzHub</title>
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
                <div class="w-20 h-20 mx-auto bg-red-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-exclamation-triangle text-red-500 text-3xl"></i>
                </div>
            </div>
            
            <!-- Error Message -->
            <h1 class="text-2xl font-bold text-gray-800 mb-4">¡Oops! Something went wrong</h1>
            <p class="text-gray-600 mb-6">
                We're experiencing a temporary server issue. Our team has been notified and is working to fix this.
            </p>
            
            <!-- Actions -->
            <div class="space-y-3">
                <button onclick="location.reload()" 
                        class="w-full bg-primary hover:bg-primary-dark text-white font-medium py-3 px-4 rounded-lg transition duration-200">
                    <i class="fas fa-redo mr-2"></i>
                    Try Again
                </button>
                
                <a href="{{ route('home') }}" 
                   class="block w-full bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-3 px-4 rounded-lg transition duration-200">
                    <i class="fas fa-home mr-2"></i>
                    Go to Homepage
                </a>
            </div>
            
            <!-- Additional Help -->
            <div class="mt-6 pt-6 border-t border-gray-200">
                <p class="text-sm text-gray-500 mb-3">Need immediate assistance?</p>
                <div class="flex justify-center space-x-4">
                    <a href="mailto:support@eatzhub.net" 
                       class="text-primary hover:text-primary-dark text-sm">
                        <i class="fas fa-envelope mr-1"></i>
                        Email Support
                    </a>
                    <a href="tel:+1234567890" 
                       class="text-primary hover:text-primary-dark text-sm">
                        <i class="fas fa-phone mr-1"></i>
                        Call Us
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