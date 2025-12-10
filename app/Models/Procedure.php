<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Procedure extends Model
{
    use SoftDeletes;

    protected $primaryKey = 'procedure_id';

    protected $fillable = [
        'nama',
        'fee',
        'description',
        'created_by',
        'updated_by',
    ];

    // RELASI KE CONSULTATION (MANY TO MANY)
    public function consultations()
    {
        return $this->belongsToMany(
            Consultation::class,
            'consultation_procedures',
            'procedure_id',
            'consultation_id'
        );

    }


}
