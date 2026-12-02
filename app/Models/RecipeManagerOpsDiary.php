<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecipeManagerOpsDiary extends Model
{
    protected $table = 'b0118_diary';

    protected $fillable = ['entry_title', 'follow_up_on', 'entry_body', 'severity', 'public_flag', 'diary_note'];

    protected $casts = ['follow_up_on' => 'date', 'public_flag' => 'boolean'];
}
