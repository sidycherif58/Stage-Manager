<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Program extends Model
{
    public const DOMAINS = [
        'dev_web'      => 'Développement web',
        'dev_mobile'   => 'Développement mobile',
        'design'       => 'Design graphique',
        'ui_ux'        => 'UI/UX Design',
        'marketing'    => 'Marketing digital',
        'reseaux'      => 'Informatique et réseaux',
        'ia'           => 'Intelligence artificielle',
        'data'         => 'Data Science',
        'community'    => 'Community Management',
    ];

    public const LEVELS = [
        'debutant'      => 'Débutant',
        'intermediaire' => 'Intermédiaire',
        'avance'        => 'Avancé',
    ];

    public const DURATION_UNITS = ['jours', 'semaines', 'mois'];

    public const STATUSES = [
        'brouillon' => 'Brouillon',
        'actif'     => 'Actif',
        'archive'   => 'Archivé',
    ];

    protected $fillable = [
        'title', 'domain', 'level', 'description', 'objectives',
        'prerequisites', 'tools', 'duration_value', 'duration_unit', 'status',
    ];

    public function modules(): HasMany
    {
        return $this->hasMany(ProgramModule::class)->orderBy('position');
    }

    public function enrollments(): HasMany
    {
    return $this->hasMany(Enrollment::class);
    }
    public function tasks(): HasManyThrough
    {
        return $this->hasManyThrough(Task::class, ProgramModule::class);
    }
}