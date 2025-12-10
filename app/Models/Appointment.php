<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Appointment extends Model
{
    use SoftDeletes;

    protected $primaryKey = 'appointment_id';

    protected $fillable = [
        'appointment_date',
        'appointment_time',
        'queue_number',
        'status',
        'cancelled_at',
        'cancel_reason',
        'diagnosis',
        'patient_id',
        'doctor_id',
        'created_by',
        'updated_by',
        'schedule_id'
    ];

    public function doctor()
    {
        // FK = doctor_id di tabel appointments
        // PK = doctor_id di tabel doctor
        return $this->belongsTo(Doctor::class, 'doctor_id', 'doctor_id');
    }

    public function doctorDetail()
    {
        return $this->doctor->doctor; // alias ke tabel doctor (detail dokter)
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class, 'patient_id');
    }

    public function transaction()
    {
        return $this->hasOne(Transaction::class, 'appointment_id', 'appointment_id');
    }

    public function transactionDetails()
    {
        return $this->hasManyThrough(
            TransactionDetail::class,
            Transaction::class,
            'appointment_id',      // FK di transaction
            'transaction_id',       // FK di transaction_detail
            'appointment_id',       // PK di appointment
            'id'                    // PK di transaction
        );
    }
}
