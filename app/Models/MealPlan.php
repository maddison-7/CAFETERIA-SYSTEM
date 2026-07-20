<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MealPlan extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'name',
        'price',
        'meal_credits',
        'duration_days',
        'active',
    ];

    protected $casts = [
        'active' => 'boolean',
    ];

    public function subscriptions(): HasMany
    {
        return $this->hasMany(MealPlanSubscription::class);
    }
}
