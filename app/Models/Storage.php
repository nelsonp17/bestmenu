<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Storage extends Model
{
    use HasFactory, HasUuids;
    protected $connection = 'pgsql';
    protected $table = "public.storages";
    protected $fillable = ["file_id", "mime_type", "class_type", "class_id", "file_name", "order", "tenant_id"];
    protected $casts = [
        'file_id' => 'string',
        'mime_type' => 'string',
        'class_type' => 'string',
        'class_id' => 'string',
        'file_name' => 'string',
        'order' => 'string',
        'tenant_id' => 'string',
    ];

}
