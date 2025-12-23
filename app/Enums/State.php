<?php
namespace App\Enums;

interface State
{
    const ON_HOLD   = 5;
    const RESERVED  = 10;
    const CANCELLED = 15;
    const BUSY      = 20;
}
