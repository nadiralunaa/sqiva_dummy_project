<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransactionDetail extends Model
{
    protected $fillable = [
        'transaction_id',
        'item_type',
        'item_id',
        'quantity',
        'price',
        'subtotal'
    ];

    public function transaction()
    {
        return $this->belongsTo(Transaction::class, 'transaction_id');
    }

    // Dynamic relation depending on item_type
    public function item()
    {
        if ($this->item_type === 'procedure') {
            return $this->belongsTo(Procedure::class, 'item_id');
        }

        return $this->belongsTo(Medicine::class, 'item_id');
    }
}
