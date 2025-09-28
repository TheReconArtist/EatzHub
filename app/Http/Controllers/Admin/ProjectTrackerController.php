<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\File;

class ProjectTrackerController extends Controller
{
    /**
     * Muestra el sistema de seguimiento del proyecto.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // Verificar que el usuario es administrador
        if (auth()->user()->role !== 'admin') {
            return redirect('/');
        }
        
        // Cargar datos del proyecto desde el archivo JSON
        $dataFile = storage_path('app/project_tracker.json');
        
        // Si no existe el archivo, crear datos por defecto
        if (!file_exists($dataFile)) {
            $this->initializeDefaultData($dataFile);
        }
        
        // Cargar datos del proyecto
        $projectData = json_decode(file_get_contents($dataFile), true);
        
        // Verificar si hay mensajes de éxito o actualización
        $messages = [
            'updated' => request()->has('updated'),
            'reset' => request()->has('reset')
        ];
        
        // Retornar la vista con los datos
        return view('admin.project-tracker', compact('projectData', 'messages'));
    }
    
    /**
     * Inicializa datos por defecto para el tracker
     */
    private function initializeDefaultData($dataFile)
    {
        $defaultData = [
            'last_updated' => date('Y-m-d H:i:s'),
            'completion_percentage' => 0,
            'categories' => [
                'niveles_acceso' => [
                    'name' => 'Niveles de Acceso',
                    'completion' => 0,
                    'tasks' => [
                        'super_admin' => [
                            'name' => 'Super Admin (administrador con acceso completo)',
                            'completed' => false,
                            'priority' => 'high',
                            'notes' => ''
                        ],
                        'restaurante_acceso' => [
                            'name' => 'Restaurante (acceso limitado a su propio perfil y operaciones)',
                            'completed' => false,
                            'priority' => 'high',
                            'notes' => ''
                        ],
                        'roles_adicionales' => [
                            'name' => 'Roles adicionales: Cliente y Vendedor',
                            'completed' => false,
                            'priority' => 'medium',
                            'notes' => ''
                        ],
                        'permisos_granulares' => [
                            'name' => 'Refinamiento de permisos granulares para ciertos módulos',
                            'completed' => false,
                            'priority' => 'medium',
                            'notes' => ''
                        ],
                        'permisos_temporales' => [
                            'name' => 'Implementación de permisos temporales o de emergencia',
                            'completed' => false,
                            'priority' => 'low',
                            'notes' => ''
                        ]
                    ]
                ]
                // Agregar más categorías según sea necesario
            ]
        ];
        
        if (!file_exists(dirname($dataFile))) {
            mkdir(dirname($dataFile), 0755, true);
        }
        
        file_put_contents($dataFile, json_encode($defaultData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    /**
     * Guarda los cambios en el seguimiento del proyecto.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // Verificar que el usuario es administrador
        if (auth()->user()->role !== 'admin') {
            return redirect('/');
        }
        
        $action = $request->input('action');
        
        if ($action === 'update_task') {
            $category = $request->input('category');
            $taskId = $request->input('task_id');
            $completed = $request->input('completed', 0);
            $notes = $request->input('notes', '');
            
            // Leer el archivo JSON actual (mismo path que project-tracker.php)
            $jsonFilePath = storage_path('app/project_tracker.json');
            if (!File::exists($jsonFilePath)) {
                return redirect()->back()->with('error', 'Archivo de seguimiento no encontrado');
            }
            
            $data = json_decode(File::get($jsonFilePath), true);
            
            // Actualizar la tarea
            if (isset($data['categories'][$category]['tasks'][$taskId])) {
                $data['categories'][$category]['tasks'][$taskId]['completed'] = (bool)$completed;
                $data['categories'][$category]['tasks'][$taskId]['notes'] = $notes;
                
                // Recalcular porcentajes de la categoría
                $totalTasks = count($data['categories'][$category]['tasks']);
                $completedTasks = 0;
                
                foreach ($data['categories'][$category]['tasks'] as $task) {
                    if ($task['completed']) {
                        $completedTasks++;
                    }
                }
                
                $data['categories'][$category]['completion'] = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 0;
                
                // Calcular porcentaje total del proyecto
                $totalAllTasks = 0;
                $totalAllCompleted = 0;
                
                foreach ($data['categories'] as $cat) {
                    foreach ($cat['tasks'] as $task) {
                        $totalAllTasks++;
                        if ($task['completed']) {
                            $totalAllCompleted++;
                        }
                    }
                }
                
                $data['completion_percentage'] = $totalAllTasks > 0 ? round(($totalAllCompleted / $totalAllTasks) * 100) : 0;
                
                // Actualizar la fecha de la última modificación
                $data['last_updated'] = date('Y-m-d H:i:s');
                
                // Guardar los cambios con formato bonito
                File::put($jsonFilePath, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
                
                // Responder diferente según si es petición AJAX o no
                if ($request->ajax()) {
                    return response()->json([
                        'success' => true,
                        'message' => 'Tarea actualizada correctamente',
                        'completion' => $data['categories'][$category]['completion'],
                        'overall_completion' => $data['completion_percentage']
                    ]);
                }
                
                return redirect()->route('admin.project-tracker')->with('success', 'Tarea actualizada correctamente');
            }
            
            // Responder diferente según si es petición AJAX o no
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tarea no encontrada'
                ], 404);
            }
            
            return redirect()->back()->with('error', 'Tarea no encontrada');
        }
        
        if ($action === 'reset_from_analysis') {
            // Borrar archivo existente para forzar reinicialización
            $jsonFilePath = storage_path('app/project_tracker.json');
            if (File::exists($jsonFilePath)) {
                File::delete($jsonFilePath);
            }
            
            return redirect()->route('admin.project-tracker')->with('success', 'System reinitialized from analysis');
        }
        
        return redirect()->back()->with('error', 'Invalid action');
    }

    /**
     * Sirve el archivo PHP del rastreador de proyecto.
     *
     * @return \Illuminate\Http\Response
     */
    public function servePhp()
    {
        // Verificar que el usuario es administrador
        if (auth()->user()->role !== 'admin') {
            return redirect('/');
        }
        
        $phpFilePath = base_path('project-tracker.php');
        
        if (!File::exists($phpFilePath)) {
            abort(404, 'Archivo del rastreador no encontrado');
        }
        
        // Ejecutar el archivo PHP y capturar su salida
        ob_start();
        include $phpFilePath;
        $content = ob_get_clean();
        
        return response($content)->header('Content-Type', 'text/html');
    }

    /**
     * Muestra la página de instrucciones del sistema de seguimiento.
     *
     * @return \Illuminate\Http\Response
     */
    public function instructions()
    {
        // Verificar que el usuario es administrador
        if (auth()->user()->role !== 'admin') {
            return redirect('/');
        }
        
        // Devolver el archivo HTML de instrucciones
        return response()->file(base_path('project-tracker.html'));
    }
} 