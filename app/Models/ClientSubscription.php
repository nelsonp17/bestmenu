<?php

namespace App\Models;

use App\Enums\SubscriptionStatus;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClientSubscription extends Model
{
//    public $fillable = ["company_id", "service_id", "start_date", "end_date", "status", "plan", "data"];
//    public $casts = [
//        "company_id" => "integer",
//        "service_id" => "integer",
//        "start_date" => "datetime",
//        "end_date" => "datetime",
//        "status" => "string",
//        "plan" => "string",
//        "data" => "json"
//    ];
//
//    public function company():BelongsTo
//    {
//        return $this->belongsTo(Company::class, "company_id");
//    }
//    public function service() :BelongsTo
//    {
//        return $this->belongsTo(Service::class, "service_id");
//    }

    use HasFactory, HasUuids;
    public $table = "public.subscriptions";
    public $connection = "pgsql";

    protected $fillable = [
        'payment_method_id',
        'company_id',
        'service_id',
        'suspended_at',
        'starts_at',
        'ends_at',
        'suspended_by',
        'trial_ends_at',
        'is_trial',
        'is_demo',
        'status',
        'data',
        'plan',
    ];

//    protected $casts = [
//        'id' => 'string',
//        'payment_method_id' => 'string',
//        'company_id' => 'string',
//        'service_id' => 'string',
//        'suspended_by' => 'string',
//        'data' => 'array',
//        'is_demo' => 'boolean',
//        'is_trial' => 'boolean',
//        'suspended_at' => 'datetime',
//        'starts_at' => 'datetime',
//        'ends_at' => 'datetime',
//        'trial_ends_at' => 'datetime',
////        'status' => SubscriptionStatus::class,
//        'status' => 'string',
//    ];

    protected $appends = ['is_active'];

    /**
     * Get the payment method associated with the subscription.
     */
    public function paymentMethod(): BelongsTo
    {
        return $this->belongsTo(PaymentMethod::class);
    }

    /**
     * Get the company associated with the subscription.
     * Nota: Asume que el modelo Company está en App\Models\Company.
     * Si está en otro namespace (ej. App\Models\Core\Company), ajústalo.
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Get the service associated with the subscription.
     */
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    /**
     * Get the user who suspended the subscription.
     * Nota: Asume que 'suspended_by' es una clave foránea a la tabla 'users'.
     */
    public function suspendedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'suspended_by');
    }

    /**
     * Determina si la suscripción está activa según la lógica solicitada.
     *
     * @return bool
     */
    public function getIsActiveAttribute(): bool
    {
        // si el plan es demo devuelve true
        if ($this->is_demo) {
            return true;
        }

        // si es trial compara las fechas starts_at y ends_at
        if ($this->is_trial) {
            // now() devuelve una instancia de Carbon.
            // starts_at y ends_at ya son instancias de Carbon gracias a la propiedad $casts.
            return now()->between($this->starts_at, $this->ends_at);
        }

        // sino compara el valor de status que sea 'active'
        return $this->status === 'active';
    }
}
