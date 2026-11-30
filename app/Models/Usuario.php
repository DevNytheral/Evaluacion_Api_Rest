<?php

namespace App\Models;

use Database\Factories\UsuarioFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Tymon\JWTAuth\Contracts\JWTSubject;

class Usuario extends Authenticatable implements JWTSubject
{
    /** @use HasFactory<UsuarioFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    protected $table = 'usuarios';

    protected $fillable = [
        'rol_id',
        'name',
        'email',
        'password',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function rol(): BelongsTo
    {
        return $this->belongsTo(Rol::class, 'rol_id');
    }

    public function getRolName(): ?string
    {
        return $this->rol?->nombre;
    }

    public function productos(): HasMany
    {
        return $this->hasMany(Producto::class, 'user_id');
    }

    /**
     * Identificador único que se almacena en el claim 'sub' del JWT.
     */
    public function getJWTIdentifier(): mixed
    {
        return $this->getKey();
    }

    /**
     * Claims personalizados agregados al payload del token JWT.
     */
    public function getJWTCustomClaims(): array
    {
        return [
            'rol' => $this->getRolName(),
            'usuario' => $this->name,
            'correo' => $this->email,
        ];
    }

    /**
     * Verifica si el usuario posee uno o más roles.
     */
    public function hasRole(string|array $roles): bool
    {
        $currentRole = strtolower($this->getRolName() ?? '');
        if (! $currentRole) {
            return false;
        }

        if (is_array($roles)) {
            $normalizedRoles = array_map('strtolower', $roles);
            return in_array($currentRole, $normalizedRoles, true);
        }

        return $currentRole === strtolower($roles);
    }

    /**
     * Verifica si el usuario cuenta con un permiso específico vía RBAC.
     */
    public function hasPermission(string $permission): bool
    {
        $roleName = strtolower($this->getRolName() ?? '');
        if (! $roleName) {
            return false;
        }

        $rolePermissions = config("roles.roles.{$roleName}", []);

        // El comodín '*' otorga todos los permisos (ej. Administrador)
        if (in_array('*', $rolePermissions, true)) {
            return true;
        }

        return in_array($permission, $rolePermissions, true);
    }

    /**
     * Obtiene el listado de permisos asociados al rol del usuario.
     */
    public function getPermissions(): array
    {
        $roleName = strtolower($this->getRolName() ?? '');
        if (! $roleName) {
            return [];
        }

        return config("roles.roles.{$roleName}", []);
    }
}
