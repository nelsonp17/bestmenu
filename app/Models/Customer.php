<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Customer extends Model
{
    use HasFactory, SoftDeletes, HasUuids;

    // protected $connection = 'pgsql'; // Commented out to use tenant connection
    protected $table = 'customers';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_customer_id',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'id' => 'string',
        'user_customer_id' => 'string',
    ];

    /**
     * Get the central user customer associated with the tenant customer.
     *
     * Note: This defines the relationship, but resolving it requires
     * switching the database connection, which is handled in the GraphQL resolver.
     */
    public function userCustomer(): BelongsTo
    {
        // This points to the UserCustomer model, which exists on the central database.
        return $this->belongsTo(UserCustomer::class, 'user_customer_id');
    }
}
