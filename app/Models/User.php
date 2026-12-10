<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'institution',
        'study_level',
        'status',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    public function isAdmin() : bool 
    {
        return $this->role === 'admin';
    }
    public function enrollments(): HasMany
    {
    return $this->hasMany(Enrollment::class, 'student_id');
    }

public function supervisedEnrollments(): HasMany
    {
    return $this->hasMany(Enrollment::class, 'supervisor_id');
    }
    public function isEncadrant() : bool 
    {
        return $this->role === 'encadrant';
    }
    public function isStagiaire() : bool 
    {
        return $this->role === 'stagiaire';
    }
}
