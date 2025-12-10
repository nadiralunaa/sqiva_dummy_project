<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    protected $primaryKey = 'patient_id';

    protected $fillable = [
        'nik',
        'name',
        'email',
        'gender',
        'dob',
        'phone',
        'address',
        'created_by',
        'updated_by',
    ];
}
