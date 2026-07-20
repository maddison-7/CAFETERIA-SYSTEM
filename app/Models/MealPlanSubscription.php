<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MealPlanSubscription extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'user_id',
        'meal_plan_id',
        'credits_remaining',
        'status',
        'started_at',
        'renews_at',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'renews_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function mealPlan(): BelongsTo
    {
        return $this->belongsTo(MealPlan::class);
    }

    public function isUsable(): bool
    {
        return $this->status === 'active' && $this->credits_remaining > 0;
    }
}
