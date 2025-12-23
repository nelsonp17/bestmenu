<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class TemplateEmail extends Model
{
    use HasUuids;
    protected $table = "template_emails";
    protected $fillable = ["id", "slug", "template_id", "name_unique", "category"];
    protected $casts = [
        "template_id" => "string",
        "name_unique" => "string",
        "category" => "string",
        "slug" => "string",
    ];
}
