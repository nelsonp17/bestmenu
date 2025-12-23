<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OpeningHour extends Model
{
    use HasFactory, HasUuids;

    protected $table = "opening_hours";
    protected $fillable = [
        'is_active',
        'day_of_week',
        'hours',
        'branch_id',
    ];
    protected $casts = ['hours'];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
