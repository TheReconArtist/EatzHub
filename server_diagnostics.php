<?php
echo "=== DIAGNÓSTICO DE SERVIDOR REMOTO ===\n\n";

// Verificar información del servidor
echo "1. INFORMACIÓN DEL SERVIDOR:\n";
echo "Sistema: " . php_uname() . "\n";
echo "Servidor web: " . $_SERVER['SERVER_SOFTWARE'] ?? 'No detectado' . "\n";
echo "PHP Version: " . phpversion() . "\n";
echo "Directorio actual: " . getcwd() . "\n\n";

// Verificar permisos del directorio actual
echo "2. PERMISOS DEL DIRECTORIO ACTUAL:\n";
$currentDir = getcwd();
echo "Directorio: $currentDir\n";
echo "Permisos: " . substr(sprintf('%o', fileperms($currentDir)), -4) . "\n";
if (function_exists('posix_getpwuid')) {
    echo "Propietario: " . posix_getpwuid(fileowner($currentDir))['name'] . "\n";
    echo "Grupo: " . posix_getgrgid(filegroup($currentDir))['name'] . "\n";
} else {
    echo "Propietario: " . fileowner($currentDir) . " (UID)\n";
    echo "Grupo: " . filegroup($currentDir) . " (GID)\n";
}

// Verificar usuario actual
echo "\n3. INFORMACIÓN DEL USUARIO ACTUAL:\n";
if (function_exists('posix_getuid')) {
    echo "Usuario: " . posix_getpwuid(posix_getuid())['name'] . "\n";
    echo "UID: " . posix_getuid() . "\n";
    echo "GID: " . posix_getgid() . "\n";
    if (function_exists('posix_getgroups')) {
        echo "Grupos: " . implode(', ', array_map(function($gid) {
            return posix_getgrgid($gid)['name'];
        }, posix_getgroups())) . "\n";
    }
} else {
    echo "Funciones POSIX no disponibles\n";
}

// Verificar variables de entorno importantes
echo "\n4. VARIABLES DE ENTORNO:\n";
$envVars = ['USER', 'HOME', 'PATH', 'DOCUMENT_ROOT', 'HTTP_HOST'];
foreach ($envVars as $var) {
    $value = $_ENV[$var] ?? $_SERVER[$var] ?? 'No definida';
    echo "$var: $value\n";
}

// Probar crear archivo
echo "\n5. PRUEBA DE CREACIÓN DE ARCHIVO:\n";
$testFile = 'server_test_' . time() . '.txt';
$content = "Prueba de escritura en servidor - " . date('Y-m-d H:i:s');

try {
    $result = file_put_contents($testFile, $content);
    if ($result !== false) {
        echo "✅ Archivo creado exitosamente: $testFile\n";
        echo "Bytes escritos: $result\n";
        
        // Verificar permisos del archivo creado
        echo "Permisos del archivo: " . substr(sprintf('%o', fileperms($testFile)), -4) . "\n";
        
        // Probar leer el archivo
        $readContent = file_get_contents($testFile);
        echo "✅ Archivo leído exitosamente\n";
        
        // Probar editar el archivo
        $newContent = $content . "\nLínea editada - " . date('Y-m-d H:i:s');
        $editResult = file_put_contents($testFile, $newContent);
        if ($editResult !== false) {
            echo "✅ Archivo editado exitosamente\n";
            echo "Bytes escritos en edición: $editResult\n";
        } else {
            echo "❌ Error al editar archivo\n";
        }
        
        // Limpiar archivo de prueba
        if (unlink($testFile)) {
            echo "✅ Archivo de prueba eliminado\n";
        } else {
            echo "❌ Error al eliminar archivo de prueba\n";
        }
        
    } else {
        echo "❌ Error al crear archivo\n";
        echo "Error: " . error_get_last()['message'] . "\n";
    }
} catch (Exception $e) {
    echo "❌ Excepción al crear archivo: " . $e->getMessage() . "\n";
}

