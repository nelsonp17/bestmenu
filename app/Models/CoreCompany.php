<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class CoreCompany extends Model
{
    use HasFactory;
    use SoftDeletes;
    use HasUuids;
    protected $connection = 'pgsql';
    protected $table = "core.companies";

    protected $fillable = [
        'name',
        'email',
        'phone',
        'nif',
        'zip_code',
        'address',
        'website',
        'cod_country',
        'cod_state',
        'city_id',
    ];

    protected $casts = [
        'id' => 'string',
        'city_id' => 'integer',
        'cod_country' => 'integer',
        'cod_state' => 'integer',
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

    public function subscriptions(): HasMany
    {
        return $this->hasMany(ClientSubscription::class, "company_id", "id");
    }

    public function payment_methods(): HasMany
    {
        return $this->hasMany(PaymentMethodCompany::class, "company_id", "id");
    }
    public function tenant_company(): HasOne
    {
        return $this->hasOne(TenantCompany::class, "company_id", "id");
    }
}
