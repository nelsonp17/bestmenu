<?php

namespace App\Models\Mobile;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Config extends Model
{
    use SoftDeletes, HasUuids;

    protected $connection = 'pgsql';
    protected $table = 'app.config';

    protected $fillable = [
        'id', // <-- ¡Esta es la línea clave!
        'restaurant_id',
        'branch_id',
        'config',
    ];

    protected $casts = [
        'config' => 'array',
    ];

    public function branch(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Mobile\Branch::class, 'branch_id', 'id');
    }
    public function restaurant(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Mobile\Restaurant::class);
    }
}
