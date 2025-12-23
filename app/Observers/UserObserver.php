<?php

namespace App\Observers;

use App\Models\TenantUser;
use App\Traits\DefaultAccessModelTrait;

class UserObserver
{
    use DefaultAccessModelTrait;

    public function creating(TenantUser $user)
    {
        $user->branch_id = $this->setBranch($user->branch_id);
    }

    public function updating(TenantUser $user)
    {
        $user->branch_id = $this->setBranch($user->branch_id);
    }
}
