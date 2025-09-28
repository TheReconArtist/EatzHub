<?php

namespace App\Helpers;

use App\Models\Setting;

class SettingHelper
{
    /**
     * Obtener un valor de configuración
     *
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    public static function get(string $key, $default = null)
    {
        return Setting::getValue($key, $default);
    }

    /**
     * Establecer un valor de configuración
     *
     * @param string $key
     * @param mixed $value
     * @return bool
     */
    public static function set(string $key, $value)
    {
        return Setting::setValue($key, $value);
    }

    /**
     * Obtener todas las configuraciones agrupadas
     *
     * @param bool $publicOnly
     * @return array
     */
    public static function all($publicOnly = false)
    {
        return Setting::getAllGrouped($publicOnly);
    }

    /**
     * Obtener todas las configuraciones de un grupo específico
     *
     * @param string $group
     * @param bool $publicOnly
     * @return array
     */
    public static function group(string $group, $publicOnly = false)
    {
        $all = self::all($publicOnly);
        return $all[$group] ?? [];
    }
} 