<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        "invoice_id",
        "amount",
        "payment_mode_id",
        "transaction_id",
        "created_by"
    ];

    public function paymentMode()
    {
        return $this->belongsTo( PaymentMode::class);
    }
}
