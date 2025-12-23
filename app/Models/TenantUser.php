<?php

namespace App\Models;


use App\Enums\Ask;
//use App\Enums\Status;
use App\Http\Controllers\Image\StorageController;
//use App\Models\Scopes\BranchScope;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Laravel\Sanctum\HasApiTokens;
//use Spatie\Permission\Models\Role;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\SoftDeletes;


class TenantUser extends Authenticatable
{
    use HasApiTokens;
    use HasFactory;
    use HasRoles;
    use Notifiable;
    use SoftDeletes;
    use HasUuids;


    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $guard_name = 'sanctum';
    protected $table = "users";
    protected $dates = ['deleted_at'];
    protected $fillable = [
        'name',
        'email',
        'password',
        'username',
        'phone',
        'country_code',
        'status',
        'nif',
        'email_verified_at'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'name'              => 'string',
        'email'             => 'string',
        'password'          => 'string',
        'username'          => 'string',
        'phone'             => 'string',
        'country_code'      => 'string',
        'status'            => 'string',
        'email_verified_at' => 'datetime',
        'nif'               => 'string',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];


    protected $appends = ['myrole', 'role_name', 'type_user', 'branch_id', "branch_name"];

    protected static function boot()
    {
        parent::boot();
        static::updating(function ($user) {
            if ($user->id === 1) {
                $user->status = 'ACTIVE';
            }
        });
    }

    public function getTypeUserAttribute(): string
    {
        return 'tenant_user';
    }

    public function getMyRoleAttribute()
    {
        return $this->roles->pluck('id', 'id')->first();
    }
    public function getRoleNameAttribute(): ?string
    {
        return optional($this->roles->first())->name;
    }
    public function getBranchIdAttribute()
    {
        if($this->branches()->first() != null){
            return $this->branches()->first()->id;
        }
        return null;
    }

    public function getBranchNameAttribute()
    {
        if($this->branches()->first() != null){
            return $this->branches()->first()->name;
        }
        return null;
    }

    public function addresses(): HasMany
    {
        return $this->hasMany(Address::class,'user_id');
    }

    public function getFirstNameAttribute(): string
    {
        $name = explode(' ', $this->name, 2);
        return $name[0];
    }

    public function getLastNameAttribute(): string
    {
        $name = explode(' ', $this->name, 2);
        return !empty($name[1]) ? $name[1] : '';
    }

    public function getImageAttribute(): string
    {
//        if (!empty($this->getFirstMediaUrl('profile'))) {
//            return asset($this->getFirstMediaUrl('profile'));
//        }
        $storage = new StorageController();
        return $storage->getThumbAttribute(TenantUser::class, $this->attributes['id'], 'images/default/profile.png');
    }


    //relaciones
    public function notifications()
    {
        return $this->belongsToMany(TenantNotification::class, 'notification_user','user_id','notification_id')
            ->withPivot('id', 'read_date', 'created_at', 'updated_at', 'deleted_at');
    }

    public function branches(): BelongsToMany
    {
        return $this->belongsToMany(Branch::class, 'branch_tenant_user');
    }
}
