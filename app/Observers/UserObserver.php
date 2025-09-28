<?php

namespace App\Observers;

use App\Models\User;
use App\Events\UserRegistered;
use App\Events\UserVerified;
use App\Events\UserSuspended;
use Illuminate\Support\Facades\Log;

class UserObserver
{
    /**
     * Handle the User "created" event.
     */
    public function created(User $user): void
    {
        Log::info('User created', [
            'user_id' => $user->id,
            'email' => $user->email,
            'role' => $user->role
        ]);
        
        try {
            event(new UserRegistered($user));
            Log::info('UserObserver: Evento UserRegistered disparado');
        } catch (\Exception $e) {
            Log::error('UserObserver: Error al disparar evento UserRegistered', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }
    }

    /**
     * Handle the User "updated" event.
     */
    public function updated(User $user): void
    {
        Log::info('User updated', [
            'user_id' => $user->id,
            'email' => $user->email,
            'changes' => array_keys($user->getDirty())
        ]);
        
        // Detectar si el usuario fue verificado
        if ($user->isDirty('email_verified_at') && $user->email_verified_at !== null) {
            Log::info('UserObserver: Usuario verificado', [
                'user_id' => $user->id,
                'email' => $user->email,
                'verified_at' => $user->email_verified_at
            ]);
            
            try {
                event(new UserVerified($user));
                Log::info('UserObserver: Evento UserVerified disparado');
            } catch (\Exception $e) {
                Log::error('UserObserver: Error al disparar evento UserVerified', [
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
            }
        }
        
        // Detectar si el usuario fue suspendido
        if ($user->isDirty('is_active') && $user->is_active === false) {
            Log::info('UserObserver: Usuario suspendido', [
                'user_id' => $user->id,
                'email' => $user->email
            ]);
            
            try {
                event(new UserSuspended($user));
                Log::info('UserObserver: Evento UserSuspended disparado');
            } catch (\Exception $e) {
                Log::error('UserObserver: Error al disparar evento UserSuspended', [
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
            }
        }
    }

    /**
     * Handle the User "deleted" event.
     */
    public function deleted(User $user): void
    {
        Log::info('User deleted', [
            'user_id' => $user->id,
            'email' => $user->email,
            'role' => $user->role
        ]);
    }

    /**
     * Handle the User "restored" event.
     */
    public function restored(User $user): void
    {
        Log::info('User restored', [
            'user_id' => $user->id,
            'email' => $user->email
        ]);
    }

    /**
     * Handle the User "force deleted" event.
     */
    public function forceDeleted(User $user): void
    {
        Log::info('User force deleted', [
            'user_id' => $user->id,
            'email' => $user->email
        ]);
    }
}
