<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\File;

class ApplyPermissionsToRoutes extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'permissions:apply-routes';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Aplica automáticamente middleware de permisos a las rutas basándose en sus nombres';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🚀 Aplicando permisos a rutas automáticamente...');
        
        // Mapeo de rutas a permisos
        $routePermissionMap = [
            // Admin routes
            'admin.categories' => 'categories',
            'admin.cities' => 'cities',
            'admin.states' => 'states',
            'admin.cuisine-types' => 'cuisine-types',
            'admin.cuisine-origins' => 'cuisine-origins',
            'admin.restaurant-types' => 'restaurant-types',
            'admin.commissions' => 'commissions',
            'admin.special-offers' => 'special-offers',
            'admin.email-templates' => 'email-templates',
            'admin.fee-settings' => 'fee-settings',
            'admin.restaurant-fees' => 'restaurant-fees',
            'admin.menu-templates' => 'menu-templates',
            'admin.stripe' => 'stripe',
            'admin.withdrawals' => 'withdrawals',
            'admin.sellers' => 'sellers',
            'admin.users' => 'users',
            'admin.orders' => 'orders',
            
            // Restaurant routes
            'restaurant.products' => 'products',
            'restaurant.branches' => 'branches',
            'restaurant.live-orders' => 'live-orders',
            'restaurant.refunds' => 'refunds',
            'restaurant.reports' => 'reports',
            'restaurant.analytics' => 'analytics',
            'restaurant.onboarding' => 'onboarding',
            
            // Seller routes
            'seller.goals' => 'goals',
            'seller.bonuses' => 'bonuses',
            'seller.forecasts' => 'forecasts',
            
            // Customer routes
            'customer.refund-requests' => 'refund-requests',
            'customer.favorites' => 'favorites',
        ];
        
        $actionMap = [
            'index' => 'view',
            'show' => 'view',
            'create' => 'create',
            'store' => 'create',
            'edit' => 'edit',
            'update' => 'edit',
            'destroy' => 'delete',
            'delete' => 'delete',
        ];
        
        $this->applyPermissionsToControllers($routePermissionMap, $actionMap);
        
        $this->info('✅ Permisos aplicados exitosamente!');
        $this->info('📝 Recuerda ejecutar: php artisan route:cache');
        
        return 0;
    }
    
    private function applyPermissionsToControllers($routePermissionMap, $actionMap)
    {
        // Aplicar permisos a controladores específicos
        $controllers = [
            'Admin\CategoryController' => 'categories',
            'Admin\CityController' => 'cities',
            'Admin\StateController' => 'states',
            'Admin\CuisineTypeController' => 'cuisine-types',
            'Admin\CuisineOriginController' => 'cuisine-origins',
            'Admin\RestaurantTypeController' => 'restaurant-types',
            'Admin\CommissionController' => 'commissions',
            'Admin\SpecialOfferController' => 'special-offers',
            'Admin\EmailTemplateController' => 'email-templates',
            'Admin\FeeSettingController' => 'fee-settings',
            'Admin\RestaurantFeeController' => 'restaurant-fees',
            'Admin\MenuTemplateController' => 'menu-templates',
            'Admin\StripeController' => 'stripe',
            'Admin\WithdrawalController' => 'withdrawals',
        ];
        
        foreach ($controllers as $controller => $module) {
            $this->applyPermissionToController($controller, $module);
        }
    }
    
    private function applyPermissionToController($controllerName, $module)
    {
        $controllerPath = app_path("Http/Controllers/{$controllerName}.php");
        
        if (!File::exists($controllerPath)) {
            $this->warn("❌ Controlador no encontrado: {$controllerName}");
            return;
        }
        
        $content = File::get($controllerPath);
        
        // Verificar si ya tiene middleware aplicado
        if (strpos($content, 'middleware(') !== false) {
            $this->info("⚠️  {$controllerName} ya tiene middleware aplicado");
            return;
        }
        
        // Aplicar middleware en el constructor
        $middlewareCode = "
    public function __construct()
    {
        \$this->middleware('permission:view.{$module}')->only(['index', 'show']);
        \$this->middleware('permission:create.{$module}')->only(['create', 'store']);
        \$this->middleware('permission:edit.{$module}')->only(['edit', 'update']);
        \$this->middleware('permission:delete.{$module}')->only(['destroy']);
    }
";
        
        // Buscar el lugar para insertar el constructor
        $pattern = '/class\s+\w+\s+extends\s+Controller\s*\{/';
        $replacement = "$0\n{$middlewareCode}";
        
        $newContent = preg_replace($pattern, $replacement, $content);
        
        if ($newContent !== $content) {
            File::put($controllerPath, $newContent);
            $this->info("✅ Permisos aplicados a {$controllerName}");
        } else {
            $this->warn("❌ No se pudo aplicar permisos a {$controllerName}");
        }
    }
}
