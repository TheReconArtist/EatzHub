# 🔒 Sistema de Identificación de Instalaciones: MATRIZ vs FILIAL

## 📋 Resumen

EatzHub ahora diferencia entre dos tipos de instalaciones:

- **🏢 MATRIZ**: Instalación central (eatzhub.com) que controla todas las franquicias
- **🏪 FILIAL**: Instalaciones dependientes (miami.eatzhub.com) sin acceso al control de franquicias

## 🎯 Objetivo

**Evitar que las filiales se vuelvan independientes** y mantengan el control centralizado desde la matriz.

## ⚙️ Configuración

### 📄 Archivo: `config/franchise.php`

```php
// Identificación del tipo de instalación
'installation_type' => env('INSTALLATION_TYPE', 'franchise'),
'is_master_installation' => env('IS_MASTER_INSTALLATION', false),
'is_franchise_installation' => env('IS_FRANCHISE_INSTALLATION', true),

// Permisos administrativos
'admin_access' => [
    'can_manage_franchises' => env('CAN_MANAGE_FRANCHISES', false),
    'can_create_franchises' => env('CAN_CREATE_FRANCHISES', false),
    'can_control_licenses' => env('CAN_CONTROL_LICENSES', false),
    'show_franchise_menu' => env('SHOW_FRANCHISE_MENU', false),
],
```

## 🛡️ Middleware de Protección

### Archivo: `app/Http/Middleware/CheckMasterInstallation.php`

```php
public function handle(Request $request, Closure $next): Response
{
    // Verificar si es instalación matriz
    if (!config('franchise.is_master_installation')) {
        abort(403, 'Acceso denegado: Solo disponible en instalación matriz.');
    }
    
    return $next($request);
}
```

### Registro en `app/Http/Kernel.php`

```php
'master.only' => \App\Http\Middleware\CheckMasterInstallation::class,
```

## 🛣️ Rutas Protegidas

### Archivo: `routes/web.php`

```php
// ======== FRANCHISE & LICENSE MANAGEMENT ROUTES ========
// 🔒 SOLO PARA INSTALACIÓN MATRIZ - CONTROL DE FRANQUICIAS

Route::get('/licenses/dashboard', [FranchiseController::class, 'licensesDashboard'])
    ->name('licenses.dashboard')
    ->middleware('master.only');

Route::prefix('franchises')->name('franchises.')
    ->middleware('master.only')
    ->group(function () {
        // Todas las rutas de control de franquicias
    });
```

## 🎨 Sidebar Condicional

### Archivo: `resources/views/layouts/admin.blade.php`

```blade
<!-- Sección de Franchises - SOLO PARA INSTALACIÓN MATRIZ -->
@if(config('franchise.is_master_installation'))
<div x-data="{ open: {{ request()->routeIs('admin.franchises*') ? 'true' : 'false' }} }">
    <button @click="open = !open" class="sidebar-nav-item w-full text-left">
        <i class="fas fa-network-wired w-5 text-center"></i>
        <span>Franchises</span>
    </button>
    <!-- Submenús -->
</div>
@endif
```

## 🔧 Configuraciones de Ejemplo

### 🏢 Instalación MATRIZ

**Archivo**: `env-examples/master-installation.env`

```env
# Tipo de instalación
INSTALLATION_TYPE=master
IS_MASTER_INSTALLATION=true
IS_FRANCHISE_INSTALLATION=false

# Permisos administrativos
CAN_MANAGE_FRANCHISES=true
CAN_CREATE_FRANCHISES=true
CAN_CONTROL_LICENSES=true
SHOW_FRANCHISE_MENU=true

# Configuración
APP_URL=https://eatzhub.com
FRANCHISE_LICENSE_ENABLED=false
```

### 🏪 Instalación FILIAL

**Archivo**: `env-examples/franchise-installation.env`

```env
# Tipo de instalación
INSTALLATION_TYPE=franchise
IS_MASTER_INSTALLATION=false
IS_FRANCHISE_INSTALLATION=true

# Permisos administrativos (DENEGADOS)
CAN_MANAGE_FRANCHISES=false
CAN_CREATE_FRANCHISES=false
CAN_CONTROL_LICENSES=false
SHOW_FRANCHISE_MENU=false

# Configuración de filial
APP_URL=https://miami.eatzhub.com
FRANCHISE_LICENSE_ENABLED=true
FRANCHISE_CENTRAL_URL=https://eatzhub.com
FRANCHISE_LICENSE_KEY=FL_miami_2024_abc123def456
```

## 🚀 Comando de Cambio Rápido

### Cambiar a MATRIZ:
```bash
php artisan installation:switch master
```

### Cambiar a FILIAL:
```bash
php artisan installation:switch franchise
```

## 📊 Comportamiento por Tipo

| Funcionalidad | MATRIZ | FILIAL |
|---------------|--------|---------|
| **Menú de Franquicias** | ✅ Visible | ❌ Oculto |
| **Crear Franquicias** | ✅ Permitido | ❌ 403 Error |
| **Ver /admin/franchises** | ✅ Acceso total | ❌ 403 Error |
| **Control de Licencias** | ✅ Control total | ❌ Sin acceso |
| **Validación con Central** | ❌ No necesaria | ✅ Obligatoria |
| **Gestión de Restaurantes** | ✅ Permitido | ✅ Permitido |
| **Panel de Admin** | ✅ Completo | ✅ Limitado |

## 🔍 Verificación de Estado

### Verificar tipo actual:
```php
// En código PHP
if (config('franchise.is_master_installation')) {
    // Es instalación matriz
} else {
    // Es instalación filial
}
```

### Verificar en Blade:
```blade
@if(config('franchise.is_master_installation'))
    <!-- Solo para matriz -->
@else
    <!-- Solo para filiales -->
@endif
```

## 🚨 Seguridad

### Protecciones Implementadas:

1. **Middleware**: Bloquea acceso a rutas de franquicias
2. **Sidebar**: Oculta menú de franquicias en filiales
3. **Configuración**: Variables de entorno específicas
4. **Rutas**: Protección a nivel de ruta
5. **Controladores**: Verificación adicional en métodos

### Errores Esperados en Filiales:

- `403 Forbidden` al acceder a `/admin/franchises`
- Menú de franquicias no visible en sidebar
- Comandos de franquicia no disponibles

## 📝 Testing

### Probar como MATRIZ:
1. `php artisan installation:switch master`
2. Acceder a `/admin/franchises` ✅
3. Ver menú de franquicias en sidebar ✅

### Probar como FILIAL:
1. `php artisan installation:switch franchise`
2. Acceder a `/admin/franchises` ❌ (403)
3. Menú de franquicias oculto ❌

## 🎉 Resultado Final

- **Filiales NO pueden crear competencia**
- **Control centralizado desde matriz**
- **Seguridad a múltiples niveles**
- **Fácil cambio de configuración**
- **Sistema completamente funcional** 