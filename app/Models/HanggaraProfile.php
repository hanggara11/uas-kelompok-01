<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string|null $birth_place
 * @property \Illuminate\Support\Carbon|null $birth_date
 * @property string|null $gender
 * @property string|null $address
 * @property string|null $education
 * @property string|null $hobby
 */
class HanggaraProfile extends Model
{
    protected $table = 'hanggara_profiles';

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
