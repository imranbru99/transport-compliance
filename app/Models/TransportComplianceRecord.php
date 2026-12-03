<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransportComplianceRecord extends Model
{
    protected $table = 'b0467_record';

    protected $fillable = ['control_name', 'rule_ref', 'next_due', 'departed_at', 'delivered', 'quantity_count'];

    protected $casts = ['next_due' => 'date', 'departed_at' => 'datetime', 'delivered' => 'boolean'];
}
