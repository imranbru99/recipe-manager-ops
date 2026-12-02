<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecipeManagerOpsParty extends Model
{
    protected $table = 'b0118_party';

    protected $fillable = ['guest_name', 'favourite_dish', 'cover_count', 'guest_note', 'money_amount', 'external_ref'];

    protected $casts = ['money_amount' => 'decimal:2'];
}
