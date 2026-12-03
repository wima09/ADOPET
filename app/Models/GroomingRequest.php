<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class GroomingRequest extends Model
{
    protected $fillable = [
        'user_id',
        'shelter_id',
        'pet_id',
        'service_name',
        'description',
        'amount',
        'booking_date',
        'booking_time',
        'status',
        'shelter_notes',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'booking_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function shelter(): BelongsTo
    {
        return $this->belongsTo(Shelter::class);
    }

    public function pet(): BelongsTo
    {
        return $this->belongsTo(Pet::class);
    }

    public function payments(): MorphMany
    {
        return $this->morphMany(Payment::class, 'payable');
    }
}
