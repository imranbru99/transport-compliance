<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransportComplianceParty extends Model
{
    protected $table = 'b0467_party';

    protected $fillable = ['account_name', 'contact_name', 'credit_ok', 'owner_name', 'channel_name', 'external_ref'];

    protected $casts = ['credit_ok' => 'boolean'];
}
