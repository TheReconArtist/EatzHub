@extends('layouts.admin')

@section('title', 'EatzHub System Documentation')

@section('content')

    <!-- Alpine.js Script for Tabs Management -->
    <script defer>
        document.addEventListener('alpine:init', () => {
            Alpine.data('documentationTabs', () => ({
                activeTab: 'introduccion',
                setActiveTab(tabId) {
                    this.activeTab = tabId;
                    // Save active tab to session storage for persistence
                    sessionStorage.setItem('eatzhub_docs_tab', tabId);
                },
                init() {
                    // Retrieve last active tab from session storage if available
                    const savedTab = sessionStorage.getItem('eatzhub_docs_tab');
                    if (savedTab) {
                        this.activeTab = savedTab;
                    }
                    
                    // Check if there's a hash in the URL and use it as active tab
                    const hash = window.location.hash.substring(1);
                    if (hash && document.getElementById(hash)) {
                        this.activeTab = hash;
                    }
                }
            }));
        });
    </script>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Page Header -->
            <div class="bg-white overflow-hidden shadow rounded-lg mb-6">
                <div class="px-4 py-5 sm:p-6">
                    <h1 class="text-2xl font-bold text-gray-900">EatzHub System Documentation</h1>
                    <p class="mt-2 text-sm text-gray-600">Complete guide for using and managing the EatzHub platform</p>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-6">
                    
                    <!-- Documentation Container with Tabs -->
                    <div x-data="documentationTabs" class="flex flex-col lg:flex-row">
                        
                        <!-- Sidebar Navigation for Tabs -->
                        <div class="lg:w-64 flex-shrink-0 border-r border-gray-200 pr-4 mb-6 lg:mb-0">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Documentation Sections</h3>
                            <nav class="space-y-1">
                                <a href="#introduccion" 
                                   @click.prevent="setActiveTab('introduccion')" 
                                   :class="{'bg-indigo-50 text-indigo-700 border-indigo-500': activeTab === 'introduccion', 'text-gray-600 hover:bg-gray-50 hover:text-gray-900': activeTab !== 'introduccion'}"
                                   class="flex items-center px-3 py-2 text-sm font-medium rounded-md border-l-4"
                                   :style="activeTab === 'introduccion' ? 'border-left-color: #6366f1;' : 'border-left-color: transparent;'">
                                    <span class="truncate">1. System Introduction</span>
                                </a>
                                
                                <a href="#modulos" 
                                   @click.prevent="setActiveTab('modulos')" 
                                   :class="{'bg-indigo-50 text-indigo-700 border-indigo-500': activeTab === 'modulos', 'text-gray-600 hover:bg-gray-50 hover:text-gray-900': activeTab !== 'modulos'}"
                                   class="flex items-center px-3 py-2 text-sm font-medium rounded-md border-l-4"
                                   :style="activeTab === 'modulos' ? 'border-left-color: #6366f1;' : 'border-left-color: transparent;'">
                                    <span class="truncate">2. Main Modules</span>
                                </a>
                                
                                <a href="#usuarios" 
                                   @click.prevent="setActiveTab('usuarios')" 
                                   :class="{'bg-indigo-50 text-indigo-700 border-indigo-500': activeTab === 'usuarios', 'text-gray-600 hover:bg-gray-50 hover:text-gray-900': activeTab !== 'usuarios'}"
                                   class="flex items-center px-3 py-2 text-sm font-medium rounded-md border-l-4"
                                   :style="activeTab === 'usuarios' ? 'border-left-color: #6366f1;' : 'border-left-color: transparent;'">
                                    <span class="truncate">3. User Management</span>
                                </a>
                                
                                <a href="#restaurantes" 
                                   @click.prevent="setActiveTab('restaurantes')" 
                                   :class="{'bg-indigo-50 text-indigo-700 border-indigo-500': activeTab === 'restaurantes', 'text-gray-600 hover:bg-gray-50 hover:text-gray-900': activeTab !== 'restaurantes'}"
                                   class="flex items-center px-3 py-2 text-sm font-medium rounded-md border-l-4"
                                   :style="activeTab === 'restaurantes' ? 'border-left-color: #6366f1;' : 'border-left-color: transparent;'">
                                    <span class="truncate">4. Restaurant Management</span>
                                </a>
                                
                                <a href="#pedidos" 
                                   @click.prevent="setActiveTab('pedidos')" 
                                   :class="{'bg-indigo-50 text-indigo-700 border-indigo-500': activeTab === 'pedidos', 'text-gray-600 hover:bg-gray-50 hover:text-gray-900': activeTab !== 'pedidos'}"
                                   class="flex items-center px-3 py-2 text-sm font-medium rounded-md border-l-4"
                                   :style="activeTab === 'pedidos' ? 'border-left-color: #6366f1;' : 'border-left-color: transparent;'">
                                    <span class="truncate">5. Order Management</span>
                                </a>
                                
                                <a href="#comisiones" 
                                   @click.prevent="setActiveTab('comisiones')" 
                                   :class="{'bg-indigo-50 text-indigo-700 border-indigo-500': activeTab === 'comisiones', 'text-gray-600 hover:bg-gray-50 hover:text-gray-900': activeTab !== 'comisiones'}"
                                   class="flex items-center px-3 py-2 text-sm font-medium rounded-md border-l-4"
                                   :style="activeTab === 'comisiones' ? 'border-left-color: #6366f1;' : 'border-left-color: transparent;'">
                                    <span class="truncate">6. Commission System</span>
                                </a>
                                
                                <a href="#sellers" 
                                   @click.prevent="setActiveTab('sellers')" 
                                   :class="{'bg-indigo-50 text-indigo-700 border-indigo-500': activeTab === 'sellers', 'text-gray-600 hover:bg-gray-50 hover:text-gray-900': activeTab !== 'sellers'}"
                                   class="flex items-center px-3 py-2 text-sm font-medium rounded-md border-l-4"
                                   :style="activeTab === 'sellers' ? 'border-left-color: #6366f1;' : 'border-left-color: transparent;'">
                                    <span class="truncate">7. Seller System</span>
                                </a>
                                
                                <a href="#categorias" 
                                   @click.prevent="setActiveTab('categorias')" 
                                   :class="{'bg-indigo-50 text-indigo-700 border-indigo-500': activeTab === 'categorias', 'text-gray-600 hover:bg-gray-50 hover:text-gray-900': activeTab !== 'categorias'}"
                                   class="flex items-center px-3 py-2 text-sm font-medium rounded-md border-l-4"
                                   :style="activeTab === 'categorias' ? 'border-left-color: #6366f1;' : 'border-left-color: transparent;'">
                                    <span class="truncate">8. Category Management</span>
                                </a>
                                
                                <a href="#ofertas" 
                                   @click.prevent="setActiveTab('ofertas')" 
                                   :class="{'bg-indigo-50 text-indigo-700 border-indigo-500': activeTab === 'ofertas', 'text-gray-600 hover:bg-gray-50 hover:text-gray-900': activeTab !== 'ofertas'}"
                                   class="flex items-center px-3 py-2 text-sm font-medium rounded-md border-l-4"
                                   :style="activeTab === 'ofertas' ? 'border-left-color: #6366f1;' : 'border-left-color: transparent;'">
                                    <span class="truncate">9. Special Offers</span>
                                </a>
                                
                                <a href="#configuracion" 
                                   @click.prevent="setActiveTab('configuracion')" 
                                   :class="{'bg-indigo-50 text-indigo-700 border-indigo-500': activeTab === 'configuracion', 'text-gray-600 hover:bg-gray-50 hover:text-gray-900': activeTab !== 'configuracion'}"
                                   class="flex items-center px-3 py-2 text-sm font-medium rounded-md border-l-4"
                                   :style="activeTab === 'configuracion' ? 'border-left-color: #6366f1;' : 'border-left-color: transparent;'">
                                    <span class="truncate">10. System Configuration</span>
                                </a>
                                
                                <a href="#integraciones" 
                                   @click.prevent="setActiveTab('integraciones')" 
                                   :class="{'bg-indigo-50 text-indigo-700 border-indigo-500': activeTab === 'integraciones', 'text-gray-600 hover:bg-gray-50 hover:text-gray-900': activeTab !== 'integraciones'}"
                                   class="flex items-center px-3 py-2 text-sm font-medium rounded-md border-l-4"
                                   :style="activeTab === 'integraciones' ? 'border-left-color: #6366f1;' : 'border-left-color: transparent;'">
                                    <span class="truncate">11. Integrations</span>
                                </a>
                                
                                <a href="#reportes" 
                                   @click.prevent="setActiveTab('reportes')" 
                                   :class="{'bg-indigo-50 text-indigo-700 border-indigo-500': activeTab === 'reportes', 'text-gray-600 hover:bg-gray-50 hover:text-gray-900': activeTab !== 'reportes'}"
                                   class="flex items-center px-3 py-2 text-sm font-medium rounded-md border-l-4"
                                   :style="activeTab === 'reportes' ? 'border-left-color: #6366f1;' : 'border-left-color: transparent;'">
                                    <span class="truncate">12. Reports and Analytics</span>
                                </a>
                                
                                <a href="#filtros" 
                                   @click.prevent="setActiveTab('filtros')" 
                                   :class="{'bg-indigo-50 text-indigo-700 border-indigo-500': activeTab === 'filtros', 'text-gray-600 hover:bg-gray-50 hover:text-gray-900': activeTab !== 'filtros'}"
                                   class="flex items-center px-3 py-2 text-sm font-medium rounded-md border-l-4"
                                   :style="activeTab === 'filtros' ? 'border-left-color: #6366f1;' : 'border-left-color: transparent;'">
                                    <span class="truncate">13. Filter Management</span>
                                </a>
                                
                                <a href="#plantillas" 
                                   @click.prevent="setActiveTab('plantillas')" 
                                   :class="{'bg-indigo-50 text-indigo-700 border-indigo-500': activeTab === 'plantillas', 'text-gray-600 hover:bg-gray-50 hover:text-gray-900': activeTab !== 'plantillas'}"
                                   class="flex items-center px-3 py-2 text-sm font-medium rounded-md border-l-4"
                                   :style="activeTab === 'plantillas' ? 'border-left-color: #6366f1;' : 'border-left-color: transparent;'">
                                    <span class="truncate">14. Menu Templates</span>
                                </a>
                                
                                <a href="#emails" 
                                   @click.prevent="setActiveTab('emails')" 
                                   :class="{'bg-indigo-50 text-indigo-700 border-indigo-500': activeTab === 'emails', 'text-gray-600 hover:bg-gray-50 hover:text-gray-900': activeTab !== 'emails'}"
                                   class="flex items-center px-3 py-2 text-sm font-medium rounded-md border-l-4"
                                   :style="activeTab === 'emails' ? 'border-left-color: #6366f1;' : 'border-left-color: transparent;'">
                                    <span class="truncate">15. Email Templates</span>
                                </a>
                                
                                <a href="#notificaciones" 
                                   @click.prevent="setActiveTab('notificaciones')" 
                                   :class="{'bg-indigo-50 text-indigo-700 border-indigo-500': activeTab === 'notificaciones', 'text-gray-600 hover:bg-gray-50 hover:text-gray-900': activeTab !== 'notificaciones'}"
                                   class="flex items-center px-3 py-2 text-sm font-medium rounded-md border-l-4"
                                   :style="activeTab === 'notificaciones' ? 'border-left-color: #6366f1;' : 'border-left-color: transparent;'">
                                    <span class="truncate">16. Notifications System</span>
                                </a>
                                
                                <a href="#retiros" 
                                   @click.prevent="setActiveTab('retiros')" 
                                   :class="{'bg-indigo-50 text-indigo-700 border-indigo-500': activeTab === 'retiros', 'text-gray-600 hover:bg-gray-50 hover:text-gray-900': activeTab !== 'retiros'}"
                                   class="flex items-center px-3 py-2 text-sm font-medium rounded-md border-l-4"
                                   :style="activeTab === 'retiros' ? 'border-left-color: #6366f1;' : 'border-left-color: transparent;'">
                                    <span class="truncate">17. Withdrawals & Banking</span>
                                </a>
                                
                                <a href="#requisitos" 
                                   @click.prevent="setActiveTab('requisitos')" 
                                   :class="{'bg-indigo-50 text-indigo-700 border-indigo-500': activeTab === 'requisitos', 'text-gray-600 hover:bg-gray-50 hover:text-gray-900': activeTab !== 'requisitos'}"
                                   class="flex items-center px-3 py-2 text-sm font-medium rounded-md border-l-4"
                                   :style="activeTab === 'requisitos' ? 'border-left-color: #6366f1;' : 'border-left-color: transparent;'">
                                    <span class="truncate">18. Technical Requirements</span>
                                </a>
                                
                                <a href="#problemas" 
                                   @click.prevent="setActiveTab('problemas')" 
                                   :class="{'bg-indigo-50 text-indigo-700 border-indigo-500': activeTab === 'problemas', 'text-gray-600 hover:bg-gray-50 hover:text-gray-900': activeTab !== 'problemas'}"
                                   class="flex items-center px-3 py-2 text-sm font-medium rounded-md border-l-4"
                                   :style="activeTab === 'problemas' ? 'border-left-color: #6366f1;' : 'border-left-color: transparent;'">
                                    <span class="truncate">19. Troubleshooting</span>
                                </a>
                            </nav>
                    </div>

                        <!-- Tab Content Area -->
                        <div class="lg:flex-1 lg:pl-6">
                            <!-- Tab 1: System Introduction -->
                            <div x-show="activeTab === 'introduccion'" id="introduccion" class="tab-content">
                                <h3 class="text-xl font-bold text-gray-900 mb-4">1. System Introduction</h3>
                        <div class="space-y-4 text-gray-700">
                            <p>
                                        EatzHub is a comprehensive restaurant and online order management platform. The system allows you to manage restaurants, 
                                        orders, users, commissions, and more from a centralized control panel.
                            </p>
                            <p>
                                        <strong>Main features:</strong>
                            </p>
                            <ul class="list-disc list-inside ml-4 space-y-1">
                                        <li>Restaurant and menu management</li>
                                        <li>Real-time order processing</li>
                                        <li>Flexible commission system</li>
                                        <li>Real-time notifications</li>
                                        <li>Payment system integration</li>
                                        <li>Shipday integration for deliveries</li>
                                        <li>Detailed analytics and reports</li>
                            </ul>

                                    <!-- Added example section -->
                                    <div class="mt-6 border-t pt-4">
                                        <h4 class="text-lg font-semibold text-gray-900 mb-3">Getting Started Example:</h4>
                                        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                                            <ol class="list-decimal list-inside space-y-2">
                                                <li><strong>Login to the system:</strong> Access <code class="bg-gray-100 px-1 rounded">https://yoursite.com/login</code> with your credentials (admin@eatzhub.com/admin123 for admin access)</li>
                                                <li><strong>Dashboard overview:</strong> The main dashboard displays key metrics including pending orders, total sales, active restaurants, and recent activity</li>
                                                <li><strong>Navigation:</strong> Use the sidebar menu to access different modules (Restaurants, Orders, Users, etc.)</li>
                                                <li><strong>Quick actions:</strong> The dashboard contains shortcut buttons for common tasks like adding a new restaurant or viewing recent orders</li>
                                            </ol>
                                        </div>
                                    </div>
                                </div>
                        </div>

                            <!-- Tab 2: Main Modules -->
                            <div x-show="activeTab === 'modulos'" id="modulos" class="tab-content" x-cloak>
                                <h3 class="text-xl font-bold text-gray-900 mb-4">2. Main Modules</h3>
                        <div class="space-y-4 text-gray-700">
                                    <p>EatzHub is divided into the following main modules:</p>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                                <div class="border rounded-lg p-4 bg-gray-50">
                                            <h4 class="font-semibold text-lg mb-2">Admin Panel</h4>
                                            <p>Control center for administrators with access to all system functions.</p>
                                </div>
                                
                                <div class="border rounded-lg p-4 bg-gray-50">
                                            <h4 class="font-semibold text-lg mb-2">Restaurant Panel</h4>
                                            <p>Interface for restaurants to manage their menus, orders, and settings.</p>
                                </div>
                                
                                <div class="border rounded-lg p-4 bg-gray-50">
                                            <h4 class="font-semibold text-lg mb-2">Customer Panel</h4>
                                            <p>Area for customers to view their order history and manage their accounts.</p>
                                </div>
                                
                                <div class="border rounded-lg p-4 bg-gray-50">
                                            <h4 class="font-semibold text-lg mb-2">Seller Panel</h4>
                                            <p>Interface for sellers who help onboard restaurants to the platform.</p>
                                        </div>
                                    </div>

                                    <!-- Added example section -->
                                    <div class="mt-6 border-t pt-4">
                                        <h4 class="text-lg font-semibold text-gray-900 mb-3">Accessing Different Modules - Examples:</h4>
                                        
                                        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200 mb-4">
                                            <h5 class="font-medium text-gray-900 mb-2">Admin Panel Access:</h5>
                                            <ol class="list-decimal list-inside space-y-2">
                                                <li>Login with administrator credentials</li>
                                                <li>You will be automatically redirected to the admin dashboard</li>
                                                <li>Use the sidebar to navigate between different management sections</li>
                                            </ol>
                                        </div>
                                        
                                        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200 mb-4">
                                            <h5 class="font-medium text-gray-900 mb-2">Restaurant Panel Access:</h5>
                                            <ol class="list-decimal list-inside space-y-2">
                                                <li>Login with restaurant owner credentials</li>
                                                <li>You will be redirected to the restaurant dashboard</li>
                                                <li>Use the sidebar to access menu management, orders, and settings</li>
                                                <li>Example URL: <code class="bg-gray-100 px-1 rounded">https://yoursite.com/restaurant/dashboard</code></li>
                                            </ol>
                                        </div>
                                        
                                        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                                            <h5 class="font-medium text-gray-900 mb-2">Switching Between Modules (Admin Only):</h5>
                                            <ol class="list-decimal list-inside space-y-2">
                                                <li>From the admin panel, click the "View as Restaurant" button in any restaurant's detail page</li>
                                                <li>To switch back, click the "Return to Admin" button in the top navigation bar</li>
                                            </ol>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Tab 3: User Management -->
                            <div x-show="activeTab === 'usuarios'" id="usuarios" class="tab-content" x-cloak>
                                <h3 class="text-xl font-bold text-gray-900 mb-4">3. User Management</h3>
                        <div class="space-y-4 text-gray-700">
                            <p>
                                        The system allows management of different types of users, each with specific roles and permissions.
                            </p>
                            
                                    <h4 class="font-semibold text-lg mt-4">User types:</h4>
                            <ul class="list-disc list-inside ml-4 space-y-2">
                                        <li><strong>Administrators:</strong> Complete access to all system functions.</li>
                                        <li><strong>Restaurants:</strong> Limited access to manage their own restaurant, menus, and orders.</li>
                                        <li><strong>Customers:</strong> Can place orders and manage their account.</li>
                                        <li><strong>Sellers:</strong> Help onboard new restaurants to the platform and earn commissions.</li>
                            </ul>
                            
                            <h4 class="font-semibold text-lg mt-4">Seller System Overview:</h4>
                            <p>EatzHub features an advanced seller system with two distinct types of sellers:</p>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                                <div class="border rounded-lg p-4 bg-green-50">
                                    <h5 class="font-semibold text-lg mb-2 text-green-800">
                                        <i class="fas fa-user-friends mr-2"></i>Local Sellers
                                    </h5>
                                    <ul class="text-sm text-green-700 space-y-1">
                                        <li>• Fixed commission per restaurant affiliation</li>
                                        <li>• No territorial restrictions</li>
                                        <li>• One-time payment upon successful restaurant onboarding</li>
                                        <li>• Focus on restaurant acquisition</li>
                                    </ul>
                                </div>
                                
                                <div class="border rounded-lg p-4 bg-purple-50">
                                    <h5 class="font-semibold text-lg mb-2 text-purple-800">
                                        <i class="fas fa-map-marked-alt mr-2"></i>Territorial Sellers
                                    </h5>
                                    <ul class="text-sm text-purple-700 space-y-1">
                                        <li>• Percentage commission on all sales in their territory</li>
                                        <li>• Exclusive rights to specific states/cities</li>
                                        <li>• Ongoing revenue from territory performance</li>
                                        <li>• Territory management and optimization</li>
                                    </ul>
                                </div>
                            </div>
                            
                            <h4 class="font-semibold text-lg mt-6">Seller Features:</h4>
                            <ul class="list-disc list-inside ml-4 space-y-2">
                                        <li><strong>Invitation Link System:</strong> Custom tracking links for restaurant recruitment</li>
                                        <li><strong>Commission Tracking:</strong> Real-time earnings and performance metrics</li>
                                        <li><strong>Territory Management:</strong> (Territorial sellers) Exclusive zone assignments</li>
                                        <li><strong>Analytics Dashboard:</strong> Comprehensive reporting and insights</li>
                                        <li><strong>Withdrawal System:</strong> Automated payout processing</li>
                                        <li><strong>Goal Setting:</strong> Performance targets and bonuses</li>
                            </ul>
                            
                                    <h4 class="font-semibold text-lg mt-4">User management functions:</h4>
                            <ul class="list-disc list-inside ml-4 space-y-2">
                                        <li>Create, edit, and delete users</li>
                                        <li>Assign roles and permissions</li>
                                        <li>Configure seller types and commission rates</li>
                                        <li>Manage territorial assignments</li>
                                        <li>Activate/deactivate accounts</li>
                                        <li>Reset passwords</li>
                                        <li>View activity history</li>
                            </ul>
                            
                            <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mt-4">
                                        <p class="font-semibold text-blue-700">Note:</p>
                                        <p class="text-blue-700">The system is designed to always maintain at least one active administrator user. You cannot delete the last administrator from the system.</p>
                                    </div>

                                    <!-- Added example section -->
                                    <div class="mt-6 border-t pt-4">
                                        <h4 class="text-lg font-semibold text-gray-900 mb-3">User Management Examples:</h4>
                                        
                                        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200 mb-4">
                                            <h5 class="font-medium text-gray-900 mb-2">Creating a New User:</h5>
                                            <ol class="list-decimal list-inside space-y-2">
                                                <li>Go to <strong>Users</strong> in the admin sidebar</li>
                                                <li>Click the <strong>Add User</strong> button in the top right</li>
                                                <li>Fill in the required fields (name, email, password, role)</li>
                                                <li>Select the appropriate role from the dropdown menu</li>
                                                <li>Click <strong>Create User</strong> to save</li>
                                            </ol>
                                            <div class="mt-2 text-sm text-gray-600">
                                                <strong>Example:</strong> To create a restaurant manager, select "Restaurant" as the role and associate them with a specific restaurant in the form.
                                            </div>
                                        </div>
                                        
                                        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200 mb-4">
                                            <h5 class="font-medium text-gray-900 mb-2">Creating a Territorial Seller:</h5>
                                            <ol class="list-decimal list-inside space-y-2">
                                                <li>Navigate to <strong>Sellers & Payments > Territory Management</strong></li>
                                                <li>Click <strong>Create New Seller</strong></li>
                                                <li>Fill in seller information (name, email, phone)</li>
                                                <li>Select <strong>Seller Type</strong>: "Territorial"</li>
                                                <li>Set <strong>Territorial Commission Rate</strong> (e.g., 8%)</li>
                                                <li>Assign territories:
                                                    <ul class="list-disc list-inside ml-6 mt-1 space-y-1 text-sm">
                                                        <li>Select states and cities</li>
                                                        <li>Set exclusivity rights</li>
                                                        <li>Configure territory boundaries</li>
                                                    </ul>
                                                </li>
                                                <li>Click <strong>Create Seller</strong> to save</li>
                                            </ol>
                                            <div class="mt-2 text-sm text-gray-600">
                                                <strong>Commission Example:</strong> A territorial seller with 8% commission rate earns $8 from every $100 order placed in their territory.
                                            </div>
                                        </div>
                                        
                                        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200 mb-4">
                                            <h5 class="font-medium text-gray-900 mb-2">Managing Invitation Links:</h5>
                                            <ol class="list-decimal list-inside space-y-2">
                                                <li>Go to <strong>Sellers & Payments > Referral System</strong></li>
                                                <li>View all active invitation links and their performance</li>
                                                <li>Click on any link to view detailed analytics:
                                                    <ul class="list-disc list-inside ml-6 mt-1 space-y-1 text-sm">
                                                        <li>Click-through rates</li>
                                                        <li>Conversion rates</li>
                                                        <li>Revenue generated</li>
                                                        <li>Geographic performance</li>
                                                    </ul>
                                                </li>
                                                <li>Deactivate underperforming links or create new ones</li>
                                            </ol>
                                            <div class="mt-2 text-sm text-gray-600">
                                                <strong>Performance Tip:</strong> Links with personalized messages and local relevance typically perform 40-60% better than generic links.
                                            </div>
                                        </div>
                                        
                                        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                                            <h5 class="font-medium text-gray-900 mb-2">Processing Seller Withdrawals:</h5>
                                            <ol class="list-decimal list-inside space-y-2">
                                                <li>Navigate to <strong>Sellers & Payments > All Withdrawals</strong></li>
                                                <li>Review pending withdrawal requests</li>
                                                <li>Verify seller balance and eligibility</li>
                                                <li>Click <strong>Approve</strong> to process payment</li>
                                                <li>System automatically updates seller balance</li>
                                                <li>Seller receives email confirmation</li>
                                            </ol>
                                            <div class="mt-2 text-sm text-gray-600">
                                                <strong>Processing Time:</strong> Approved withdrawals are typically processed within 2-3 business days via bank transfer.
                                            </div>
                                        </div>
                                        
                                        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                                            <h5 class="font-medium text-gray-900 mb-2">Resetting a User's Password:</h5>
                                            <ol class="list-decimal list-inside space-y-2">
                                                <li>Go to <strong>Users</strong> in the admin sidebar</li>
                                                <li>Find the user in the list and click the <strong>Edit</strong> icon (pencil)</li>
                                                <li>Scroll to the Password section</li>
                                                <li>Enter a new password in both fields</li>
                                                <li>Click <strong>Update User</strong> to save changes</li>
                                            </ol>
                                            <div class="mt-2 text-sm text-gray-600">
                                                <strong>Alternative:</strong> You can also click the <strong>Send Password Reset Link</strong> button, which will email the user a link to reset their own password.
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Tab 4: Restaurant Management -->
                            <div x-show="activeTab === 'restaurantes'" id="restaurantes" class="tab-content" x-cloak>
                                <h3 class="text-xl font-bold text-gray-900 mb-4">4. Restaurant Management</h3>
                        <div class="space-y-4 text-gray-700">
                            <p>
                                        The platform allows management of all aspects of registered restaurants.
                            </p>
                            
                                    <h4 class="font-semibold text-lg mt-4">Main functions:</h4>
                            <ul class="list-disc list-inside ml-4 space-y-2">
                                        <li>Create, edit, and delete restaurants</li>
                                        <li>Activate/deactivate restaurants</li>
                                        <li>Mark restaurants as featured</li>
                                        <li>Assign categories to restaurants</li>
                                        <li>Manage opening hours</li>
                                        <li>Configure delivery zones and rates</li>
                                        <li>Review ratings and comments</li>
                            </ul>
                            
                                    <h4 class="font-semibold text-lg mt-4">Menu management:</h4>
                            <p>
                                        Each restaurant can manage their menu, which includes:
                            </p>
                            <ul class="list-disc list-inside ml-4 space-y-2">
                                        <li>Product categories</li>
                                        <li>Products with images, descriptions, and prices</li>
                                        <li>Customizable options (sizes, ingredients, etc.)</li>
                                        <li>Add-ons and extras</li>
                                        <li>Special offers and promotions</li>
                                    </ul>

                                    <!-- Added example section -->
                                    <div class="mt-6 border-t pt-4">
                                        <h4 class="text-lg font-semibold text-gray-900 mb-3">Restaurant Management Examples:</h4>
                                        
                                        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200 mb-4">
                                            <h5 class="font-medium text-gray-900 mb-2">Adding a New Restaurant:</h5>
                                            <ol class="list-decimal list-inside space-y-2">
                                                <li>Navigate to <strong>Restaurants > Manage Restaurants</strong> in the admin sidebar</li>
                                                <li>Click the <strong>Add Restaurant</strong> button</li>
                                                <li>Fill in all required fields in the form:
                                                    <ul class="list-disc list-inside ml-6 mt-1 space-y-1 text-sm">
                                                        <li>Restaurant Name</li>
                                                        <li>Address and Contact Information</li>
                                                        <li>Restaurant Logo and Cover Images</li>
                                                        <li>Categories (select from existing options)</li>
                                                        <li>Opening Hours</li>
                                                        <li>Commission Rate</li>
                                                    </ul>
                                                </li>
                                                <li>Set the status to <strong>Active</strong> to make it visible to customers</li>
                                                <li>Click <strong>Create Restaurant</strong> to save</li>
                                            </ol>
                                            <div class="mt-2 text-sm text-gray-600">
                                                <strong>Important:</strong> After creating a restaurant, you should create a user account with the "Restaurant" role and associate it with this restaurant.
                                            </div>
                                        </div>
                                        
                                        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200 mb-4">
                                            <h5 class="font-medium text-gray-900 mb-2">Setting Up Restaurant Menu:</h5>
                                            <ol class="list-decimal list-inside space-y-2">
                                                <li>From the restaurant details page, click the <strong>Manage Menu</strong> tab</li>
                                                <li>First, create menu categories by clicking <strong>Add Category</strong>
                                                    <ul class="list-disc list-inside ml-6 mt-1 space-y-1 text-sm">
                                                        <li>Example categories: "Appetizers", "Main Courses", "Desserts", "Beverages"</li>
                                                    </ul>
                                                </li>
                                                <li>For each category, add products by clicking <strong>Add Product</strong>
                                                    <ul class="list-disc list-inside ml-6 mt-1 space-y-1 text-sm">
                                                        <li>Upload product image</li>
                                                        <li>Set name, description, and price</li>
                                                        <li>Configure options (if applicable)</li>
                            </ul>
                                                </li>
                                                <li>Arrange products by dragging and dropping them in the desired order</li>
                                            </ol>
                                            <div class="mt-2 text-sm text-gray-600">
                                                <strong>Tip:</strong> High-quality food images significantly increase order conversion rates. Ensure all products have appealing photos.
                                            </div>
                                        </div>
                                        
                                        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                                            <h5 class="font-medium text-gray-900 mb-2">Making a Restaurant Featured:</h5>
                                            <ol class="list-decimal list-inside space-y-2">
                                                <li>Go to <strong>Restaurants > Manage Restaurants</strong></li>
                                                <li>Find the restaurant in the list</li>
                                                <li>Click the <strong>Not Featured</strong> button in the Featured column</li>
                                                <li>The status will change to <strong>Featured</strong> with a star icon</li>
                                                <li>Featured restaurants appear prominently on the home page and in search results</li>
                                            </ol>
                                        </div>
                                    </div>
                                </div>
                        </div>
                            
                            <!-- Tab 5: Order Management -->
                            <div x-show="activeTab === 'pedidos'" id="pedidos" class="tab-content" x-cloak>
                                <h3 class="text-xl font-bold text-gray-900 mb-4">5. Order Management</h3>
                        <div class="space-y-4 text-gray-700">
                            <p>
                                        The system offers complete management of the order lifecycle.
                            </p>
                            
                                    <h4 class="font-semibold text-lg mt-4">Order statuses:</h4>
                            <ul class="list-disc list-inside ml-4 space-y-2">
                                        <li><strong>Pending:</strong> Order received, awaiting confirmation</li>
                                        <li><strong>Confirmed:</strong> Order accepted by the restaurant</li>
                                        <li><strong>Preparing:</strong> Order in preparation process</li>
                                        <li><strong>Ready for pickup:</strong> Order prepared and ready to be picked up</li>
                                        <li><strong>On the way:</strong> Order in delivery process</li>
                                        <li><strong>Delivered:</strong> Order delivered to the customer</li>
                                        <li><strong>Cancelled:</strong> Order cancelled</li>
                            </ul>
                            
                                    <h4 class="font-semibold text-lg mt-4">Management functions:</h4>
                            <ul class="list-disc list-inside ml-4 space-y-2">
                                        <li>View all orders in real-time</li>
                                        <li>Filter orders by status, restaurant, or customer</li>
                                        <li>Update order statuses</li>
                                        <li>Process refunds and cancellations</li>
                                        <li>Integration with delivery systems (Shipday)</li>
                                        <li>Real-time notifications of status changes</li>
                            </ul>
                            
                            <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4 mt-4">
                                        <p class="font-semibold text-yellow-700">Important:</p>
                                        <p class="text-yellow-700">Status changes generate automatic notifications for both the customer and the restaurant.</p>
                                    </div>

                                    <!-- Added example section -->
                                    <div class="mt-6 border-t pt-4">
                                        <h4 class="text-lg font-semibold text-gray-900 mb-3">Order Management Examples:</h4>
                                        
                                        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200 mb-4">
                                            <h5 class="font-medium text-gray-900 mb-2">Processing a New Order:</h5>
                                            <ol class="list-decimal list-inside space-y-2">
                                                <li>When a new order arrives, you'll receive a real-time notification</li>
                                                <li>Go to <strong>Orders > All Orders</strong> in the sidebar</li>
                                                <li>New orders will appear at the top of the list with <strong>Pending</strong> status</li>
                                                <li>Click on the order number to view details</li>
                                                <li>Review the order items, delivery address, and payment status</li>
                                                <li>Use the <strong>Update Status</strong> dropdown to change to <strong>Confirmed</strong></li>
                                            </ol>
                                            <div class="mt-2 text-sm text-gray-600">
                                                <strong>Important:</strong> The restaurant will be notified of the new order and must confirm it from their dashboard before preparing.
                                            </div>
                                        </div>
                                        
                                        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200 mb-4">
                                            <h5 class="font-medium text-gray-900 mb-2">Tracking Order Progress:</h5>
                                            <ol class="list-decimal list-inside space-y-2">
                                                <li>Open the order details page by clicking on the order number</li>
                                                <li>The current status is displayed prominently at the top</li>
                                                <li>The order timeline shows all status changes with timestamps</li>
                                                <li>If integrated with Shipday, you'll see the driver's location in real-time</li>
                                                <li>You can manually update the status using the dropdown at the bottom of the page</li>
                                            </ol>
                                            <div class="mt-2 text-sm text-gray-600">
                                                <strong>Example workflow:</strong> Pending → Confirmed → Preparing → Ready for pickup → On the way → Delivered
                                            </div>
                                        </div>
                                        
                                        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                                            <h5 class="font-medium text-gray-900 mb-2">Processing a Refund:</h5>
                                            <ol class="list-decimal list-inside space-y-2">
                                                <li>Navigate to the order details page</li>
                                                <li>Scroll down to <strong>Order Actions</strong></li>
                                                <li>Click the <strong>Process Refund</strong> button (only available for completed orders)</li>
                                                <li>In the refund form:
                                                    <ul class="list-disc list-inside ml-6 mt-1 space-y-1 text-sm">
                                                        <li>Select full or partial refund</li>
                                                        <li>Enter the refund amount if partial</li>
                                                        <li>Provide a reason for the refund</li>
                                                    </ul>
                                                </li>
                                                <li>Click <strong>Process Refund</strong> to submit</li>
                                                <li>The system will automatically process the refund through the payment gateway</li>
                                            </ol>
                                            <div class="mt-2 text-sm text-gray-600">
                                                <strong>Note:</strong> Refund availability depends on the payment method and time elapsed since the order completion.
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Tab 6: Commission System -->
                            <div x-show="activeTab === 'comisiones'" id="comisiones" class="tab-content" x-cloak>
                                <h3 class="text-xl font-bold text-gray-900 mb-4">6. Commission System</h3>
                        <div class="space-y-4 text-gray-700">
                            <p>
                                        EatzHub includes a flexible commission system for restaurants and sellers, featuring an advanced territorial seller system.
                            </p>
                            
                            <h4 class="font-semibold text-lg mt-4">Commission Structure Overview:</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                                <div class="border rounded-lg p-4 bg-blue-50">
                                    <h5 class="font-semibold text-lg mb-2 text-blue-800">
                                        <i class="fas fa-store mr-2"></i>Restaurant Commissions
                                    </h5>
                                    <ul class="text-sm text-blue-700 space-y-1">
                                        <li>• Platform commission on each order</li>
                                        <li>• Flexible rate structure (percentage or fixed)</li>
                                        <li>• Volume-based tier system</li>
                                        <li>• Custom rates per restaurant</li>
                                    </ul>
                                </div>
                                
                                <div class="border rounded-lg p-4 bg-green-50">
                                    <h5 class="font-semibold text-lg mb-2 text-green-800">
                                        <i class="fas fa-users mr-2"></i>Seller Commissions
                                    </h5>
                                    <ul class="text-sm text-green-700 space-y-1">
                                        <li>• Local sellers: Fixed referral commission</li>
                                        <li>• Territorial sellers: Percentage of territory sales</li>
                                        <li>• Automatic commission calculation</li>
                                        <li>• Real-time earnings tracking</li>
                                    </ul>
                                </div>
                            </div>
                            
                                    <h4 class="font-semibold text-lg mt-6">Commission types:</h4>
                            <ul class="list-disc list-inside ml-4 space-y-2">
                                        <li><strong>Order commission:</strong> Percentage of the total order value</li>
                                        <li><strong>Fixed commission:</strong> Fixed value for each processed order</li>
                                        <li><strong>Tiered commission:</strong> Varies according to sales volume</li>
                                        <li><strong>Local seller commission:</strong> Fixed amount per restaurant onboarded</li>
                                        <li><strong>Territorial seller commission:</strong> Percentage of all sales in assigned territory</li>
                            </ul>
                            
                            <h4 class="font-semibold text-lg mt-4">Territorial Commission System:</h4>
                            <div class="bg-purple-50 border-l-4 border-purple-500 p-4 mt-4">
                                <h5 class="font-semibold text-purple-700 mb-2">How Territorial Commissions Work:</h5>
                                <ol class="list-decimal list-inside space-y-2 text-purple-700">
                                    <li>Territorial sellers are assigned exclusive rights to specific states/cities</li>
                                    <li>When any restaurant in their territory receives an order, they earn a commission</li>
                                    <li>Commission is calculated as a percentage of the order total</li>
                                    <li>Payments are processed automatically when orders are completed</li>
                                    <li>Sellers can track earnings in real-time through their dashboard</li>
                                </ol>
                                <div class="mt-3 p-3 bg-purple-100 rounded">
                                    <p class="text-sm font-medium text-purple-800">Example Calculation:</p>
                                    <p class="text-sm text-purple-700">
                                        Order Total: $100 | Territorial Commission Rate: 8% | Seller Earnings: $8.00
                                    </p>
                                </div>
                            </div>
                            
                                    <h4 class="font-semibold text-lg mt-4">Management functions:</h4>
                            <ul class="list-disc list-inside ml-4 space-y-2">
                                        <li>Configure different commission structures</li>
                                        <li>Assign specific commissions by restaurant</li>
                                        <li>Set default commissions</li>
                                        <li>Apply temporary overrides</li>
                                        <li>View commission history</li>
                                        <li>Generate commission reports</li>
                                        <li>Simulate commission calculations</li>
                                    </ul>

                                    <!-- Added example section -->
                                    <div class="mt-6 border-t pt-4">
                                        <h4 class="text-lg font-semibold text-gray-900 mb-3">Commission Management Examples:</h4>
                                        
                                        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200 mb-4">
                                            <h5 class="font-medium text-gray-900 mb-2">Setting Up Default Commission Rate:</h5>
                                            <ol class="list-decimal list-inside space-y-2">
                                                <li>Navigate to <strong>Commissions > Settings</strong> in the admin sidebar</li>
                                                <li>In the Default Commission section, click <strong>Edit</strong></li>
                                                <li>Choose the commission type (percentage or fixed)</li>
                                                <li>If percentage: Enter the rate (e.g., 15%)</li>
                                                <li>If fixed: Enter the amount per order (e.g., $2.50)</li>
                                                <li>Click <strong>Save Changes</strong></li>
                                            </ol>
                                            <div class="mt-2 text-sm text-gray-600">
                                                <strong>Note:</strong> This default rate will apply to all new restaurants unless specifically overridden.
                                            </div>
                                        </div>
                                        
                                        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200 mb-4">
                                            <h5 class="font-medium text-gray-900 mb-2">Creating a Tiered Commission Structure:</h5>
                                            <ol class="list-decimal list-inside space-y-2">
                                                <li>Go to <strong>Commissions > Commission Structures</strong></li>
                                                <li>Click <strong>Create New Structure</strong></li>
                                                <li>Name the structure (e.g., "Volume-Based Commission")</li>
                                                <li>Add tiers by clicking <strong>Add Tier</strong> for each level:
                                                    <ul class="list-disc list-inside ml-6 mt-1 space-y-1 text-sm">
                                                        <li>Tier 1: $0-$1,000 monthly sales = 15% commission</li>
                                                        <li>Tier 2: $1,001-$5,000 monthly sales = 12% commission</li>
                                                        <li>Tier 3: $5,001+ monthly sales = 10% commission</li>
                            </ul>
                                                </li>
                                                <li>Set the evaluation period (monthly, quarterly, yearly)</li>
                                                <li>Click <strong>Create Structure</strong> to save</li>
                                            </ol>
                                        </div>
                                        
                                        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                                            <h5 class="font-medium text-gray-900 mb-2">Assigning a Commission Structure to a Restaurant:</h5>
                                            <ol class="list-decimal list-inside space-y-2">
                                                <li>Go to <strong>Restaurants > Manage Restaurants</strong></li>
                                                <li>Find the restaurant and click <strong>Edit</strong></li>
                                                <li>Scroll to the <strong>Commission Settings</strong> section</li>
                                                <li>Select the commission structure from the dropdown</li>
                                                <li>Optionally, set a specific override rate for this restaurant</li>
                                                <li>Specify the effective date if needed</li>
                                                <li>Click <strong>Update Restaurant</strong> to save changes</li>
                                            </ol>
                                            <div class="mt-2 text-sm text-gray-600">
                                                <strong>Example:</strong> Assign the "Volume-Based Commission" structure to high-volume restaurants to encourage sales growth.
                                            </div>
                                        </div>
                                    </div>
                                </div>
                        </div>
                            
                            <!-- Tab 7: Seller System -->
                            <div x-show="activeTab === 'sellers'" id="sellers" class="tab-content" x-cloak>
                                <h3 class="text-xl font-bold text-gray-900 mb-4">7. Seller System</h3>
                        <div class="space-y-4 text-gray-700">
                            <p>
                                        EatzHub features an advanced seller system with two distinct types of sellers: local and territorial.
                            </p>
                            
                            <h4 class="font-semibold text-lg mt-4">Local Sellers:</h4>
                            <p>Local sellers are fixed commission per restaurant affiliation. They have no territorial restrictions and receive a one-time payment upon successful restaurant onboarding.</p>
                            
                            <h4 class="font-semibold text-lg mt-4">Territorial Sellers:</h4>
                            <p>Territorial sellers earn a percentage commission on all sales in their territory. They have exclusive rights to specific states/cities and ongoing revenue from territory performance. Territory management and optimization is key for their success.</p>
                            
                            <h4 class="font-semibold text-lg mt-6">Seller Features:</h4>
                            <ul class="list-disc list-inside ml-4 space-y-2">
                                        <li><strong>Invitation Link System:</strong> Custom tracking links for restaurant recruitment</li>
                                        <li><strong>Commission Tracking:</strong> Real-time earnings and performance metrics</li>
                                        <li><strong>Territory Management:</strong> Exclusive zone assignments</li>
                                        <li><strong>Analytics Dashboard:</strong> Comprehensive reporting and insights</li>
                                        <li><strong>Withdrawal System:</strong> Automated payout processing</li>
                                        <li><strong>Goal Setting:</strong> Performance targets and bonuses</li>
                            </ul>
                            
                                    <h4 class="font-semibold text-lg mt-4">User management functions:</h4>
                            <ul class="list-disc list-inside ml-4 space-y-2">
                                        <li>Create, edit, and delete users</li>
                                        <li>Assign roles and permissions</li>
                                        <li>Configure seller types and commission rates</li>
                                        <li>Manage territorial assignments</li>
                                        <li>Activate/deactivate accounts</li>
                                        <li>Reset passwords</li>
                                        <li>View activity history</li>
                            </ul>
                            
                            <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mt-4">
                                        <p class="font-semibold text-blue-700">Note:</p>
                                        <p class="text-blue-700">The system is designed to always maintain at least one active administrator user. You cannot delete the last administrator from the system.</p>
                                    </div>

                                    <!-- Added example section -->
                                    <div class="mt-6 border-t pt-4">
                                        <h4 class="text-lg font-semibold text-gray-900 mb-3">User Management Examples:</h4>
                                        
                                        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200 mb-4">
                                            <h5 class="font-medium text-gray-900 mb-2">Creating a New User:</h5>
                                            <ol class="list-decimal list-inside space-y-2">
                                                <li>Go to <strong>Users</strong> in the admin sidebar</li>
                                                <li>Click the <strong>Add User</strong> button in the top right</li>
                                                <li>Fill in the required fields (name, email, password, role)</li>
                                                <li>Select the appropriate role from the dropdown menu</li>
                                                <li>Click <strong>Create User</strong> to save</li>
                                            </ol>
                                            <div class="mt-2 text-sm text-gray-600">
                                                <strong>Example:</strong> To create a restaurant manager, select "Restaurant" as the role and associate them with a specific restaurant in the form.
                                            </div>
                                        </div>
                                        
                                        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200 mb-4">
                                            <h5 class="font-medium text-gray-900 mb-2">Creating a Territorial Seller:</h5>
                                            <ol class="list-decimal list-inside space-y-2">
                                                <li>Navigate to <strong>Sellers & Payments > Territory Management</strong></li>
                                                <li>Click <strong>Create New Seller</strong></li>
                                                <li>Fill in seller information (name, email, phone)</li>
                                                <li>Select <strong>Seller Type</strong>: "Territorial"</li>
                                                <li>Set <strong>Territorial Commission Rate</strong> (e.g., 8%)</li>
                                                <li>Assign territories:
                                                    <ul class="list-disc list-inside ml-6 mt-1 space-y-1 text-sm">
                                                        <li>Select states and cities</li>
                                                        <li>Set exclusivity rights</li>
                                                        <li>Configure territory boundaries</li>
                                                    </ul>
                                                </li>
                                                <li>Click <strong>Create Seller</strong> to save</li>
                                            </ol>
                                            <div class="mt-2 text-sm text-gray-600">
                                                <strong>Commission Example:</strong> A territorial seller with 8% commission rate earns $8 from every $100 order placed in their territory.
                                            </div>
                                        </div>
                                        
                                        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200 mb-4">
                                            <h5 class="font-medium text-gray-900 mb-2">Managing Invitation Links:</h5>
                                            <ol class="list-decimal list-inside space-y-2">
                                                <li>Go to <strong>Sellers & Payments > Referral System</strong></li>
                                                <li>View all active invitation links and their performance</li>
                                                <li>Click on any link to view detailed analytics:
                                                    <ul class="list-disc list-inside ml-6 mt-1 space-y-1 text-sm">
                                                        <li>Click-through rates</li>
                                                        <li>Conversion rates</li>
                                                        <li>Revenue generated</li>
                                                        <li>Geographic performance</li>
                                                    </ul>
                                                </li>
                                                <li>Deactivate underperforming links or create new ones</li>
                                            </ol>
                                            <div class="mt-2 text-sm text-gray-600">
                                                <strong>Performance Tip:</strong> Links with personalized messages and local relevance typically perform 40-60% better than generic links.
                                            </div>
                                        </div>
                                        
                                        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                                            <h5 class="font-medium text-gray-900 mb-2">Processing Seller Withdrawals:</h5>
                                            <ol class="list-decimal list-inside space-y-2">
                                                <li>Navigate to <strong>Sellers & Payments > All Withdrawals</strong></li>
                                                <li>Review pending withdrawal requests</li>
                                                <li>Verify seller balance and eligibility</li>
                                                <li>Click <strong>Approve</strong> to process payment</li>
                                                <li>System automatically updates seller balance</li>
                                                <li>Seller receives email confirmation</li>
                                            </ol>
                                            <div class="mt-2 text-sm text-gray-600">
                                                <strong>Processing Time:</strong> Approved withdrawals are typically processed within 2-3 business days via bank transfer.
                                            </div>
                                        </div>
                                        
                                        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                                            <h5 class="font-medium text-gray-900 mb-2">Resetting a User's Password:</h5>
                                            <ol class="list-decimal list-inside space-y-2">
                                                <li>Go to <strong>Users</strong> in the admin sidebar</li>
                                                <li>Find the user in the list and click the <strong>Edit</strong> icon (pencil)</li>
                                                <li>Scroll to the Password section</li>
                                                <li>Enter a new password in both fields</li>
                                                <li>Click <strong>Update User</strong> to save changes</li>
                                            </ol>
                                            <div class="mt-2 text-sm text-gray-600">
                                                <strong>Alternative:</strong> You can also click the <strong>Send Password Reset Link</strong> button, which will email the user a link to reset their own password.
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Tab 8: Category Management -->
                            <div x-show="activeTab === 'categorias'" id="categorias" class="tab-content" x-cloak>
                                <h3 class="text-xl font-bold text-gray-900 mb-4">8. Category Management</h3>
                        <div class="space-y-4 text-gray-700">
                            <p>
                                        The system allows management of categories to classify restaurants.
                            </p>
                            
                                    <h4 class="font-semibold text-lg mt-4">Main functions:</h4>
                            <ul class="list-disc list-inside ml-4 space-y-2">
                                        <li>Create, edit, and delete categories</li>
                                        <li>Assign icons and colors to categories</li>
                                        <li>Organize categories by order of importance</li>
                                        <li>Activate/deactivate categories</li>
                                        <li>Assign multiple categories to a restaurant</li>
                            </ul>
                            
                            <p class="mt-4">
                                        Categories are fundamental for navigation and search in the platform, allowing customers to quickly find
                                        the type of restaurant they are looking for.
                                    </p>

                                    <!-- Added example section -->
                                    <div class="mt-6 border-t pt-4">
                                        <h4 class="text-lg font-semibold text-gray-900 mb-3">Category Management Examples:</h4>
                                        
                                        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200 mb-4">
                                            <h5 class="font-medium text-gray-900 mb-2">Creating a New Category:</h5>
                                            <ol class="list-decimal list-inside space-y-2">
                                                <li>Navigate to <strong>Categories > Manage Categories</strong> in the admin sidebar</li>
                                                <li>Click the <strong>Add Category</strong> button</li>
                                                <li>Fill in the required fields:
                                                    <ul class="list-disc list-inside ml-6 mt-1 space-y-1 text-sm">
                                                        <li>Name (e.g., "Italian", "Fast Food", "Vegetarian")</li>
                                                        <li>Description (optional but recommended for SEO)</li>
                                                        <li>Upload an icon image (recommended size: 64x64px)</li>
                                                        <li>Select a color (used for visual identification)</li>
                                                    </ul>
                                                </li>
                                                <li>Set the display order (lower numbers appear first)</li>
                                                <li>Toggle the "Active" switch to make it visible</li>
                                                <li>Click <strong>Create Category</strong> to save</li>
                                            </ol>
                                            <div class="mt-2 text-sm text-gray-600">
                                                <strong>Best practice:</strong> Use consistent icon styles and complementary colors for a professional look.
                                            </div>
                                        </div>
                                        
                                        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200 mb-4">
                                            <h5 class="font-medium text-gray-900 mb-2">Assigning Categories to a Restaurant:</h5>
                                            <ol class="list-decimal list-inside space-y-2">
                                                <li>Go to <strong>Restaurants > Manage Restaurants</strong></li>
                                                <li>Select a restaurant to edit</li>
                                                <li>Scroll to the <strong>Categories</strong> section</li>
                                                <li>Use the multi-select dropdown to choose applicable categories
                                                    <ul class="list-disc list-inside ml-6 mt-1 space-y-1 text-sm">
                                                        <li>A restaurant can belong to multiple categories (e.g., "Italian" and "Pizza")</li>
                                                        <li>The primary category should be listed first</li>
                                                    </ul>
                                                </li>
                                                <li>Click <strong>Update Restaurant</strong> to save changes</li>
                                            </ol>
                                        </div>
                                        
                                        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                                            <h5 class="font-medium text-gray-900 mb-2">Reordering Categories:</h5>
                                            <ol class="list-decimal list-inside space-y-2">
                                                <li>Go to <strong>Categories > Manage Categories</strong></li>
                                                <li>Click the <strong>Reorder</strong> button at the top of the page</li>
                                                <li>In the reorder view, drag and drop categories in the desired sequence
                                                    <ul class="list-disc list-inside ml-6 mt-1 space-y-1 text-sm">
                                                        <li>Categories at the top will appear first in navigation menus</li>
                                                        <li>Popular categories should be positioned prominently</li>
                                                    </ul>
                                                </li>
                                                <li>Click <strong>Save Order</strong> when finished</li>
                                            </ol>
                                            <div class="mt-2 text-sm text-gray-600">
                                                <strong>Strategy tip:</strong> Analyze which categories get the most traffic and position them at the top for better user experience.
                                            </div>
                                        </div>
                                    </div>
                                </div>
                        </div>
                            
                            <!-- Tab 9: Special Offers -->
                            <div x-show="activeTab === 'ofertas'" id="ofertas" class="tab-content" x-cloak>
                                <h3 class="text-xl font-bold text-gray-900 mb-4">9. Special Offers</h3>
                        <div class="space-y-4 text-gray-700">
                            <p>
                                        The platform allows creating and managing special offers both at a general level and by restaurant.
                            </p>
                            
                                    <h4 class="font-semibold text-lg mt-4">Offer types:</h4>
                            <ul class="list-disc list-inside ml-4 space-y-2">
                                        <li><strong>Percentage discounts:</strong> Price reduction by percentage</li>
                                        <li><strong>Fixed discounts:</strong> Price reduction by a fixed amount</li>
                                        <li><strong>Free products:</strong> Get a free product with purchase</li>
                                        <li><strong>2-for-1 and similar:</strong> Offers for multiple products</li>
                                        <li><strong>Free delivery:</strong> No delivery fee</li>
                            </ul>
                            
                                    <h4 class="font-semibold text-lg mt-4">Management functions:</h4>
                            <ul class="list-disc list-inside ml-4 space-y-2">
                                        <li>Create, edit, and delete offers</li>
                                        <li>Set start and end dates</li>
                                        <li>Define application conditions</li>
                                        <li>Feature offers on the platform</li>
                                        <li>Limit the number of uses</li>
                                        <li>Set minimum order value</li>
                            </ul>
                            
                            <div class="bg-green-50 border-l-4 border-green-500 p-4 mt-4">
                                        <p class="font-semibold text-green-700">Recommendation:</p>
                                        <p class="text-green-700">Featured special offers significantly increase restaurant visibility and order volume.</p>
                                    </div>

                                    <!-- Added example section -->
                                    <div class="mt-6 border-t pt-4">
                                        <h4 class="text-lg font-semibold text-gray-900 mb-3">Special Offers Examples:</h4>
                                        
                                        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200 mb-4">
                                            <h5 class="font-medium text-gray-900 mb-2">Creating a Percentage Discount Offer:</h5>
                                            <ol class="list-decimal list-inside space-y-2">
                                                <li>Navigate to <strong>Special Offers > Manage Offers</strong> in the admin sidebar</li>
                                                <li>Click the <strong>Create New Offer</strong> button</li>
                                                <li>Fill in the basic information:
                                                    <ul class="list-disc list-inside ml-6 mt-1 space-y-1 text-sm">
                                                        <li>Title: "Weekend Special - 20% Off"</li>
                                                        <li>Description: Brief explanation of the offer</li>
                                                        <li>Upload an eye-catching image</li>
                                                    </ul>
                                                </li>
                                                <li>Select <strong>Discount Type</strong>: "Percentage"</li>
                                                <li>Enter <strong>Discount Value</strong>: "20" (for 20%)</li>
                                                <li>Set validity period:
                                                    <ul class="list-disc list-inside ml-6 mt-1 space-y-1 text-sm">
                                                        <li>Start Date: Friday, 6:00 PM</li>
                                                        <li>End Date: Sunday, 11:59 PM</li>
                                                    </ul>
                                                </li>
                                                <li>Select applicable restaurants or "All Restaurants"</li>
                                                <li>Set minimum order value if needed (e.g., $25)</li>
                                                <li>Toggle <strong>Active</strong> to enable the offer</li>
                                                <li>Click <strong>Create Offer</strong> to save</li>
                                            </ol>
                                            <div class="mt-2 text-sm text-gray-600">
                                                <strong>Marketing tip:</strong> Promote weekend offers in Thursday and Friday email campaigns to maximize visibility.
                                            </div>
                                        </div>
                                        
                                        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200 mb-4">
                                            <h5 class="font-medium text-gray-900 mb-2">Setting Up a Free Delivery Promotion:</h5>
                                            <ol class="list-decimal list-inside space-y-2">
                                                <li>Go to <strong>Special Offers > Manage Offers</strong></li>
                                                <li>Click <strong>Create New Offer</strong></li>
                                                <li>Enter title: "Free Delivery on Orders Over $30"</li>
                                                <li>Select <strong>Discount Type</strong>: "Free Delivery"</li>
                                                <li>Set minimum order value: "$30"</li>
                                                <li>Choose validity period (e.g., entire month)</li>
                                                <li>Limit usage per customer if desired (e.g., 3 times per user)</li>
                                                <li>Select applicable restaurants or specific delivery zones</li>
                                                <li>Toggle <strong>Featured</strong> to highlight the offer</li>
                                                <li>Click <strong>Create Offer</strong> to save</li>
                                            </ol>
                                            <div class="mt-2 text-sm text-gray-600">
                                                <strong>Implementation example:</strong> Free delivery offers work particularly well for restaurants with higher-than-average delivery fees.
                                            </div>
                                        </div>
                                        
                                        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                                            <h5 class="font-medium text-gray-900 mb-2">Creating a Buy-One-Get-One (BOGO) Offer:</h5>
                                            <ol class="list-decimal list-inside space-y-2">
                                                <li>Navigate to <strong>Special Offers > Manage Offers</strong></li>
                                                <li>Click <strong>Create New Offer</strong></li>
                                                <li>Enter title: "Buy One Pizza, Get One Free"</li>
                                                <li>Select <strong>Discount Type</strong>: "BOGO"</li>
                                                <li>Select product category: "Pizzas"</li>
                                                <li>Set conditions:
                                                    <ul class="list-disc list-inside ml-6 mt-1 space-y-1 text-sm">
                                                        <li>Buy quantity: 1</li>
                                                        <li>Get quantity: 1</li>
                                                        <li>Discount on second item: 100%</li>
                                                    </ul>
                                                </li>
                                                <li>Choose specific restaurants that offer pizza</li>
                                                <li>Set validity period (usually shorter for BOGO offers)</li>
                                                <li>Toggle <strong>Apply to equal or lesser value</strong> to ensure the free item is equal or lesser in price</li>
                                                <li>Click <strong>Create Offer</strong> to save</li>
                                            </ol>
                                            <div class="mt-2 text-sm text-gray-600">
                                                <strong>Business impact:</strong> BOGO offers typically increase average order value by 35-40% while only reducing margins on select items.
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Remaining tabs will be added in the next edit -->
                            
                            <!-- Tab 10: System Configuration -->
                            <div x-show="activeTab === 'configuracion'" id="configuracion" class="tab-content" x-cloak>
                                <h3 class="text-xl font-bold text-gray-900 mb-4">10. System Configuration</h3>
                        <div class="space-y-4 text-gray-700">
                            <p>
                                        EatzHub offers a wide range of configuration options to adapt the platform to specific needs.
                            </p>
                            
                                    <h4 class="font-semibold text-lg mt-4">Main configurations:</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-2">
                                <div class="border rounded-lg p-4 bg-gray-50">
                                            <h5 class="font-semibold mb-2">General Settings</h5>
                                    <ul class="list-disc list-inside ml-2 space-y-1 text-sm">
                                                <li>Site name</li>
                                                <li>Description</li>
                                                <li>Logo and images</li>
                                                <li>Currency and format</li>
                                                <li>Time zone</li>
                                    </ul>
                                </div>
                                
                                <div class="border rounded-lg p-4 bg-gray-50">
                                            <h5 class="font-semibold mb-2">Email Settings</h5>
                                    <ul class="list-disc list-inside ml-2 space-y-1 text-sm">
                                                <li>SMTP server</li>
                                                <li>Sender email</li>
                                                <li>Email templates</li>
                                                <li>Signatures</li>
                                    </ul>
                                </div>
                                
                                <div class="border rounded-lg p-4 bg-gray-50">
                                            <h5 class="font-semibold mb-2">Notification Settings</h5>
                                    <ul class="list-disc list-inside ml-2 space-y-1 text-sm">
                                        <li>Pusher App ID/Key/Secret</li>
                                                <li>Notification sounds</li>
                                                <li>Notification types</li>
                                    </ul>
                                </div>
                                
                                <div class="border rounded-lg p-4 bg-gray-50">
                                            <h5 class="font-semibold mb-2">Security Settings</h5>
                                    <ul class="list-disc list-inside ml-2 space-y-1 text-sm">
                                                <li>Login attempts</li>
                                                <li>Lockout time</li>
                                                <li>Password expiration</li>
                                                <li>Two-factor authentication</li>
                                    </ul>
                                </div>
                            </div>
                            
                            <p class="mt-4">
                                        All settings are stored in the database and can be modified from the admin panel without the need
                                        to edit code files.
                                    </p>

                                    <!-- Added example section -->
                                    <div class="mt-6 border-t pt-4">
                                        <h4 class="text-lg font-semibold text-gray-900 mb-3">System Configuration Examples:</h4>
                                        
                                        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200 mb-4">
                                            <h5 class="font-medium text-gray-900 mb-2">Configuring General Settings:</h5>
                                            <ol class="list-decimal list-inside space-y-2">
                                                <li>Navigate to <strong>Settings > General</strong> in the admin sidebar</li>
                                                <li>Update the site information:
                                                    <ul class="list-disc list-inside ml-6 mt-1 space-y-1 text-sm">
                                                        <li>Site Name: Your brand name (e.g., "EatzHub")</li>
                                                        <li>Site Description: A brief description for SEO purposes</li>
                                                        <li>Upload your logo (recommended size: 200x60px)</li>
                                                        <li>Upload favicon (recommended size: 32x32px)</li>
                                                    </ul>
                                                </li>
                                                <li>Configure regional settings:
                                                    <ul class="list-disc list-inside ml-6 mt-1 space-y-1 text-sm">
                                                        <li>Default Currency: Select from dropdown (e.g., USD, EUR)</li>
                                                        <li>Currency Symbol Position: Before or after amount</li>
                                                        <li>Decimal Separator: Period (.) or comma (,)</li>
                                                        <li>Time Zone: Select your local time zone</li>
                                                    </ul>
                                                </li>
                                                <li>Set default language from the dropdown menu</li>
                                                <li>Click <strong>Save Changes</strong></li>
                                            </ol>
                                            <div class="mt-2 text-sm text-gray-600">
                                                <strong>Note:</strong> The site name appears in browser tabs, email notifications, and throughout the platform.
                                            </div>
                                        </div>
                                        
                                        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200 mb-4">
                                            <h5 class="font-medium text-gray-900 mb-2">Setting Up Email Configuration:</h5>
                                            <ol class="list-decimal list-inside space-y-2">
                                                <li>Go to <strong>Settings > Email</strong></li>
                                                <li>Configure SMTP settings:
                                                    <ul class="list-disc list-inside ml-6 mt-1 space-y-1 text-sm">
                                                        <li>SMTP Host: Your mail server (e.g., smtp.gmail.com)</li>
                                                        <li>SMTP Port: Usually 587 for TLS or 465 for SSL</li>
                                                        <li>SMTP Username: Your email address</li>
                                                        <li>SMTP Password: Your email password or app password</li>
                                                        <li>Encryption: Select TLS or SSL</li>
                                                    </ul>
                                                </li>
                                                <li>Set sender information:
                                                    <ul class="list-disc list-inside ml-6 mt-1 space-y-1 text-sm">
                                                        <li>From Name: "EatzHub Support" or your business name</li>
                                                        <li>From Email: noreply@yourdomain.com</li>
                                                    </ul>
                                                </li>
                                                <li>Click <strong>Test Email Configuration</strong> to verify settings</li>
                                                <li>Click <strong>Save Changes</strong> once verified</li>
                                            </ol>
                                            <div class="mt-2 text-sm text-gray-600">
                                                <strong>Example setup for Gmail:</strong> Host: smtp.gmail.com, Port: 587, Encryption: TLS, Username: your.email@gmail.com, Password: your-app-password
                                            </div>
                                        </div>
                                        
                                        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                                            <h5 class="font-medium text-gray-900 mb-2">Configuring Real-time Notifications (Pusher):</h5>
                                            <ol class="list-decimal list-inside space-y-2">
                                                <li>Create an account at <a href="https://pusher.com" class="text-blue-600 hover:underline" target="_blank">Pusher.com</a></li>
                                                <li>Create a new Channels app in the Pusher dashboard</li>
                                                <li>In EatzHub, navigate to <strong>Settings > Notifications</strong></li>
                                                <li>Enter your Pusher credentials:
                                                    <ul class="list-disc list-inside ml-6 mt-1 space-y-1 text-sm">
                                                        <li>App ID: From Pusher dashboard</li>
                                                        <li>App Key: From Pusher dashboard</li>
                                                        <li>App Secret: From Pusher dashboard</li>
                                                        <li>Cluster: Select your region (e.g., us2, eu, ap1)</li>
                                                    </ul>
                                                </li>
                                                <li>Configure notification preferences:
                                                    <ul class="list-disc list-inside ml-6 mt-1 space-y-1 text-sm">
                                                        <li>Enable sound notifications: Yes/No</li>
                                                        <li>Default notification sound: Select from dropdown</li>
                                                        <li>Desktop notifications: Enable/Disable</li>
                                                    </ul>
                                                </li>
                                                <li>Click <strong>Test Notifications</strong> to verify setup</li>
                                                <li>Click <strong>Save Changes</strong></li>
                                            </ol>
                                            <div class="mt-2 text-sm text-gray-600">
                                                <strong>Real-world application:</strong> Properly configured notifications ensure restaurant owners receive instant alerts when new orders come in, reducing response time by an average of 3-5 minutes.
                                            </div>
                                        </div>
                                    </div>
                                </div>
                        </div>
                            
                            <!-- Tab 11: Integrations -->
                            <div x-show="activeTab === 'integraciones'" id="integraciones" class="tab-content" x-cloak>
                                <h3 class="text-xl font-bold text-gray-900 mb-4">11. Integrations</h3>
                        <div class="space-y-4 text-gray-700">
                            <p>
                                        EatzHub integrates with several external services to extend its functionality.
                            </p>
                            
                                    <h4 class="font-semibold text-lg mt-4">Main integrations:</h4>
                            <div class="space-y-4 mt-2">
                                <div class="border rounded-lg p-4 bg-gray-50">
                                            <h5 class="font-semibold mb-2">Shipday (Delivery service)</h5>
                                            <p class="text-sm mb-2">Integration for delivery management.</p>
                                    <ul class="list-disc list-inside ml-2 space-y-1 text-sm">
                                                <li>Automatic order dispatch to Shipday</li>
                                                <li>Real-time driver tracking</li>
                                                <li>Delivery status notifications</li>
                                                <li>Webhooks for automatic updates</li>
                                    </ul>
                                </div>
                                
                                <div class="border rounded-lg p-4 bg-gray-50">
                                            <h5 class="font-semibold mb-2">Stripe (Payment processing)</h5>
                                            <p class="text-sm mb-2">Configure your Stripe Connect settings for payment processing.</p>
                                            <ul class="text-sm text-gray-600 mt-2 space-y-1">
                                                <li>• Stripe Connect for marketplace payments</li>
                                                <li>• Automatic fund distribution</li>
                                                <li>• Webhook integration for real-time updates</li>
                                                <li>• Secure PCI-compliant processing</li>
                                            </ul>
                                </div>
                                
                                <div class="border rounded-lg p-4 bg-gray-50">
                                            <h5 class="font-semibold mb-2">Pusher (Real-time notifications)</h5>
                                            <p class="text-sm mb-2">Real-time notification system.</p>
                                    <ul class="list-disc list-inside ml-2 space-y-1 text-sm">
                                                <li>New order notifications</li>
                                                <li>Status change alerts</li>
                                                <li>Instant messages</li>
                                                <li>Real-time updates</li>
                                    </ul>
                                </div>
                                
                                <div class="border rounded-lg p-4 bg-gray-50">
                                            <h5 class="font-semibold mb-2">Google Maps (Geolocation)</h5>
                                            <p class="text-sm mb-2">Maps and geolocation services.</p>
                                    <ul class="list-disc list-inside ml-2 space-y-1 text-sm">
                                                <li>Location selection</li>
                                                <li>Distance and route calculation</li>
                                                <li>Address geocoding</li>
                                                <li>Interactive map display</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Tab 12: Reports and Analytics -->
                            <div x-show="activeTab === 'reportes'" id="reportes" class="tab-content" x-cloak>
                                <h3 class="text-xl font-bold text-gray-900 mb-4">12. Reports and Analytics</h3>
                                <div class="space-y-4 text-gray-700">
                                    <p>
                                        The system offers detailed reports and analytics to help with decision making.
                                    </p>
                                    
                                    <h4 class="font-semibold text-lg mt-4">Report types:</h4>
                                    <ul class="list-disc list-inside ml-4 space-y-2">
                                        <li><strong>Sales:</strong> Total revenue, by period, by restaurant, etc.</li>
                                        <li><strong>Orders:</strong> Number of orders, average value, cancellation rate, etc.</li>
                                        <li><strong>Restaurants:</strong> Performance, ratings, preparation time, etc.</li>
                                        <li><strong>Customers:</strong> Acquisition, retention, average value, frequency, etc.</li>
                                        <li><strong>Commissions:</strong> Commission revenue, distribution by restaurant, etc.</li>
                                        <li><strong>Products:</strong> Best sellers, least sold, profit margin, etc.</li>
                                    </ul>
                                    
                                    <h4 class="font-semibold text-lg mt-4">Features:</h4>
                                    <ul class="list-disc list-inside ml-4 space-y-2">
                                        <li>Filters by period, restaurant, category, etc.</li>
                                        <li>Data visualization in charts and tables</li>
                                        <li>Data export to CSV, Excel, PDF</li>
                                        <li>Scheduled reports by email</li>
                                        <li>Dashboard with key performance indicators (KPIs)</li>
                                    </ul>
                                    
                                    <div class="bg-purple-50 border-l-4 border-purple-500 p-4 mt-4">
                                        <p class="font-semibold text-purple-700">Tip:</p>
                                        <p class="text-purple-700">Regularly reviewing performance reports can help identify growth opportunities and areas for improvement on the platform.</p>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Tab 13: Technical Requirements and Updates -->
                            <div x-show="activeTab === 'requisitos'" id="requisitos" class="tab-content" x-cloak>
                                <h3 class="text-xl font-bold text-gray-900 mb-4">13. Technical Requirements and Updates</h3>
                        <div class="space-y-4 text-gray-700">
                            <p>
                                        EatzHub is developed with modern technologies and requires the following technical components for proper operation.
                            </p>
                            
                                    <h4 class="font-semibold text-lg mt-4">System requirements:</h4>
                            <ul class="list-disc list-inside ml-4 space-y-2">
                                        <li><strong>PHP:</strong> Version 8.2 or higher</li>
                                        <li><strong>Framework:</strong> Laravel 12.0</li>
                                        <li><strong>Database:</strong> MySQL 8.0+ or MariaDB 10.5+</li>
                                        <li><strong>Web server:</strong> Nginx (recommended) or Apache</li>
                                        <li><strong>Redis:</strong> For queue management and cache (optional but recommended)</li>
                                        <li><strong>External accounts:</strong> Pusher, Shipday, Stripe, Google Maps API</li>
                            </ul>
                                    
                                    <h4 class="font-semibold text-lg mt-4">Update process:</h4>
                                    <ol class="list-decimal list-inside ml-4 space-y-2">
                                        <li>Back up files and database</li>
                                        <li>Download the new version from the official repository</li>
                                        <li>Update dependencies: <code>composer install --no-dev</code></li>
                                        <li>Run migrations: <code>php artisan migrate</code></li>
                                        <li>Clear caches: <code>php artisan optimize:clear</code></li>
                                        <li>Update assets: <code>npm install && npm run build</code></li>
                                        <li>Restart services: <code>php artisan queue:restart</code></li>
                                    </ol>
                                    
                                    <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mt-4">
                                        <p class="font-semibold text-blue-700">Important note:</p>
                                        <p class="text-blue-700">Always review the release notes before updating to be aware of possible changes that may require special attention.</p>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Tab 14: Common Troubleshooting -->
                            <div x-show="activeTab === 'problemas'" id="problemas" class="tab-content" x-cloak>
                                <h3 class="text-xl font-bold text-gray-900 mb-4">14. Common Troubleshooting</h3>
                                <div class="space-y-4 text-gray-700">
                                    <p>
                                        This section provides solutions to the most common problems that may arise during system use.
                                    </p>
                                    
                                    <div class="space-y-4 mt-4">
                                        <div class="border rounded-lg p-4 bg-gray-50">
                                            <h5 class="font-semibold mb-2">Notifications not working</h5>
                                            <p class="text-sm mb-2">If real-time notifications are not working:</p>
                                            <ol class="list-decimal list-inside ml-2 space-y-1 text-sm">
                                                <li>Verify that Pusher credentials are correctly configured</li>
                                                <li>Check that the queue processor is active: <code>php artisan queue:auto-process --daemon</code></li>
                                                <li>Review error logs in <code>storage/logs/laravel.log</code></li>
                                                <li>Clear system cache: <code>php artisan optimize:clear</code></li>
                                            </ol>
                                        </div>
                                        
                                        <div class="border rounded-lg p-4 bg-gray-50">
                                            <h5 class="font-semibold mb-2">Payment issues</h5>
                                            <p class="text-sm mb-2">If payments are not processing correctly:</p>
                                            <ol class="list-decimal list-inside ml-2 space-y-1 text-sm">
                                                <li>Verify Stripe configuration in the admin panel</li>
                                                <li>Check that merchant credentials are active</li>
                                                <li>Review if the card being used is authorized for online payments</li>
                                                <li>Check transaction logs in the Stripe dashboard</li>
                                            </ol>
                                        </div>
                                        
                                        <div class="border rounded-lg p-4 bg-gray-50">
                                            <h5 class="font-semibold mb-2">Deliveries not updating</h5>
                                            <p class="text-sm mb-2">If delivery status is not updating automatically:</p>
                                            <ol class="list-decimal list-inside ml-2 space-y-1 text-sm">
                                                <li>Verify that Shipday integration is correctly configured</li>
                                                <li>Check that the webhook token is configured in both systems</li>
                                                <li>Verify that webhook URLs are accessible from the internet</li>
                                                <li>Check activity logs in the Shipday panel</li>
                                            </ol>
                                        </div>
                                        
                                        <div class="border rounded-lg p-4 bg-gray-50">
                                            <h5 class="font-semibold mb-2">Image upload errors</h5>
                                            <p class="text-sm mb-2">If there are problems uploading product or restaurant images:</p>
                                            <ol class="list-decimal list-inside ml-2 space-y-1 text-sm">
                                                <li>Verify permissions for the <code>storage/app/public</code> directory</li>
                                                <li>Check that the symbolic link is created: <code>php artisan storage:link</code></li>
                                                <li>Review the maximum file size allowed in PHP configuration</li>
                                                <li>Verify that images meet the allowed formats (JPG, PNG, etc.)</li>
                                            </ol>
                                        </div>
                                    </div>
                                    
                                    <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4 mt-4">
                                        <p class="font-semibold text-yellow-700">Technical support:</p>
                                        <p class="text-yellow-700">If you cannot resolve the issue with the above solutions, contact technical support through the ticket system or email at support@eatzhub.com</p>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Tab 13: Filter Management -->
                            <div x-show="activeTab === 'filtros'" id="filtros" class="tab-content" x-cloak>
                                <h3 class="text-xl font-bold text-gray-900 mb-4">13. Filter Management</h3>
                                <div class="space-y-4 text-gray-700">
                                    <p>
                                        EatzHub includes a comprehensive filter management system that allows customers to find restaurants based on various criteria. This system includes Restaurant Types, Cuisine Origins, Cuisine Types, States, and Cities.
                                    </p>
                                    
                                    <h4 class="font-semibold text-lg mt-4">Filter Categories:</h4>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-2">
                                        <div class="border rounded-lg p-4 bg-gray-50">
                                            <h5 class="font-semibold mb-2">🏪 Restaurant Types</h5>
                                            <p class="text-sm mb-2">Categories like Fast Food, Fine Dining, Café, Pizzeria, etc.</p>
                                            <ul class="list-disc list-inside ml-2 space-y-1 text-xs">
                                                <li>Manage restaurant classification</li>
                                                <li>Set display order and descriptions</li>
                                                <li>Track usage statistics</li>
                                            </ul>
                                        </div>
                                        
                                        <div class="border rounded-lg p-4 bg-gray-50">
                                            <h5 class="font-semibold mb-2">🌍 Cuisine Origins</h5>
                                            <p class="text-sm mb-2">Country-based cuisine classifications with flags and codes.</p>
                                            <ul class="list-disc list-inside ml-2 space-y-1 text-xs">
                                                <li>Country codes and flag emojis</li>
                                                <li>Sortable display order</li>
                                                <li>Restaurant count tracking</li>
                                            </ul>
                                        </div>
                                        
                                        <div class="border rounded-lg p-4 bg-gray-50">
                                            <h5 class="font-semibold mb-2">🍕 Cuisine Types</h5>
                                            <p class="text-sm mb-2">Specific food types like Pizza, Burger, Sushi, etc.</p>
                                            <ul class="list-disc list-inside ml-2 space-y-1 text-xs">
                                                <li>Color-coded categories</li>
                                                <li>Custom sorting options</li>
                                                <li>Usage analytics</li>
                                            </ul>
                                        </div>
                                        
                                        <div class="border rounded-lg p-4 bg-gray-50">
                                            <h5 class="font-semibold mb-2">📍 Geographic Filters</h5>
                                            <p class="text-sm mb-2">States and Cities for location-based filtering.</p>
                                            <ul class="list-disc list-inside ml-2 space-y-1 text-xs">
                                                <li>State and city management</li>
                                                <li>Hierarchical organization</li>
                                                <li>Territory assignment for sellers</li>
                                            </ul>
                                        </div>
                                    </div>
                                    
                                    <div class="bg-gray-50 p-4 rounded-lg border border-gray-200 mt-4">
                                        <h5 class="font-medium text-gray-900 mb-2">Managing Restaurant Types:</h5>
                                        <ol class="list-decimal list-inside space-y-2">
                                            <li>Go to <strong>🎯 Filter Management > 🏪 Restaurant Types</strong></li>
                                            <li>Click <strong>Create New Type</strong> to add a new restaurant category</li>
                                            <li>Enter name, description, and sort order</li>
                                            <li>Toggle <strong>Active</strong> status to enable/disable</li>
                                            <li>View restaurant count for each type</li>
                                            <li>Edit or delete existing types as needed</li>
                                        </ol>
                                    </div>
                                    
                                    <div class="bg-gray-50 p-4 rounded-lg border border-gray-200 mt-4">
                                        <h5 class="font-medium text-gray-900 mb-2">Managing Cuisine Origins:</h5>
                                        <ol class="list-decimal list-inside space-y-2">
                                            <li>Navigate to <strong>🎯 Filter Management > 🌍 Cuisine Origins</strong></li>
                                            <li>Click <strong>Add Origin</strong> to create a new cuisine origin</li>
                                            <li>Enter country name, 2-letter country code, and flag emoji</li>
                                            <li>Set sort order for display priority</li>
                                            <li>Add optional description for the cuisine style</li>
                                            <li>View associated restaurants for each origin</li>
                                        </ol>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Tab 14: Menu Templates -->
                            <div x-show="activeTab === 'plantillas'" id="plantillas" class="tab-content" x-cloak>
                                <h3 class="text-xl font-bold text-gray-900 mb-4">14. Menu Templates</h3>
                                <div class="space-y-4 text-gray-700">
                                    <p>
                                        The Menu Templates system allows restaurants to quickly set up their menus using pre-designed templates based on cuisine type and restaurant style. This feature significantly reduces onboarding time for new restaurants.
                                    </p>
                                    
                                    <h4 class="font-semibold text-lg mt-4">Template Features:</h4>
                                    <ul class="list-disc list-inside ml-4 space-y-2">
                                        <li><strong>Cuisine-specific templates:</strong> Italian, Mexican, Asian, American, etc.</li>
                                        <li><strong>Restaurant type templates:</strong> Fast food, fine dining, café, pizzeria</li>
                                        <li><strong>Pre-configured categories:</strong> Appetizers, mains, desserts, beverages</li>
                                        <li><strong>Sample products:</strong> Common items with descriptions and suggested pricing</li>
                                        <li><strong>Customizable structure:</strong> Restaurants can modify templates to fit their needs</li>
                                        <li><strong>Usage tracking:</strong> Monitor which templates are most popular</li>
                                    </ul>
                                    
                                    <div class="bg-gray-50 p-4 rounded-lg border border-gray-200 mt-4">
                                        <h5 class="font-medium text-gray-900 mb-2">Creating a New Menu Template:</h5>
                                        <ol class="list-decimal list-inside space-y-2">
                                            <li>Access the admin panel and go to <strong>Menu Templates</strong></li>
                                            <li>Click <strong>Create New Template</strong></li>
                                            <li>Enter template details:
                                                <ul class="list-disc list-inside ml-6 mt-1 space-y-1 text-sm">
                                                    <li>Template name (e.g., "Italian Restaurant")</li>
                                                    <li>Description and target audience</li>
                                                    <li>Cuisine type and restaurant type</li>
                                                    <li>Estimated setup cost</li>
                                                    <li>Preview image</li>
                                                </ul>
                                            </li>
                                            <li>Add template categories and sample products</li>
                                            <li>Set template as featured if it should appear prominently</li>
                                            <li>Save and test the template with a demo restaurant</li>
                                        </ol>
                                    </div>
                                    
                                    <div class="bg-gray-50 p-4 rounded-lg border border-gray-200 mt-4">
                                        <h5 class="font-medium text-gray-900 mb-2">Restaurant Onboarding with Templates:</h5>
                                        <ol class="list-decimal list-inside space-y-2">
                                            <li>During restaurant registration, owners can browse available templates</li>
                                            <li>Templates are filtered by cuisine type and restaurant style</li>
                                            <li>Restaurant owners can preview template structure and sample items</li>
                                            <li>Upon selection, the template automatically creates:
                                                <ul class="list-disc list-inside ml-6 mt-1 space-y-1 text-sm">
                                                    <li>Menu categories</li>
                                                    <li>Sample products with descriptions</li>
                                                    <li>Suggested pricing structure</li>
                                                    <li>Basic menu organization</li>
                                                </ul>
                                            </li>
                                            <li>Restaurant owners can then customize and add their specific items</li>
                                        </ol>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Tab 15: Email Templates -->
                            <div x-show="activeTab === 'emails'" id="emails" class="tab-content" x-cloak>
                                <h3 class="text-xl font-bold text-gray-900 mb-4">15. Email Templates</h3>
                                <div class="space-y-4 text-gray-700">
                                    <p>
                                        EatzHub includes a comprehensive email template system for automated communications with users, restaurants, and administrators. Templates support both HTML and plain text formats with dynamic content placeholders.
                                    </p>
                                    
                                    <h4 class="font-semibold text-lg mt-4">Available Email Templates:</h4>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-2">
                                        <div class="border rounded-lg p-4 bg-gray-50">
                                            <h5 class="font-semibold mb-2">📧 Order-Related Emails</h5>
                                            <ul class="list-disc list-inside ml-2 space-y-1 text-xs">
                                                <li>Order confirmation</li>
                                                <li>Order status updates</li>
                                                <li>Order delivery confirmation</li>
                                                <li>Order cancellation notice</li>
                                                <li>Refund notifications</li>
                                            </ul>
                                        </div>
                                        
                                        <div class="border rounded-lg p-4 bg-gray-50">
                                            <h5 class="font-semibold mb-2">👥 User Management Emails</h5>
                                            <ul class="list-disc list-inside ml-2 space-y-1 text-xs">
                                                <li>Welcome emails for new users</li>
                                                <li>Email verification</li>
                                                <li>Password reset instructions</li>
                                                <li>Account suspension notices</li>
                                                <li>Account reactivation confirmations</li>
                                            </ul>
                                        </div>
                                        
                                        <div class="border rounded-lg p-4 bg-gray-50">
                                            <h5 class="font-semibold mb-2">🏪 Restaurant Communications</h5>
                                            <ul class="list-disc list-inside ml-2 space-y-1 text-xs">
                                                <li>Restaurant application received</li>
                                                <li>Restaurant approval notifications</li>
                                                <li>Restaurant rejection with reasons</li>
                                                <li>New order notifications</li>
                                                <li>Performance reports</li>
                                            </ul>
                                        </div>
                                        
                                        <div class="border rounded-lg p-4 bg-gray-50">
                                            <h5 class="font-semibold mb-2">💰 Payment & Commission Emails</h5>
                                            <ul class="list-disc list-inside ml-2 space-y-1 text-xs">
                                                <li>Payment confirmation</li>
                                                <li>Commission statements</li>
                                                <li>Payout notifications</li>
                                                <li>Payment failure alerts</li>
                                                <li>Monthly financial summaries</li>
                                            </ul>
                                        </div>
                                    </div>
                                    
                                    <h4 class="font-semibold text-lg mt-4">Template Placeholders:</h4>
                                    <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                                        <p class="font-medium mb-2">Common placeholders available in templates:</p>
                                        <div class="grid grid-cols-2 md:grid-cols-3 gap-2 text-sm">
                                            <code class="bg-gray-100 px-2 py-1 rounded">{customer_name}</code>
                                            <code class="bg-gray-100 px-2 py-1 rounded">{order_number}</code>
                                            <code class="bg-gray-100 px-2 py-1 rounded">{restaurant_name}</code>
                                            <code class="bg-gray-100 px-2 py-1 rounded">{total_amount}</code>
                                            <code class="bg-gray-100 px-2 py-1 rounded">{delivery_time}</code>
                                            <code class="bg-gray-100 px-2 py-1 rounded">{site_name}</code>
                                            <code class="bg-gray-100 px-2 py-1 rounded">{contact_email}</code>
                                            <code class="bg-gray-100 px-2 py-1 rounded">{dashboard_url}</code>
                                            <code class="bg-gray-100 px-2 py-1 rounded">{login_url}</code>
                                        </div>
                                    </div>
                                    
                                    <div class="bg-gray-50 p-4 rounded-lg border border-gray-200 mt-4">
                                        <h5 class="font-medium text-gray-900 mb-2">Managing Email Templates:</h5>
                                        <ol class="list-decimal list-inside space-y-2">
                                            <li>Go to <strong>System Settings > Email Templates</strong></li>
                                            <li>Select the template you want to edit from the list</li>
                                            <li>Modify the HTML and/or text version of the template</li>
                                            <li>Use placeholders like <code>{customer_name}</code> for dynamic content</li>
                                            <li>Preview the template with sample data</li>
                                            <li>Test the template by sending to a test email address</li>
                                            <li>Save changes and activate the template</li>
                                        </ol>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Tab 16: Notifications System -->
                            <div x-show="activeTab === 'notificaciones'" id="notificaciones" class="tab-content" x-cloak>
                                <h3 class="text-xl font-bold text-gray-900 mb-4">16. Notifications System</h3>
                                <div class="space-y-4 text-gray-700">
                                    <p>
                                        EatzHub features a comprehensive real-time notification system using Laravel Broadcasting and Pusher. The system delivers instant notifications to users, restaurants, and administrators when important events occur.
                                    </p>
                                    
                                    <h4 class="font-semibold text-lg mt-4">Notification Types:</h4>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-2">
                                        <div class="border rounded-lg p-4 bg-gray-50">
                                            <h5 class="font-semibold mb-2">📦 Order Notifications</h5>
                                            <ul class="list-disc list-inside ml-2 space-y-1 text-xs">
                                                <li>New order alerts to restaurants</li>
                                                <li>Order status changes to customers</li>
                                                <li>Order completion confirmations</li>
                                                <li>Order cancellation notices</li>
                                                <li>Delivery status updates</li>
                                            </ul>
                                        </div>
                                        
                                        <div class="border rounded-lg p-4 bg-gray-50">
                                            <h5 class="font-semibold mb-2">🏪 Restaurant Notifications</h5>
                                            <ul class="list-disc list-inside ml-2 space-y-1 text-xs">
                                                <li>Application approval/rejection</li>
                                                <li>Menu update confirmations</li>
                                                <li>Performance alerts</li>
                                                <li>Payment notifications</li>
                                                <li>System maintenance notices</li>
                                            </ul>
                                        </div>
                                        
                                        <div class="border rounded-lg p-4 bg-gray-50">
                                            <h5 class="font-semibold mb-2">👑 Admin Notifications</h5>
                                            <ul class="list-disc list-inside ml-2 space-y-1 text-xs">
                                                <li>New restaurant applications</li>
                                                <li>System alerts and errors</li>
                                                <li>High-value order notifications</li>
                                                <li>Dispute and refund requests</li>
                                                <li>Performance threshold alerts</li>
                                            </ul>
                                        </div>
                                        
                                        <div class="border rounded-lg p-4 bg-gray-50">
                                            <h5 class="font-semibold mb-2">💰 Seller Notifications</h5>
                                            <ul class="list-disc list-inside ml-2 space-y-1 text-xs">
                                                <li>Commission earnings updates</li>
                                                <li>Referral conversion alerts</li>
                                                <li>Territory performance reports</li>
                                                <li>Withdrawal status updates</li>
                                                <li>Invitation link analytics</li>
                                            </ul>
                                        </div>
                                    </div>
                                    
                                    <h4 class="font-semibold text-lg mt-4">Technical Implementation:</h4>
                                    <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                                        <ul class="list-disc list-inside space-y-2">
                                            <li><strong>Laravel Broadcasting:</strong> Server-side event broadcasting</li>
                                            <li><strong>Pusher Integration:</strong> Real-time WebSocket connections</li>
                                            <li><strong>Observer Pattern:</strong> Automatic event triggering on model changes</li>
                                            <li><strong>Channel-based Delivery:</strong> Private channels for secure notifications</li>
                                            <li><strong>Sound Notifications:</strong> Audio alerts for important events</li>
                                            <li><strong>Database Storage:</strong> Persistent notification history</li>
                                        </ul>
                                    </div>
                                    
                                    <div class="bg-gray-50 p-4 rounded-lg border border-gray-200 mt-4">
                                        <h5 class="font-medium text-gray-900 mb-2">Configuring Pusher Integration:</h5>
                                        <ol class="list-decimal list-inside space-y-2">
                                            <li>Create a Pusher account at <a href="https://pusher.com" class="text-blue-600">pusher.com</a></li>
                                            <li>Create a new Pusher app and note the credentials</li>
                                            <li>Go to <strong>System Settings > Notifications</strong></li>
                                            <li>Enter your Pusher App ID, Key, Secret, and Cluster</li>
                                            <li>Test the connection using the built-in test tool</li>
                                            <li>Configure notification channels for different user types</li>
                                            <li>Set up sound files for different notification types</li>
                                        </ol>
                                    </div>
                                    
                                    <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4 mt-4">
                                        <p class="font-semibold text-yellow-700">Performance Tip:</p>
                                        <p class="text-yellow-700">For high-volume systems, consider using Redis for queue management and implement notification batching to optimize performance.</p>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Tab 17: Withdrawals & Banking -->
                            <div x-show="activeTab === 'retiros'" id="retiros" class="tab-content" x-cloak>
                                <h3 class="text-xl font-bold text-gray-900 mb-4">17. Withdrawals & Banking</h3>
                                <div class="space-y-4 text-gray-700">
                                    <p>
                                        The withdrawal and banking system manages commission payouts for sellers and revenue distribution for restaurants. This module handles payment processing, withdrawal requests, and financial reporting.
                                    </p>
                                    
                                    <h4 class="font-semibold text-lg mt-4">Withdrawal Process:</h4>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-2">
                                        <div class="border rounded-lg p-4 bg-gray-50">
                                            <h5 class="font-semibold mb-2">💳 Seller Withdrawals</h5>
                                            <ul class="list-disc list-inside ml-2 space-y-1 text-xs">
                                                <li>Commission earnings withdrawal</li>
                                                <li>Minimum withdrawal thresholds</li>
                                                <li>Multiple payment methods</li>
                                                <li>Automatic tax calculations</li>
                                                <li>Withdrawal history tracking</li>
                                            </ul>
                                        </div>
                                        
                                        <div class="border rounded-lg p-4 bg-gray-50">
                                            <h5 class="font-semibold mb-2">🏪 Restaurant Payouts</h5>
                                            <ul class="list-disc list-inside ml-2 space-y-1 text-xs">
                                                <li>Daily/weekly payout schedules</li>
                                                <li>Revenue after platform fees</li>
                                                <li>Stripe Connect integration</li>
                                                <li>Automatic fund transfers</li>
                                                <li>Detailed payout reports</li>
                                            </ul>
                                        </div>
                                    </div>
                                    
                                    <h4 class="font-semibold text-lg mt-4">Withdrawal Statuses:</h4>
                                    <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                                        <ul class="list-disc list-inside space-y-2">
                                            <li><strong>Pending:</strong> Withdrawal request submitted, awaiting admin review</li>
                                            <li><strong>Processing:</strong> Request approved and being processed</li>
                                            <li><strong>Completed:</strong> Funds successfully transferred</li>
                                            <li><strong>Rejected:</strong> Request denied with reason provided</li>
                                            <li><strong>Cancelled:</strong> Request cancelled by user or system</li>
                                        </ul>
                                    </div>
                                    
                                    <div class="bg-gray-50 p-4 rounded-lg border border-gray-200 mt-4">
                                        <h5 class="font-medium text-gray-900 mb-2">Processing a Withdrawal Request:</h5>
                                        <ol class="list-decimal list-inside space-y-2">
                                            <li>Go to <strong>Admin Panel > Withdrawals</strong></li>
                                            <li>Review pending withdrawal requests</li>
                                            <li>Verify seller eligibility and available balance</li>
                                            <li>Check payment method details and banking information</li>
                                            <li>Process the withdrawal:
                                                <ul class="list-disc list-inside ml-6 mt-1 space-y-1 text-sm">
                                                    <li>Enter transaction ID from bank/payment system</li>
                                                    <li>Add processing notes if needed</li>
                                                    <li>Mark as completed</li>
                                                </ul>
                                            </li>
                                            <li>System automatically sends confirmation email</li>
                                            <li>Update seller's available balance</li>
                                        </ol>
                                    </div>
                                    
                                    <div class="bg-gray-50 p-4 rounded-lg border border-gray-200 mt-4">
                                        <h5 class="font-medium text-gray-900 mb-2">Banking Information Management:</h5>
                                        <ol class="list-decimal list-inside space-y-2">
                                            <li>Sellers can add multiple payment methods</li>
                                            <li>Supported methods: Bank transfer, PayPal, Stripe</li>
                                            <li>Required information varies by method:
                                                <ul class="list-disc list-inside ml-6 mt-1 space-y-1 text-sm">
                                                    <li><strong>Bank Transfer:</strong> Account number, routing number, bank name</li>
                                                    <li><strong>PayPal:</strong> Email address, account verification</li>
                                                    <li><strong>Stripe:</strong> Connected account setup</li>
                                                </ul>
                                            </li>
                                            <li>All banking information is encrypted and secure</li>
                                            <li>Verification process for new payment methods</li>
                                        </ol>
                                    </div>
                                    
                                    <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mt-4">
                                        <p class="font-semibold text-blue-700">Security Note:</p>
                                        <p class="text-blue-700">All financial data is encrypted and stored securely. Regular audits ensure compliance with financial regulations and data protection laws.</p>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Documentation Footer - Shown for all tabs -->
                            <div class="mt-10 pt-6 border-t border-gray-200 text-center text-gray-500 text-sm">
                                <p>EatzHub System Documentation - Last updated: {{ date('m/d/Y') }}</p>
                                <p class="mt-1">For more information or support, contact the development team.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection 