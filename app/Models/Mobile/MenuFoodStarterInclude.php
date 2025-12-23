<?php

namespace App\Models\Mobile;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MenuFoodStarterInclude extends Model
{
    use HasFactory, HasUuids;
    protected $connection = 'pgsql';

    protected $table = "app.menu_food_starters_include";
    protected $fillable = ['id','include', 'menu_id'];


    public function menu(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\Mobile\Menu::class);
    }
}
