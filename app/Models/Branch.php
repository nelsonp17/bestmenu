<?php

namespace App\Models;

use App\Models\Mobile\Restaurant;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Branch extends Model
{

    use HasFactory, HasUuids;
    protected $table = "branches";
    protected $fillable = ['is_main', 'name', 'email', 'phone', 'latitude', 'longitude', 'zip_code', 'address', 'status', 'city_id', 'cod_country', 'cod_state', 'description', 'option'];
//    protected $casts = [
//        'id'        => 'string',
//        'name'      => 'string',
//        'email'     => 'string',
//        'phone'     => 'string',
//        'latitude'  => 'string',
//        'longitude' => 'string',
//        'zip_code'  => 'string',
//        'address'   => 'string',
//        'status'    => 'integer',
//        'city_id' => 'integer',
//        'cod_country' => 'integer',
//        'cod_state' => 'integer',
//        'description' => 'string',
//        'option' => 'integer'
//    ];

    public function country(): BelongsTo
    {
        $this->setConnection('core');
        return $this->belongsTo(Country::class, 'cod_country', 'cod_country');
    }

    public function state(): BelongsTo
    {
        $this->setConnection('core');
        return $this->belongsTo(State::class, 'cod_state', 'codigo_state');
    }
    public function city(): BelongsTo
    {
        $this->setConnection('core');
        return $this->belongsTo(City::class, 'city_id', 'id');
    }

    public function tenant_users(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(TenantUser::class, 'branch_tenant_user');
    }

    public function letterSections(): HasMany
    {
        return $this->hasMany(LetterSection::class, 'branch_id', 'id');
    }

    public function openingHours(): HasMany
    {
        return $this->hasMany(OpeningHour::class, 'branch_id', 'id');
    }

    public function closingDays(): HasMany
    {
        return $this->hasMany(ClosingDays::class, 'branch_id', 'id');
    }

    public function itemsAttributes(): HasMany
    {
        return $this->hasMany(ItemAttribute::class, 'branch_id', 'id');
    }

    public function zones(): HasMany
    {
        return $this->hasMany(Zone::class, 'branch_id', 'id');
    }

    public function zonesStools(): HasMany
    {
        return $this->hasMany(ZoneStool::class, 'branch_id', 'id');
    }

    public function siteAdmins(): HasMany
    {
        return $this->hasMany(SiteAdmin::class, 'branch_id', 'id');
    }

    public function products(): HasMany
    {
        return $this->hasMany(ProductBranch::class, 'branch_id', 'id');
    }

    public function offers(): HasMany
    {
        return $this->hasMany(Offer::class, 'branch_id', 'id');
    }
    public function reserves(): HasMany
    {
        return $this->hasMany(\App\Models\Mobile\Reserve::class, 'branch_id', 'id');
    }
}
