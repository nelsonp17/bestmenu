<?php

namespace App\Models\Mobile;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MethodPayment extends Model
{
    use HasFactory, HasUuids;

    protected $table = "app.method_payments";
    protected $connection = 'pgsql';
    protected $fillable = [
        'id',
        'name',
        'status',
        'restaurant_id',
    ];

    public function restaurant(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Mobile\Restaurant::class);
    }
}
