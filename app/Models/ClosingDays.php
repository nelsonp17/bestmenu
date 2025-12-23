<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClosingDays extends Model
{
    use HasFactory, HasUuids;

    protected $table    = "closing_days";
    protected $fillable = ['date', 'color', 'branch_id'];
}
