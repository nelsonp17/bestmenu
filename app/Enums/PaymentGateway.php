<?php
namespace App\Enums;

interface PaymentGateway
{
    const CASH_ON_DELIVERY = 1; 
    const CARD             = 2;
    const CART_VIRTIAL     = 3;
    const GOOGLE_PAY       = 4;
    const CREDIT           = 5;
}