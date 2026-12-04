<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pet extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'pet_category_id',
        'shelter_id',
        'owner_id',
        'name',
        'breed',
        'gender',
        'age_months',
        'size',
        'description',
        'image',
        'health_status',
        'adoption_fee',
        'status',
    ];

    public function category()
    {
        return $this->belongsTo(PetCategory::class, 'pet_category_id');
    }

    public function shelter()
    {
        return $this->belongsTo(Shelter::class);
    }


    public function adoptionApplications()
    {
        return $this->hasMany(AdoptionApplication::class);
    }


    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function consultationRequests(): HasMany
    {
        return $this->hasMany(ConsultationRequest::class, 'pet_id');
    }

    public function groomingRequests(): HasMany
    {
        return $this->hasMany(GroomingRequest::class);
    }

    

}
