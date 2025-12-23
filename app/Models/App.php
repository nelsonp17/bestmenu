<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Relations\HasMany;

class App extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = ['name', 'description'];

    protected $casts = [
        'id' => 'string',
    ];

    public function versions(): HasMany
    {
        return $this->hasMany(AppVersion::class);
    }
}
