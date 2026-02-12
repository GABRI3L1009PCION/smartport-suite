<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GateAppointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_id','organization_id','reference','status','truck_plate','driver_name',
        'container_number','appointment_at','check_in_at','check_out_at','documents','metadata',
    ];

    protected function casts(): array
    {
        return [
            'appointment_at' => 'datetime',
            'check_in_at' => 'datetime',
            'check_out_at' => 'datetime',
            'documents' => 'array',
            'metadata' => 'array',
        ];
    }
}
