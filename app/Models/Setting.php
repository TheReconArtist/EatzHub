<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    use HasFactory;

    /**
     * Los atributos que se pueden asignar masivamente.
     *
     * @var array
     */
    protected $fillable = [
        'key',
        'value',
        'group',
        'type',
        'label',
        'options',
    ];

    /**
     * Obtener un valor de configuración por su clave.
     *
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    public static function getValue($key, $default = null)
    {
        // Intentar obtener el valor desde la caché
        $cacheKey = 'setting_' . $key;
        
        if (Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }
        
        // Si no está en caché, obtenerlo de la base de datos
        $setting = self::where('key', $key)->first();
        
        $value = $setting ? $setting->value : $default;
        
        // Guardar en caché para futuras solicitudes
        Cache::put($cacheKey, $value, now()->addMinutes(60));
        
        return $value;
    }

    /**
     * Establecer un valor de configuración.
     *
     * @param string $key
     * @param mixed $value
     * @param string|null $group
     * @return bool
     */
    public static function setValue($key, $value, $group = null)
    {
        $setting = self::firstOrNew(['key' => $key]);
        $setting->value = $value;
        
        if ($group && !$setting->exists) {
            $setting->group = $group;
        }
        
        $result = $setting->save();
        
        // Actualizar la caché
        if ($result) {
            Cache::put('setting_' . $key, $value, now()->addMinutes(60));
        }
        
        return $result;
    }

    /**
     * Obtener todas las configuraciones agrupadas por grupo.
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public static function getAllGrouped()
    {
        return self::all()->groupBy('group');
    }

    /**
     * Obtener las configuraciones de un grupo específico.
     *
     * @param string $group
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public static function getByGroup($group)
    {
        return self::where('group', $group)->get();
    }

    /**
     * Limpiar la caché de todas las configuraciones.
     *
     * @return void
     */
    public static function clearCache()
    {
        $settings = self::all();
        
        foreach ($settings as $setting) {
            Cache::forget('setting_' . $setting->key);
        }
    }
} 