<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Task extends Model
{
    public const DIFFICULTIES = [
        'facile'    => 'Facile',
        'moyen'     => 'Moyen',
        'difficile' => 'Difficile',
    ];

    protected $fillable = [
        'program_module_id', 'title', 'description', 'instructions',
        'difficulty', 'deadline_offset_days', 'max_score', 'position',
    ];

    public function module(): BelongsTo
    {
        return $this->belongsTo(ProgramModule::class, 'program_module_id');
    }
}