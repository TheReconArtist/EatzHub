<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PermissionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $permissions = Permission::orderBy('module')->get();
        $modules = Permission::select('module')->distinct()->pluck('module');
        
        return view('admin.permissions.index', compact('permissions', 'modules'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $modules = Permission::select('module')->distinct()->pluck('module');
        
        return view('admin.permissions.create', compact('modules'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'module' => 'required|string|max:255',
            'newModule' => 'required_if:module,nuevo|nullable|string|max:255',
            'description' => 'nullable|string|max:255',
        ]);
        
        // Si se seleccionó 'nuevo', usar el valor de newModule
        $module = $request->module;
        if ($module === 'nuevo') {
            $module = $request->newModule;
        }
        
        $slug = Str::slug($request->input('name'));
        
        Permission::create([
            'name' => $request->input('name'),
            'slug' => $slug,
            'description' => $request->input('description'),
            'module' => $module,
        ]);
        
        return redirect()->route('admin.permissions.index')
            ->with('success', 'Permission created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Permission $permission)
    {
        $roles = Role::all();
        $assignedRoles = $permission->roles;
        
        return view('admin.permissions.show', compact('permission', 'roles', 'assignedRoles'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Permission $permission)
    {
        $modules = Permission::select('module')->distinct()->pluck('module');
        
        return view('admin.permissions.edit', compact('permission', 'modules'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Permission $permission)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'module' => 'required|string|max:255',
            'newModule' => 'required_if:module,nuevo|nullable|string|max:255',
            'description' => 'nullable|string|max:255',
        ]);
        
        // Si se seleccionó 'nuevo', usar el valor de newModule
        $module = $request->module;
        if ($module === 'nuevo') {
            $module = $request->newModule;
        }
        
        $permission->update([
            'name' => $request->input('name'),
            'module' => $module,
            'description' => $request->input('description'),
        ]);
        
        return redirect()->route('admin.permissions.index')
            ->with('success', 'Permission updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Permission $permission)
    {
        $permission->delete();
        
        return redirect()->route('admin.permissions.index')
            ->with('success', 'Permission deleted successfully.');
    }
    
    /**
     * Muestra la página para asignar permisos a roles
     */
    public function assignRoleForm()
    {
        $roles = Role::all();
        $permissions = Permission::orderBy('module')->get();
        $modules = Permission::select('module')->distinct()->pluck('module');
        
        return view('admin.permissions.assign', compact('roles', 'permissions', 'modules'));
    }
    
    /**
     * Asigna permisos a un rol
     */
    public function assignRole(Request $request)
    {
        $request->validate([
            'role_id' => 'required|exists:roles,id',
            'permissions' => 'required|array',
            'permissions.*' => 'exists:permissions,id',
        ]);
        
        $role = Role::findOrFail($request->role_id);
        $role->permissions()->sync($request->permissions);
        
        return redirect()->back()->with('success', 'Permissions assigned successfully.');
    }
    
    /**
     * Muestra la página para asignar permisos temporales
     */
    public function temporaryPermissionForm()
    {
        $users = User::whereNotIn('role', ['admin'])->get();
        $permissions = Permission::orderBy('module')->get();
        $modules = Permission::select('module')->distinct()->pluck('module');
        
        return view('admin.permissions.temporary', compact('users', 'permissions', 'modules'));
    }
    
    /**
     * Asigna un permiso temporal a un usuario
     */
    public function assignTemporaryPermission(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'permission_id' => 'required|exists:permissions,id',
            'expires_at' => 'required|date|after:now',
            'reason' => 'required|string|max:255',
        ]);
        
        $user = User::findOrFail($request->user_id);
        
        $user->temporaryPermissions()->create([
            'permission_id' => $request->permission_id,
            'expires_at' => $request->expires_at,
            'reason' => $request->reason,
            'granted_by' => auth()->id(),
            'is_active' => true,
        ]);
        
        return redirect()->back()->with('success', 'Temporary permission assigned successfully.');
    }
    
    /**
     * Lista de permisos temporales activos
     */
    public function temporaryPermissions()
    {
        $temporaryPermissions = \App\Models\TemporaryPermission::with(['user', 'permission', 'admin'])
            ->where('is_active', true)
            ->where('expires_at', '>', now())
            ->orderBy('expires_at')
            ->get();
            
        return view('admin.permissions.temporary-list', compact('temporaryPermissions'));
    }
    
    /**
     * Revocar un permiso temporal
     */
    public function revokeTemporaryPermission($id)
    {
        $tempPermission = \App\Models\TemporaryPermission::findOrFail($id);
        $tempPermission->update(['is_active' => false]);
        
        return redirect()->back()->with('success', 'Temporary permission revoked successfully.');
    }
    
    /**
     * API para obtener los permisos de un rol
     */
    public function getRolePermissions($roleId)
    {
        $role = Role::findOrFail($roleId);
        $permissions = $role->permissions->pluck('id');
        
        return response()->json($permissions);
    }
}
