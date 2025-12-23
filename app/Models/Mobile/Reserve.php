<?php

namespace App\Models\Mobile;

use App\Models\UserCustomer;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Reserve extends Model
{
    use HasUuids;

    protected $connection = 'pgsql';
    protected $table = 'app.reserves';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'id',
        'customer_id',
        'customer_name',
        'customer_phone',
        'reservation_datetime',
        'duration_minutes',
        'number_of_guests',
        'status',
        'assigned_group_uuid',
        'staff_notes',
        'zone_notes',
        'branch_id',
        'customer_country_code',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(UserCustomer::class);
    }
    public function order(): HasOne
    {
        return $this->hasOne(Order::class);
    }

    public function group(): HasMany
    {
        return $this->hasMany(ReserveGroup::class, "group_uuid", "assigned_group_uuid");
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Mobile\Branch::class);
    }

    /**
     * The "booted" method of the model.
     *
     * @return void
     */
    protected static function booted()
    {
        static::deleting(function ($reserve) {
            // When a reservation is deleted, also delete all its associated table/stool group entries.
            if ($reserve->assigned_group_uuid) {
                ReserveGroup::where('group_uuid', $reserve->assigned_group_uuid)->delete();
            }
        });
    }

}
