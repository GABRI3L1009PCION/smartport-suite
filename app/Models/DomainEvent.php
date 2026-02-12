<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DomainEvent extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id','tenant_id','organization_id','event_name','schema_version','idempotency_key',
        'aggregate_type','aggregate_id','payload','metadata','occurred_at',
    ];

    protected function casts(): array
    {
        return ['payload' => 'array', 'metadata' => 'array', 'occurred_at' => 'datetime'];
    }
}
