<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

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
        'expected_deliverables', 'evaluation_criteria',
        'instruction_file_path', 'instruction_file_name',
    ];

    public function module(): BelongsTo
    {
        return $this->belongsTo(ProgramModule::class, 'program_module_id');
    }
    public function enrollments(): BelongsToMany
    {
        return $this->belongsToMany(Enrollment::class, 'task_assignments')->withTimestamps();
    }
    public function submissions(): HasMany
    {
    return $this->hasMany(Submission::class);
    }

    public function progresses(): HasMany
    {
        return $this->hasMany(TaskProgress::class);
    }
}