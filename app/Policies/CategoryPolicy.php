<?php

namespace App\Policies;

use App\Models\Category;
use App\Models\User;

class CategoryPolicy
{
    /**
     * Determine if the user can view any categories.
     */
    public function viewAny(?User $user): bool
    {
        return true; // Todos pueden ver el listado de categorías
    }

    /**
     * Determine if the user can view the category.
     */
    public function view(?User $user, Category $category): bool
    {
        return true; // Todos pueden ver una categoría
    }

    /**
     * Determine if the user can create categories.
     */
    public function create(User $user): bool
    {
        return $user->isAdmin(); // Solo admins pueden crear
    }

    /**
     * Determine if the user can update the category.
     */
    public function update(User $user, Category $category): bool
    {
        return $user->isAdmin(); // Solo admins pueden editar
    }

    /**
     * Determine if the user can delete the category.
     */
    public function delete(User $user, Category $category): bool
    {
        return $user->isAdmin(); // Solo admins pueden eliminar
    }
}