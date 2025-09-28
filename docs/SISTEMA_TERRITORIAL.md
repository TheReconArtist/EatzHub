# Sistema Territorial EatzHub

## Descripción General

El Sistema Territorial de EatzHub permite gestionar dos tipos de sellers:

1. **Sellers Locales**: Reciben comisión fija por afiliación de restaurantes
2. **Sellers Territoriales**: Reciben porcentaje de ventas de restaurantes en su territorio asignado

## Arquitectura del Sistema

### Modelos Principales

#### Seller
- `seller_type`: 'local' | 'territorial'
- `territorial_commission_rate`: Porcentaje de comisión territorial
- `assigned_zones`: JSON con zonas asignadas
- `exclusive_territory`: Boolean para exclusividad

#### SellerTerritory
- Gestión granular de territorios por estado/ciudad
- Verificación de conflictos territoriales
- Soporte para exclusividad

#### Commission
- Sistema unificado de comisiones
- Soporte para ambos tipos de sellers
- Tracking completo de ganancias

### Controladores

#### Admin/SellerTerritorialController
- Dashboard con estadísticas en tiempo real
- Gestión de territorios y asignaciones
- Reportes territoriales
- API para funcionalidad dinámica

### Servicios

#### TerritorialCommissionService
- Cálculo automático de comisiones
- Procesamiento en lote
- Verificación de integridad
- Estadísticas y reportes

## Funcionalidades

### Panel de Administración

#### Dashboard Territorial (`/admin/sellers/territorial`)
- Estadísticas generales del sistema
- Listado de sellers territoriales
- Filtros y búsqueda avanzada
- Acciones rápidas (activar/desactivar)

#### Configuración de Seller (`/admin/sellers/territorial/{id}/edit`)
- Cambio de tipo (local ↔ territorial)
- Configuración de tasa de comisión
- Asignación de territorios por estado/ciudad
- Validación automática de conflictos

#### Asignación de Restaurantes (`/admin/sellers/territorial/{id}/assign-restaurants`)
- Vista de restaurantes asignados
- Selección múltiple de restaurantes disponibles
- Filtrado por territorio
- Remoción de asignaciones

#### Reportes (`/admin/sellers/territorial/reports`)
- Ranking de sellers por ventas
- Gráficos de distribución territorial
- Mapa de cobertura
- Estadísticas por período

### Procesamiento de Comisiones

#### Automático
- Observer que procesa comisiones al completar órdenes
- Cálculo diferenciado por tipo de seller
- Logging completo de transacciones

#### Manual
```bash
# Procesar comisiones pendientes
php artisan commissions:process-territorial

# Verificar integridad del sistema
php artisan commissions:process-territorial --verify

# Mostrar estadísticas
php artisan commissions:process-territorial --stats --days=30
```

## Tipos de Sellers

### Seller Local
- **Función**: Afilia restaurantes por comisión fija
- **Ganancia**: Comisión fija al momento de afiliación
- **Territorio**: Sin restricciones territoriales
- **Comisión por venta**: No aplica

### Seller Territorial
- **Función**: Gestiona territorio específico
- **Ganancia**: Porcentaje de todas las ventas en su territorio
- **Territorio**: Estados/ciudades específicas con exclusividad
- **Comisión por venta**: Configurable (ej: 5-15%)

## Flujo de Comisiones

### Para Sellers Territoriales
1. Cliente realiza pedido en restaurante afiliado
2. Orden se marca como 'completed'
3. Observer detecta cambio de estado
4. TerritorialCommissionService calcula comisión
5. Se crea registro en tabla `commissions`
6. Se actualiza balance del seller

### Cálculo de Comisión
```php
// Ejemplo: Orden de $100, seller territorial con 10%
$orderTotal = 100.00;
$commissionRate = 10; // %
$sellerEarnings = $orderTotal * ($commissionRate / 100); // $10.00
$platformEarnings = $orderTotal - $sellerEarnings; // $90.00
```

## Base de Datos

### Tablas Principales

#### sellers
```sql
- seller_type ENUM('local', 'territorial')
- territorial_commission_rate DECIMAL(5,2)
- assigned_zones JSON
- exclusive_territory BOOLEAN
```

#### seller_territories
```sql
- seller_id BIGINT
- state VARCHAR(100)
- city VARCHAR(100) NULL
- is_exclusive BOOLEAN
- assigned_at TIMESTAMP
```

#### commissions
```sql
- seller_type ENUM('local', 'territorial')
- order_total DECIMAL(10,2)
- calculated_at TIMESTAMP
- notes TEXT
```

#### restaurants
```sql
- affiliated_by_seller_id BIGINT NULL
- affiliated_at TIMESTAMP NULL
```

## API Endpoints

### Admin API
- `GET /admin/sellers/territorial/api/cities-by-state?state={state}`

### Rutas Web
- `GET /admin/sellers/territorial` - Dashboard
- `GET /admin/sellers/territorial/{id}/edit` - Configuración
- `PUT /admin/sellers/territorial/{id}` - Actualizar
- `GET /admin/sellers/territorial/{id}/assign-restaurants` - Asignación
- `POST /admin/sellers/territorial/{id}/assign-restaurants` - Guardar asignación
- `DELETE /admin/sellers/territorial/{id}/remove-restaurant` - Remover asignación
- `GET /admin/sellers/territorial/reports` - Reportes

## Configuración

### Variables de Entorno
```env
# Configuración de comisiones territoriales
TERRITORIAL_DEFAULT_COMMISSION_RATE=10.0
TERRITORIAL_MAX_COMMISSION_RATE=20.0
TERRITORIAL_MIN_COMMISSION_RATE=5.0
```

### Configuración en Admin
- Tasas de comisión por seller
- Territorios exclusivos vs compartidos
- Límites geográficos
- Reglas de conflicto

## Monitoreo

### Logs
- Procesamiento de comisiones
- Detección de conflictos territoriales
- Errores en cálculos
- Asignaciones de restaurantes

### Métricas
- Total de comisiones procesadas
- Sellers más productivos
- Cobertura territorial
- Integridad del sistema

## Comandos Útiles

```bash
# Ver estado del sistema
php artisan commissions:process-territorial --stats

# Procesar comisiones pendientes
php artisan commissions:process-territorial

# Verificar integridad
php artisan commissions:process-territorial --verify

# Migrar sistema
php artisan migrate

# Sembrar datos de prueba
php artisan db:seed --class=TerritorialSystemSeeder

# Limpiar cachés
php artisan cache:clear
php artisan config:clear
```

## Troubleshooting

### Problemas Comunes

#### Comisiones no se procesan
1. Verificar que el Observer esté registrado
2. Revisar logs de errores
3. Ejecutar comando manual de procesamiento

#### Conflictos territoriales
1. Revisar asignaciones duplicadas
2. Verificar exclusividad de territorios
3. Usar herramienta de verificación de integridad

#### Cálculos incorrectos
1. Verificar tasas de comisión configuradas
2. Revisar estado de órdenes
3. Validar relaciones de modelos

### Logs Importantes
```bash
# Ver logs de comisiones
tail -f storage/logs/laravel.log | grep -i commission

# Ver logs de territorio
tail -f storage/logs/laravel.log | grep -i territorial
``` 