<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransportComplianceSupply extends Model
{
    protected $table = 'b0467_supply';

    protected $fillable = ['supplier_name', 'item_name', 'pack_qty', 'preferred', 'contract_until', 'tax_number'];

    protected $casts = ['preferred' => 'boolean', 'contract_until' => 'date'];
}
