<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pet extends Model
{
    use HasFactory;

    protected $fillable = [
        'pet_category_id',
        'shelter_id',
        'name',
        'breed',
        'gender',
        'age_months',
        'size',
        'description',
        'image',
        'health_status',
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
        return $this->hasMany(
            \App\Models\AdoptionApplication::class,
            'pet_id'
        );
    }

}
