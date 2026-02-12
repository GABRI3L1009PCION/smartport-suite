<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContainerEvent extends Model
{
    use HasFactory;

    protected $fillable = ['tenant_id','organization_id','container_number','event_type','location','status','event_at','source','payload'];

    protected function casts(): array
    {
        return ['event_at' => 'datetime', 'payload' => 'array'];
    }
}
