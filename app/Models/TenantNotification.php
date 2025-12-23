<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class TenantNotification extends Model
{
    use HasUuids;
    protected $connection = 'tenant';
    protected $table = 'notification';
    protected $fillable =[
        'message',
        'sent_date',
        'fiscalInfo'
    ];

    protected $cast = [
        'message' =>'json',
    ];

    public function users(){
        return $this->belongsToMany(TenantUser::class, 'notification_user','notification_id','user_id')
            ->withPivot('id', 'read_date', 'created_at', 'updated_at', 'deleted_at');
    }
}
