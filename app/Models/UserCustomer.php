<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class UserCustomer extends Authenticatable
{
    use HasFactory, HasApiTokens, Notifiable, HasUuids;

    protected $connection = 'pgsql';
    protected $table = 'user_customers';

    protected $fillable = ['name', 'email', 'nif', 'phone', 'address', 'zip_code',  'city_id', 'cod_country', 'cod_state', 'country_code', 'is_mobile', 'password'];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'name'         => 'string',
        'email'        => 'string',
        'phone'        => 'string',
        'nif'          => 'string',
        'address'      => 'string',
        'zip_code'     => 'string',
        'country_code' => 'string',
        'is_mobile' => 'boolean',
        'email_verified_at' => 'datetime',
    ];


    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class, 'cod_country', 'cod_country');
    }

    public function state(): BelongsTo
    {
        return $this->belongsTo(State::class, 'cod_state', 'codigo_state');
    }
    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class, 'city_id', 'id');
    }
}
