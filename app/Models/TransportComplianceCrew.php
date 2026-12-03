<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransportComplianceCrew extends Model
{
    protected $table = 'b0467_crew';

    protected $fillable = ['crew_name', 'role_title', 'hourly_rate', 'phone_no', 'active_crew', 'review_on'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'active_crew' => 'boolean', 'review_on' => 'date'];
}
