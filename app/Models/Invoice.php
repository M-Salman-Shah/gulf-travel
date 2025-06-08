<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToServiceProvider;

class Invoice extends Model
{
    use HasFactory , BelongsToServiceProvider;
    public const PREFIX = 'INV00';

    protected $fillable = [
        "client_id",
        "travel_agency_id",
        "total_amount",
        "invoice_date",
        "created_by",
        "service_provider_id"
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }
    public function travelAgency()
    {
        return $this->belongsTo(TravelAgency::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
    public function serviceProvider()
    {
        return $this->belongsTo(ServiceProvider::class);
    }
}
