<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Specialization extends Model
{
    use SoftDeletes;

    protected $table = 'specializations';
    protected $primaryKey = 'specialization_id';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'code',
        'nama_spesialisasi',
        'created_by',
        'updated_by',
    ];

    public function doctors()
    {
        return $this->hasMany(Doctor::class, 'specialization_id', 'specialization_id');
    }
}
