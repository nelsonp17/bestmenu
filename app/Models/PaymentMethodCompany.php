<?php

namespace App\Models;

use App\Http\Controllers\UtilsController;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentMethodCompany extends Model
{
    use HasUuids;
    public $fillable = ['company_id', 'payment_method_id', 'encrypted_bank_account', 'mandate_url'];
    public $casts = [
        "company_id" => "string",
        "payment_method_id" => "string",
        "encrypted_bank_account" => "string",
        "mandate_url" => "string"
    ];

    public $hidden = ['encrypted_bank_account', 'created_at', 'updated_at'];
    public $appends = ['bank_account'];
    public function getBankAccountAttribute():string
    {
        if (empty($this->attributes['encrypted_bank_account'])){
            return '';
        }
        $account = UtilsController::decrypt($this->attributes['encrypted_bank_account']);
        return "******************" . substr($account, -4);
    }

    public function paymentMethod():BelongsTo
    {
        return $this->belongsTo(PaymentMethod::class, 'payment_method_id');
    }
}
