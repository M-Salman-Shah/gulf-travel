<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToServiceProvider;

class Payment extends Model
{
    use HasFactory, BelongsToServiceProvider;

    protected $fillable = [
        "invoice_id",
        "amount",
        "payment_mode_id",
        "transaction_id",
        "created_by",
        "service_provider_id"
    ];

    public function paymentMode()
    {
        return $this->belongsTo(PaymentMode::class);
    }
    public function serviceProvider()
    {
        return $this->belongsTo(ServiceProvider::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
