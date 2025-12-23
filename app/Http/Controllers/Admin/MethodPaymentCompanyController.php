<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Abstract\CrudAbstract;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\UtilsController;
use App\Http\Requests\SaveBankAccountRequest;
use App\Http\Requests\SavePaypalRequest;
use App\Http\Requests\SaveStripeRequest;
use App\Models\PaymentMethod;
use App\Models\PaymentMethodCompany;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Termwind\Components\Ul;

class MethodPaymentCompanyController extends CrudAbstract
{
    public function index()
    {
        return $this->exec(function (){
            $methodPayment = SettingController::get('company', 'method_payment');
            if ($methodPayment=='paypal'){
                $elem = SettingController::get('company', 'paypal_email');
            }elseif ($methodPayment=='stripe'){
                $elem = SettingController::get('company', 'stripe_payment_method_id');

            }elseif ($methodPayment=='direct_debit'){
                $elem = SettingController::get('company', 'bank_account');
                $elem = UtilsController::decrypt($elem);
                $substring = substr($elem, -4);

                $elem = str_repeat("*", strlen($elem));
                $elem .= $substring;
            }else{
                return null;
            }
            return [
                'name' => $methodPayment,
                '$el' => $elem,
            ];
        });
    }
    public function saveBankAccount(SaveBankAccountRequest $request)
    {
        return $this->parentStore($request);
    }

    public function savePaypal(SavePaypalRequest $request)
    {
        return $this->parentStore($request);
    }

    public function saveStripe(SaveStripeRequest $request)
    {
        return $this->parentStore($request);
    }


    public function updateLogic(){}

    public function listLogic(){}

    public function deleteLogic(){}

    /**
     * @throws HttpExceptionInterface
     */
    public function storeLogic()
    {
        $this->tryCatch(function (){
            $this->request->validated();
            $encrypted_bank_account = (empty($this->request->bank_account)) ? null : UtilsController::encrypt($this->request->bank_account);
            SettingController::setGroup("company", [
                "method_payment" => $this->request->payment_method,
                "paypal_email" => $this->request->paypal_email ?? null,
                "stripe_payment_method_id" => $this->request->stripe_payment_method_id ?? null,
                "bank_account" => $encrypted_bank_account ?? null,
            ]);

            tenancy()->central(function () use ($encrypted_bank_account) {
                $paymentMethod = PaymentMethod::where("provider", $this->request->payment_method)->first();
                if(!empty($paymentMethod)){
                    PaymentMethodCompany::updateOrCreate(
                        ['company_id' => $this->request->company_id],
                        ['company_id' => $this->request->company_id,
                            'payment_method_id' => $paymentMethod->id,
                            'encrypted_bank_account' => $encrypted_bank_account,
                            'mandate_url' => null]
                    );
                }

            });
        });
    }
}
