<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['code', 'name', 'cf_expert', 'sort_order'])]
class Symptom extends Model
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
            'cf_expert' => 'float',
            'sort_order' => 'integer',
        ];
    }

    /**
     * Diseases associated with this symptom in the knowledge base.
     */
    public function diseases(): BelongsToMany
    {
        return $this->belongsToMany(Disease::class)
            ->withPivot('sort_order')
            ->withTimestamps();
    }
}
