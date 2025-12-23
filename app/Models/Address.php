<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    use HasFactory, HasUuids;

    protected $table = "addresses";
    protected $fillable    = ['label', 'address', 'user_id', 'apartment', 'latitude', 'longitude',
                              'population', 'postal_code', 'province'];
    protected $casts = [
        'id'          => 'string',
        'label'       => 'string',
        'address'     => 'string',
        'user_id'     => 'string',
        'apartment'   => 'string',
        'latitude'    => 'string',
        'longitude'   => 'string',
        'population'  => 'string',
        'postal_code' => 'string',
        'province'    => 'string',
    ];

    public function user()
    {
        return $this->belongsTo(TenantUser::class)->withTrashed();
    }
}
