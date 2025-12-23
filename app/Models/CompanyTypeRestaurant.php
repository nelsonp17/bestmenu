<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CompanyTypeRestaurant extends Model
{
    use HasFactory, HasUuids;

    protected $hidden = ['created_at', 'updated_at'];
    protected $fillable = ['type_restaurant_id'];
    protected $table = 'company_type_restaurants';

    public function typeRestaurant(): BelongsTo
    {
        return $this->belongsTo(TypeRestaurant::class, 'type_restaurant_id', 'id');
    }
        protected $appends = ['name'];

    public function getNameAttribute(): ?string
    {
        if ($this->relationLoaded('typeRestaurant') && $this->typeRestaurant) {
            return $this->typeRestaurant->name;
        }
        if ($this->relationLoaded('typeRestaurant')) {
            return $this->typeRestaurant ? $this->typeRestaurant->name : null;
        }

        return $this->typeRestaurant->name ?? null;
    }

}
