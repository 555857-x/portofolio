<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Education extends Model
{
    protected $fillable = ['institution', 'major', 'start_year', 'end_year'];

    // Contoh: 2025 - Sekarang
    public function getPeriodAttribute(): string
    {
        return $this->start_year . ' - ' . ($this->end_year ?? 'Sekarang');
    }
}
