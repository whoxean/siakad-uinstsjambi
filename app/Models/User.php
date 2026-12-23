<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    protected $fillable = [
        'nim',
        'name',
        'email',
        'prodi',
        'fakultas',
        'semester_aktif',
        'foto_profil',
        'role',
        'password',
    ];

    public function krs(): HasMany
    {
        return $this->hasMany(Krs::class);
    }

    public function khs(): HasMany
    {
        return $this->hasMany(Khs::class);
    }
}
