<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;


class ConsultationRequest extends Model
{
    protected $fillable = [
        'user_id',
        'doctor_id',
        'pet_id',
        'external_pet_id',
        'pet_type',
        'pet_name',
        'service_type',
        'consultation_date',
        'consultation_time',
        'reason',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'consultation_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    public function pet(): BelongsTo
    {
        return $this->belongsTo(Pet::class, 'pet_id');
    }

    public function externalPet(): BelongsTo
    {
        return $this->belongsTo(ExternalPet::class, 'external_pet_id');
    }
    public function payments(): MorphMany
    {
        return $this->morphMany(Payment::class, 'payable');
    }
}
