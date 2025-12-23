<?php

namespace App\Models\Mobile;

use App\Models\TenantUser;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class WaitersTable extends Model
{
    use SoftDeletes;
    use HasFactory, HasUuids;
    protected $table = "waiters_tables";
    protected $fillable = [
        'id', // <-- ¡Esta es la línea clave!
        'restaurant_id', 'branch_id',
        'dining_table_id', 'stool_id',  'employee_id',
    ];

    public function diningTable() :HasMany
    {
        return $this->hasMany(\App\Models\Mobile\DiningTable::class, 'dining_table_id');
    }
    public function stool() :HasMany
    {
        return $this->hasMany(\App\Models\Mobile\Stool::class, 'stool_id');
    }
    public function employee() :HasMany
    {
        return $this->hasMany(TenantUser::class, 'employee_id', 'id');
    }

}
