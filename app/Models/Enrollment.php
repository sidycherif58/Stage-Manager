<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Enrollment extends Model
{
    public const STATUSES = [
        'en_cours'  => 'En cours',
        'terminee'  => 'Terminée',
        'abandonnee' => 'Abandonnée',
    ];

    protected $fillable = [
        'student_id', 'program_id', 'supervisor_id',
        'start_date', 'expected_end_date', 'actual_end_date',
        'status', 'notes', 'final_score', 'final_comment',
        'evaluated_by', 'evaluated_at',
    ];

    protected $casts = [
        'start_date'        => 'date',
        'expected_end_date' => 'date',
        'actual_end_date'   => 'date',
        'final_score'       => 'decimal:2',
        'evaluated_at'      => 'datetime',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function supervisor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'supervisor_id');
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }
    public function enrollments(): HasMany
    {
    return $this->hasMany(Enrollment::class);
    }
    public function deadlineFor(Task $task): ?\Carbon\Carbon
    {
    if ($task->deadline_offset_days === null) {
        return null;
    }

    return $this->start_date->copy()->addDays($task->deadline_offset_days);
    }
    public function submissions(): HasMany
    {
    return $this->hasMany(Submission::class);
    }

    public function taskProgresses(): HasMany
    {
        return $this->hasMany(TaskProgress::class);
    }

    public function tasks(): BelongsToMany
    {
        return $this->belongsToMany(Task::class, 'task_assignments')->withTimestamps();
    }

}