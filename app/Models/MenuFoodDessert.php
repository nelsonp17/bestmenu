<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MenuFoodDessert extends Model
{
    use HasFactory, SoftDeletes, HasUuids;

    protected $table = "menu_food_desserts";
    protected $fillable = ['menu_food_id', 'name', 'status', 'price', 'food_prep', 'prepared_by'];

    public function menuFood()
    {
        return $this->belongsTo(MenuFood::class, 'menu_food_id', 'id');
    }
}
