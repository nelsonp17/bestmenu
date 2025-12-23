<?php

namespace App\Models;

// use App\Enums\Ask;
// use App\Enums\Status;
use App\Http\Controllers\Image\StorageController;
// use App\Models\Scopes\BranchScope;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\SoftDeletes;


class CentralUser extends Authenticatable
{
    use HasApiTokens;
    use HasFactory;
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

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'id' => 'string',
    ];

    protected $fillable = ['name','username','dni','email','phone','password','country_code', 'email_verified_at'];
    protected $appends = ['type_user', 'email_verified'];

    public function getTypeUserAttribute(): string
    {
        return 'central_user';
    }
    public function getEmailVerifiedAttribute():bool
    {
        return $this->email_verified_at != null;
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
        $storage = new StorageController();
        return $storage->getThumbAttribute(CentralUser::class, $this->attributes['id'], 'images/default/profile.png');

    }


}
