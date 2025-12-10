<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Clinic extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'clinics';
    protected $primaryKey = 'clinic_id';
    public $incrementing = true;
    protected $keyType = 'int';

    // WAJIB: kolom yang mau diisi via create()/update()
    protected $fillable = [
        'name',
        'address',
        'phone',
        'created_by',
        'updated_by',
    ];
}
