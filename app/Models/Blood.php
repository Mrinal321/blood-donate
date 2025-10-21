<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blood extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'blood_group',
        'occupation',
        'phone_number',
        'sex',
        'address',
        'donate_date_availabel',
        'email',
        'picture',
    ];
}
