<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MenuFoodDrinkInclude extends Model
{
    use HasFactory, HasUuids;

    protected $table = "menu_food_drinks_include";
    protected $fillable = ['include', 'menu_food_id'];


    public function menuFood(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(MenuFood::class);
    }


}
