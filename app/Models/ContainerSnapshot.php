<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContainerSnapshot extends Model
{
    use HasFactory;

    protected $fillable = ['tenant_id','organization_id','container_number','current_location','current_status','last_event_at','attributes'];

    protected function casts(): array
    {
        return ['last_event_at' => 'datetime', 'attributes' => 'array'];
    }
}
