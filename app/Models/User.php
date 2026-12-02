<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'email', 'password', 'role'])]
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
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function adoptionApplications()
    {
        return $this->hasMany(
            \App\Models\AdoptionApplication::class,
            'adopter_id'
        );
    }

    public function doctorAvailabilities(): HasMany
    {
        return $this->hasMany(DoctorAvailability::class, 'doctor_id');
    }


    public function pets(): HasMany
    {
        return $this->hasMany(Pet::class, 'owner_id');
    }


    // Konsultasi yang diajukan oleh pengguna
    public function consultationRequests(): HasMany
    {
        return $this->hasMany(ConsultationRequest::class, 'user_id');
    }

    // Konsultasi yang ditangani oleh dokter
    public function assignedConsultations(): HasMany
    {
        return $this->hasMany(ConsultationRequest::class, 'doctor_id');
    }

}

