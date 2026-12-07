<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gekya extends Model
{
    use HasFactory;

    protected $table = 'gekya_profiles';

    protected $fillable = [
        'birth_place',
        'birth_date',
        'gender',
        'address',
        'education',
        'hobby',
    ];

    protected $casts = [
        'birth_date' => 'date',
    ];
}
