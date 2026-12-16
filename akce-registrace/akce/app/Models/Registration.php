<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    // Tabulka má jen registered_at, ne created_at a updated_at
    public $timestamps = false;

    protected $fillable = ['name', 'email', 'registered_at'];

    protected function casts(): array
    {
        return ['registered_at' => 'datetime'];
    }
}
