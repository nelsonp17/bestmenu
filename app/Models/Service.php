<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Service extends Model
{
    use SoftDeletes, HasUuids;
    protected $connection = 'pgsql';
    protected $table = 'public.services';
    public $fillable = ["name", "description", "price", "billing_cycle", "trial_period", "trial_duration", "is_test_instance", "plan", "term", "data"];
    public $casts = [
        "name" => "string",
        "description" => "string",
        "price" => "float",
        "billing_cycle" => "array",
        "trial_period" => "boolean",
        "trial_duration" => "integer",
        "is_test_instance" => "boolean",
        "plan" => "json",
        "term" => "string",
        "data" => "json"
    ];

    public function subscriptions():hasMany
    {
        return $this->hasMany(ClientSubscription::class, "service_id");
    }
}
