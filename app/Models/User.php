<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'address',
        'city',
        'state',
        'zip_code',
        'stripe_customer_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'stripe_customer_id',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected $casts = [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];

    /**
     * Obtener el restaurante asociado al usuario
     */
    public function restaurant()
    {
        return $this->hasOne(Restaurant::class);
    }

    /**
     * Obtener el seller asociado al usuario
     */
    public function seller()
    {
        return $this->hasOne(Seller::class);
    }

    /**
     * Obtener los restaurantes favoritos del usuario
     */
    public function favoritedRestaurants()
    {
        return $this->belongsToMany(Restaurant::class, 'favorites', 'user_id', 'restaurant_id')
            ->withTimestamps();
    }

    /**
     * Obtener las órdenes del usuario
     */
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Obtener el carrito activo del usuario
     */
    public function cart()
    {
        return $this->hasOne(Cart::class);
    }

    /**
     * Obtener los pagos del usuario
     */
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Get the role that owns the user.
     */
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * Get the role object for the user.
     */
    public function getRoleObject()
    {
        if ($this->role_id) {
            return Role::find($this->role_id);
        }
        
        // Fallback para sistema legacy
        if ($this->role) {
            return Role::where('slug', $this->role)->first();
        }
        
        return null;
    }

    /**
     * Get the temporary permissions for the user.
     */
    public function temporaryPermissions()
    {
        return $this->hasMany(TemporaryPermission::class);
    }

    /**
     * Check if the user has the given permission through their role.
     */
    public function hasPermission(string $permission): bool
    {
        // Si el usuario es admin (legacy), tiene todos los permisos
        if ($this->role === 'admin') {
            return true;
        }
        
        // Verificar si el usuario tiene un rol asignado
        $roleObject = $this->getRoleObject();
        if ($roleObject) {
            return $roleObject->hasPermission($permission);
        }
        
        return false;
    }

    /**
     * Check if the user has a temporary permission.
     */
    public function hasTemporaryPermission(string $permission): bool
    {
        $permissionModel = Permission::where('slug', $permission)->first();
        
        if (!$permissionModel) {
            return false;
        }
        
        return $this->temporaryPermissions()
            ->where('permission_id', $permissionModel->id)
            ->where('is_active', true)
            ->where('expires_at', '>', now())
            ->exists();
    }

    /**
     * Check if the user has permission (either through role or temporary).
     */
    public function can($abilities, $arguments = []): bool
    {
        // Si se pasa un string, verificamos permisos personalizados
        if (is_string($abilities)) {
            return $this->hasPermission($abilities) || $this->hasTemporaryPermission($abilities);
        }
        
        // De lo contrario, llamamos al método padre
        return parent::can($abilities, $arguments);
    }
}
