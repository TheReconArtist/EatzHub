<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Desactivar restricciones de clave foránea
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        // Limpiar tablas antes de llenarlas
        DB::table('role_permissions')->truncate();
        DB::table('permissions')->truncate();
        DB::table('roles')->truncate();
        
        // Crear roles predefinidos
        $roles = [
            [
                'name' => 'Super Admin',
                'slug' => 'super-admin',
                'description' => 'Administrador con acceso completo al sistema'
            ],
            [
                'name' => 'Restaurante',
                'slug' => 'restaurant',
                'description' => 'Acceso limitado a su propio perfil y operaciones'
            ],
            [
                'name' => 'Cliente',
                'slug' => 'customer',
                'description' => 'Usuario cliente del sistema'
            ],
            [
                'name' => 'Vendedor',
                'slug' => 'seller',
                'description' => 'Usuario vendedor del sistema'
            ],
        ];
        
        foreach ($roles as $roleData) {
            Role::create($roleData);
        }
        
        // Definir TODOS los módulos del sistema - COMPLETO
        $modules = [
            // Módulos básicos existentes
            'dashboard' => 'Dashboard',
            'users' => 'Usuarios',
            'restaurants' => 'Restaurantes',
            'menus' => 'Menús',
            'orders' => 'Pedidos',
            'reports' => 'Reportes',
            'settings' => 'Configuración',
            'permissions' => 'Permisos',
            
            // Módulos Admin faltantes
            'categories' => 'Categorías',
            'cities' => 'Ciudades',
            'states' => 'Estados',
            'cuisine-types' => 'Tipos de Cocina',
            'cuisine-origins' => 'Orígenes de Cocina',
            'restaurant-types' => 'Tipos de Restaurante',
            'commissions' => 'Comisiones',
            'special-offers' => 'Ofertas Especiales',
            'email-templates' => 'Plantillas de Email',
            'fee-settings' => 'Configuración de Tarifas',
            'restaurant-fees' => 'Tarifas por Restaurante',
            'menu-templates' => 'Plantillas de Menú',
            'stripe' => 'Integración Stripe',
            'withdrawals' => 'Retiros',
            'sellers' => 'Gestión de Vendedores',
            
            // Módulos Restaurant faltantes
            'products' => 'Productos',
            'customization' => 'Personalización de Productos',
            'branches' => 'Sucursales',
            'banking' => 'Información Bancaria',
            'live-orders' => 'Pedidos en Vivo',
            'refunds' => 'Devoluciones',
            'onboarding' => 'Incorporación',
            'analytics' => 'Analíticas',
            'reviews' => 'Reseñas',
            
            // Módulos Seller faltantes
            'goals' => 'Metas',
            'bonuses' => 'Bonificaciones',
            'forecasts' => 'Pronósticos',
            
            // Módulos Customer faltantes
            'refund-requests' => 'Solicitudes de Reembolso',
            'favorites' => 'Favoritos',
        ];
        
        // Crear permisos para cada módulo
        $allPermissions = [];
        
        foreach ($modules as $moduleSlug => $moduleName) {
            $actions = ['view', 'create', 'edit', 'delete'];
            
            foreach ($actions as $action) {
                $permissionData = [
                    'name' => ucfirst($action) . ' ' . $moduleName,
                    'slug' => $action . '.' . $moduleSlug,
                    'description' => 'Permiso para ' . strtolower($action) . ' en el módulo ' . strtolower($moduleName),
                    'module' => $moduleSlug,
                ];
                
                $permission = Permission::create($permissionData);
                $allPermissions[] = $permission;
            }
        }
        
        // Asignar todos los permisos al rol de Super Admin
        $superAdminRole = Role::where('slug', 'super-admin')->first();
        foreach ($allPermissions as $permission) {
            $superAdminRole->assignPermission($permission);
        }
        
        // Asignar permisos específicos al rol de Restaurante
        $restaurantRole = Role::where('slug', 'restaurant')->first();
        $restaurantPermissions = [
            'view.dashboard',
            'view.menus',
            'create.menus',
            'edit.menus',
            'delete.menus',
            'view.orders',
            'edit.orders',
            'view.products',
            'create.products',
            'edit.products',
            'delete.products',
            'view.customization',
            'create.customization',
            'edit.customization',
            'delete.customization',
            'view.branches',
            'create.branches',
            'edit.branches',
            'delete.branches',
            'view.banking',
            'edit.banking',
            'view.live-orders',
            'edit.live-orders',
            'view.refunds',
            'edit.refunds',
            'view.onboarding',
            'edit.onboarding',
            'view.analytics',
            'view.reviews',
            'edit.reviews',
            'view.reports',
        ];
        
        foreach ($restaurantPermissions as $permissionSlug) {
            $permission = Permission::where('slug', $permissionSlug)->first();
            if ($permission) {
                $restaurantRole->assignPermission($permission);
            }
        }
        
        // Asignar permisos específicos al rol de Cliente
        $customerRole = Role::where('slug', 'customer')->first();
        $customerPermissions = [
            'view.restaurants',
            'view.menus',
            'create.orders',
            'view.orders',
            'view.refund-requests',
            'create.refund-requests',
            'edit.refund-requests',
            'view.favorites',
            'create.favorites',
            'edit.favorites',
            'delete.favorites',
        ];
        
        foreach ($customerPermissions as $permissionSlug) {
            $permission = Permission::where('slug', $permissionSlug)->first();
            if ($permission) {
                $customerRole->assignPermission($permission);
            }
        }
        
        // Asignar permisos específicos al rol de Vendedor
        $sellerRole = Role::where('slug', 'seller')->first();
        $sellerPermissions = [
            'view.dashboard',
            'view.restaurants',
            'view.orders',
            'edit.orders',
            'view.goals',
            'create.goals',
            'edit.goals',
            'delete.goals',
            'view.bonuses',
            'view.forecasts',
            'view.analytics',
            'view.sellers',
        ];
        
        foreach ($sellerPermissions as $permissionSlug) {
            $permission = Permission::where('slug', $permissionSlug)->first();
            if ($permission) {
                $sellerRole->assignPermission($permission);
            }
        }
        
        // Actualizar los usuarios existentes para asignarles roles
        $superAdminRole = Role::where('slug', 'super-admin')->first();
        User::where('role', 'admin')->update(['role_id' => $superAdminRole->id]);
        
        $restaurantRole = Role::where('slug', 'restaurant')->first();
        User::where('role', 'restaurant')->update(['role_id' => $restaurantRole->id]);
        
        $customerRole = Role::where('slug', 'customer')->first();
        User::where('role', 'customer')->update(['role_id' => $customerRole->id]);
        
        $sellerRole = Role::where('slug', 'seller')->first();
        User::where('role', 'seller')->update(['role_id' => $sellerRole->id]);
        
        // Reactivar restricciones de clave foránea
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}
