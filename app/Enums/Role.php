<?php

namespace App\Enums;

interface Role
{
    const ADMIN          = 1;
//    const CUSTOMER       = 2;
    const WAITER         = 2;
    const CHEF           = 3;
//    const SUPERADMIN     = 4;
    const BRANCH_MANAGER = 4;
    const POS_OPERATOR   = 5;
    const STUFF          = 6;
}
