<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TemplateEmailAction extends Model
{
    use HasUuids;
    protected $table = "template_email_actions";
    protected $fillable = ["class_type", "class_method", "action_type", "template_email_id"];
    protected $casts = [
        "class_type" => "string",
        "class_method" => "string",
        "action_type" => "string",
    ];

    public function templateEmail():BelongsTo
    {
        return $this->belongsTo(TemplateEmail::class, 'template_email_id');
    }
}
