<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Medicine extends Model
{
    use SoftDeletes;

    protected $primaryKey = 'medicine_id';

    protected $fillable = [
        'name',
        'price',
        'stock',
        'created_by',
        'updated_by',
    ];
}
