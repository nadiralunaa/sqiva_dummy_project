<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Doctor extends Model
{
    use SoftDeletes;

    protected $table = 'doctors';
    protected $primaryKey = 'doctor_id';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'user_id',
        'code',
        'fee',
        'room_id',
        'specialization_id',
        'created_by',
        'updated_by'
    ];

    // relasi ke user (identitas dokter)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // relasi ke spesialisasi
    public function specialization()
    {
        return $this->belongsTo(Specialization::class, 'specialization_id');
    }

    // relasi ke room
    public function room()
    {
        return $this->belongsTo(Room::class, 'room_id');
    }

    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }
}
