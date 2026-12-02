<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecipeManagerOpsSupply extends Model
{
    protected $table = 'b0118_supply';

    protected $fillable = ['supplier_name', 'last_cost', 'min_order', 'contract_until', 'supply_note', 'tax_number'];

    protected $casts = ['last_cost' => 'decimal:2', 'contract_until' => 'date'];
}
