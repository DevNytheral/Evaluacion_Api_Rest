<?php

namespace App\Policies;

use App\Models\Producto;
use App\Models\Usuario;

class ProductoPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(Usuario $user): bool
    {
        return $user->hasPermission('productos.view');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(Usuario $user, Producto $producto): bool
    {
        return $user->hasPermission('productos.view');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(Usuario $user): bool
    {
        return $user->hasPermission('productos.create');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(Usuario $user, Producto $producto): bool
    {
        return $user->hasPermission('productos.update');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(Usuario $user, Producto $producto): bool
    {
        return $user->hasPermission('productos.delete');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(Usuario $user, Producto $producto): bool
    {
        return $user->hasPermission('productos.restore');
    }

    /**
     * Determine whether the user can force delete the model.
     */
    public function forceDelete(Usuario $user, Producto $producto): bool
    {
        return $user->hasPermission('productos.force_delete');
    }
}
