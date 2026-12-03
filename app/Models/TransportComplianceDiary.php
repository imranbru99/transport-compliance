<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransportComplianceDiary extends Model
{
    protected $table = 'b0467_diary';

    protected $fillable = ['entry_title', 'happened_on', 'location_name', 'closed_flag', 'witness_name', 'public_flag'];

    protected $casts = ['happened_on' => 'date', 'closed_flag' => 'boolean', 'public_flag' => 'boolean'];
}
