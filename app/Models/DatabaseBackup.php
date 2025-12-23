<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User;

class DatabaseBackup extends Model
{
    use HasUuids;
    const CREATED_AT = "created_at";
    const UPDATED_AT = null;
    protected $table = 'database_backups';
    protected $fillable = ['database_name', 'connection_name', 'disk', 'file_path', 'file_size', 'status', 'message', 'initiated_by_user_id', 'created_at'];
    protected $casts = [
        'id' => 'string',
        'database_name' => 'string',
        'connection_name' => 'string',
        'disk' => 'string',
        'file_path' => 'string',
        'file_size' => 'integer',
        'status' => 'string',
        'message' => 'string',
        'initiated_by_user_id' => 'string',
        'created_at' => 'timestamp'
    ];
    protected $appends = ["diff", "date"];

    public function user():BelongsTo
    {
        return $this->belongsTo(User::class, 'initiated_by_user_id');
    }

    public function getDiffAttribute()
    {
        $date = new Carbon($this->attributes['created_at']);
        return $date->diffForHumans();
    }
    public function getDateAttribute()
    {
        $date = new Carbon($this->attributes['created_at']);
        return $date->format("d/m/Y h:i A");
    }

}
