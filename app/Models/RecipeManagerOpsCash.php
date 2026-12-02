<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecipeManagerOpsCash extends Model
{
    protected $table = 'b0118_cash';

    protected $fillable = ['money_title', 'net_amount', 'tax_amount', 'method_name', 'money_state', 'late_fee'];

    protected $casts = ['net_amount' => 'decimal:2', 'tax_amount' => 'decimal:2', 'late_fee' => 'decimal:2'];
}
