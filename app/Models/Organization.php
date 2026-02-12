<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Organization extends Model
{
    use HasFactory;

    protected $fillable = ['tenant_id', 'name', 'type', 'external_code', 'metadata'];

    protected function casts(): array
    {
        return ['metadata' => 'array'];
    }
}
