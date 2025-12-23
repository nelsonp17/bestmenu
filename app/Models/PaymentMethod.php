<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class PaymentMethod extends Model
{
    use HasUuids;

    public $fillable = ['provider', 'provider_customer_id', 'method_type'];
    public $casts = [
        "provider" => "string",
        "provider_customer_id" => "string",
        "method_type" => "string"
    ];
    public $appends = ['name'];

    public function getNameAttribute():string
    {
        switch ($this->attributes['provider']){
            case 'direct_debit':
                return "Domiciliación bancaria";
            case 'paypal':
                return "PayPal";
            case 'stripe':
                return "Stripe";
            default:
                return $this->attributes['provider'];
        }
    }
    public static function getProviderAttribute(string $name):string
    {
        switch ($name){
            case "Domiciliación bancaria":
                return 'direct_debit';
            case "PayPal":
                return 'paypal';
            case 'Stripe':
                return "stripe";
            default:
                return $name;
        }
    }
}
