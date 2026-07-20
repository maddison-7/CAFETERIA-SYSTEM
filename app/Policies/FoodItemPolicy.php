<?php

namespace App\Policies;

use App\Models\FoodItem;
use App\Models\User;

class FoodItemPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('foods.view');
    }

    public function view(User $user, FoodItem $food): bool
    {
        return $user->can('foods.view');
    }

    public function create(User $user): bool
    {
        return $user->can('foods.manage');
    }

    public function update(User $user, FoodItem $food): bool
    {
        return $user->can('foods.manage');
    }

    public function delete(User $user, FoodItem $food): bool
    {
        return $user->can('foods.manage');
    }
}
