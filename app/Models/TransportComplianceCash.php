<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransportComplianceCash extends Model
{
    protected $table = 'b0467_cash';

    protected $fillable = ['money_title', 'payer_name', 'issued_on', 'paid_amount', 'money_state', 'receipt_sent'];

    protected $casts = ['issued_on' => 'date', 'paid_amount' => 'decimal:2', 'receipt_sent' => 'boolean'];
}
