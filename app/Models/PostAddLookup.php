<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PostAddLookup extends Model
{
    protected $casts = [
        'features' => 'array',
        'colors' => 'array',
    ];
    protected $fillable = [
        'make',
        'model',
        'variant',
        'category',
        'engine_capacity',
        'number_of_doors',
        'transmission',
        'engine_type',
        'assembly',
        'seating_capacity',
        'title',
        'description',
        'price',
        'mileage',
        'model_year',
        'condition',
        'color',
        'features',
        ];
}
