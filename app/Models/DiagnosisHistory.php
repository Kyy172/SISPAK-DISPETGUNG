<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'selected_codes',
    'selected_symptoms',
    'top_disease_id',
    'top_disease_name',
    'top_cf_percentage',
    'calculations',
    'diagnosed_at',
])]
class DiagnosisHistory extends Model
{
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'selected_symptoms' => 'array',
            'calculations' => 'array',
            'top_cf_percentage' => 'float',
            'diagnosed_at' => 'datetime',
        ];
    }

    /**
     * The top diagnosed disease.
     */
    public function topDisease(): BelongsTo
    {
        return $this->belongsTo(Disease::class, 'top_disease_id');
    }
}