echo "\n6. VERIFICACIÓN DE CONFIGURACIÓN PHP:\n";
$phpConfigs = [
    'file_uploads',
    'upload_max_filesize',
    'post_max_size',
    'max_execution_time',
    'memory_limit',
    'open_basedir',
    'disable_functions',
    'safe_mode'
];

foreach ($phpConfigs as $config) {
    $value = ini_get($config);
    echo "$config: " . ($value ? $value : 'No configurado') . "\n";
}

echo "\n7. VERIFICACIÓN DE FUNCIONES PHP CRÍTICAS:\n";
$functions = [
    'file_get_contents', 'file_put_contents', 'fopen', 'fwrite', 'fclose', 
    'chmod', 'chown', 'unlink', 'mkdir', 'rmdir', 'copy', 'rename',
    'shell_exec', 'exec', 'system', 'passthru'
];

foreach ($functions as $func) {
    $status = function_exists($func) ? '✅' : '❌';
    echo "$func: $status\n";
}

echo "\n8. VERIFICACIÓN DE DIRECTORIOS CRÍTICOS:\n";
$criticalDirs = [
    '.',
    'storage/',
    'storage/app/',
    'storage/logs/',
    'storage/framework/',
    'bootstrap/cache/',
    'public/',
    'resources/views/',
    'app/',
    'config/',
    'routes/'
];

foreach ($criticalDirs as $dir) {
    if (is_dir($dir)) {
        $perms = substr(sprintf('%o', fileperms($dir)), -4);
        $readable = is_readable($dir) ? '✅' : '❌';
        $writable = is_writable($dir) ? '✅' : '❌';
        
        echo "$dir - Permisos: $perms, Lectura: $readable, Escritura: $writable\n";
    } else {
        echo "$dir - ❌ No existe\n";
    }
}

echo "\n9. VERIFICACIÓN DE ARCHIVOS IMPORTANTES:\n";
$importantFiles = [
    '.env',
    'composer.json',
    'artisan',
    'public/index.php',
    'app/Http/Kernel.php'
];

foreach ($importantFiles as $file) {
    if (file_exists($file)) {
        $perms = substr(sprintf('%o', fileperms($file)), -4);
        $readable = is_readable($file) ? '✅' : '❌';
        $writable = is_writable($file) ? '✅' : '❌';
        
        echo "$file - Permisos: $perms, Lectura: $readable, Escritura: $writable\n";
    } else {
        echo "$file - ❌ No existe\n";
    }
}

echo "\n10. VERIFICACIÓN DE PROCESOS (si está disponible):\n";
if (function_exists('shell_exec')) {
    $processes = shell_exec('ps aux | grep -E "(apache|nginx|php-fpm|cloudpanel)" | head -5 2>/dev/null');
    echo $processes ? $processes : "No se pudieron obtener procesos\n";
} else {
    echo "shell_exec no disponible\n";
}

echo "\n11. VERIFICACIÓN DE CLOUDPANEL:\n";
$cloudpanelPaths = [
    '/usr/local/cloudpanel',
    '/opt/cloudpanel',
    '/var/www/cloudpanel'
];

foreach ($cloudpanelPaths as $path) {
    if (is_dir($path)) {
        echo "CloudPanel encontrado en: $path\n";
        $perms = substr(sprintf('%o', fileperms($path)), -4);
        echo "Permisos: $perms\n";
    }
}

// Verificar si hay archivos de configuración de CloudPanel
$cloudpanelConfigs = [
    '/etc/cloudpanel/config.php',
    '/usr/local/cloudpanel/config/config.php'
];

foreach ($cloudpanelConfigs as $config) {
    if (file_exists($config)) {
        echo "Config CloudPanel: $config (existe)\n";
    }
}

echo "\n=== FIN DEL DIAGNÓSTICO ===\n";
echo "Guarda este resultado y compártelo para obtener ayuda específica.\n"; 