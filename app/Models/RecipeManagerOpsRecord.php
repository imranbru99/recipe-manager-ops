<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecipeManagerOpsRecord extends Model
{
    protected $table = 'b0118_record';

    protected $fillable = ['recipe_name', 'portion_count', 'food_cost', 'approved_dish', 'pass_note', 'sequence_no'];

    protected $casts = ['food_cost' => 'decimal:2', 'approved_dish' => 'boolean'];
}
