<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['code', 'name', 'description', 'solution', 'sort_order'])]
class Disease extends Model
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
            'sort_order' => 'integer',
        ];
    }

    /**
     * Symptoms linked to this disease rule in Forward Chaining.
     */
    public function symptoms(): BelongsToMany
    {
        return $this->belongsToMany(Symptom::class)
            ->withPivot('sort_order')
            ->withTimestamps()
            ->orderByPivot('sort_order');
    }

    /**
     * Diagnosis histories where this disease was the top result.
     */
    public function diagnosisHistories(): HasMany
    {
        return $this->hasMany(DiagnosisHistory::class, 'top_disease_id');
    }
}
