<x-app-layout>
    <div class="py-12 bg-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm rounded-lg p-6">
                <h1 class="text-3xl font-bold text-gray-900 mb-6">{{ __('Growth Partners Business Opportunity') }}</h1>
                
                <div class="prose max-w-none">
                    <p class="mb-4">{{ __('Join our network of growth partners and help expand EatzHub in your local area.') }}</p>
                    
                    <h2 class="text-2xl font-semibold mt-8 mb-4">{{ __('Benefits of becoming a Growth Partner') }}</h2>
                    <ul class="list-disc pl-6 mb-6">
                        <li class="mb-2">{{ __('Earn recurring commissions from restaurant sign-ups') }}</li>
                        <li class="mb-2">{{ __('Flexible work schedule - be your own boss') }}</li>
                        <li class="mb-2">{{ __('Low startup costs and quick return on investment') }}</li>
                        <li class="mb-2">{{ __('Full training and ongoing support from our team') }}</li>
                        <li class="mb-2">{{ __('Exclusive territory rights in your area') }}</li>
                    </ul>
                    
                    <h2 class="text-2xl font-semibold mt-8 mb-4">{{ __('How it works') }}</h2>
                    <ol class="list-decimal pl-6 mb-6">
                        <li class="mb-2">{{ __('Apply to become a Growth Partner in your area') }}</li>
                        <li class="mb-2">{{ __('Complete our comprehensive training program') }}</li>
                        <li class="mb-2">{{ __('Connect with local restaurants and sign them up to EatzHub') }}</li>
                        <li class="mb-2">{{ __('Earn commissions from each restaurant\'s orders') }}</li>
                        <li class="mb-2">{{ __('Build a team and expand your territory for increased earnings') }}</li>
                    </ol>
                    
                    <h2 class="text-2xl font-semibold mt-8 mb-4">{{ __('Commission Structure') }}</h2>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 mb-6">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Level') }}</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Commission Rate') }}</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Requirements') }}</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ __('Basic Partner') }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">2%</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ __('1-5 active restaurants') }}</td>
                                </tr>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ __('Silver Partner') }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">3%</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ __('6-15 active restaurants') }}</td>
                                </tr>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ __('Gold Partner') }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">4%</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ __('16-30 active restaurants') }}</td>
                                </tr>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ __('Platinum Partner') }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">5%</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ __('31+ active restaurants') }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="bg-primary-dark bg-opacity-10 p-6 rounded-lg mb-8">
                        <h3 class="text-xl font-semibold mb-3 text-primary-dark">{{ __('Ready to become a Growth Partner?') }}</h3>
                        <p class="mb-4">{{ __('Fill out the application form below and our team will contact you with next steps.') }}</p>
                        <a href="#application-form" class="inline-block bg-primary hover:bg-primary-dark text-white font-bold py-2 px-6 rounded transition">
                            {{ __('Apply Now') }}
                        </a>
                    </div>
                    
                    <h2 id="application-form" class="text-2xl font-semibold mt-8 mb-4">{{ __('Apply to become a Growth Partner') }}</h2>
                    <form action="#" method="POST" class="space-y-6">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700">{{ __('Full Name') }}</label>
                                <input type="text" name="name" id="name" class="mt-1 focus:ring-primary focus:border-primary block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                            </div>
                            
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700">{{ __('Email Address') }}</label>
                                <input type="email" name="email" id="email" class="mt-1 focus:ring-primary focus:border-primary block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                            </div>
                            
                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700">{{ __('Phone Number') }}</label>
                                <input type="tel" name="phone" id="phone" class="mt-1 focus:ring-primary focus:border-primary block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                            </div>
                            
                            <div>
                                <label for="city" class="block text-sm font-medium text-gray-700">{{ __('City/Region') }}</label>
                                <input type="text" name="city" id="city" class="mt-1 focus:ring-primary focus:border-primary block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                            </div>
                            
                            <div class="md:col-span-2">
                                <label for="experience" class="block text-sm font-medium text-gray-700">{{ __('Relevant Experience') }}</label>
                                <textarea name="experience" id="experience" rows="4" class="mt-1 focus:ring-primary focus:border-primary block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"></textarea>
                            </div>
                            
                            <div class="md:col-span-2">
                                <label for="why" class="block text-sm font-medium text-gray-700">{{ __('Why do you want to become a Growth Partner?') }}</label>
                                <textarea name="why" id="why" rows="4" class="mt-1 focus:ring-primary focus:border-primary block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"></textarea>
                            </div>
                        </div>
                        
                        <div class="flex items-center">
                            <input id="terms" name="terms" type="checkbox" class="h-4 w-4 text-primary focus:ring-primary border-gray-300 rounded">
                            <label for="terms" class="ml-2 block text-sm text-gray-900">
                                {{ __('I agree to the') }} <a href="#" class="text-primary hover:text-primary-dark">{{ __('Terms and Conditions') }}</a>
                            </label>
                        </div>
                        
                        <div>
                            <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-primary hover:bg-primary-dark focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                                {{ __('Submit Application') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout> 