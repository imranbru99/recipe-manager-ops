<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecipeManagerOpsCrew extends Model
{
    protected $table = 'b0118_crew';

    protected $fillable = ['crew_name', 'phone_no', 'hours_week', 'skill_name', 'review_on', 'crew_note'];

    protected $casts = ['review_on' => 'date'];
}
