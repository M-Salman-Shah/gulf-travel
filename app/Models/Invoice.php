<?php
namespace App\Models;

use App\Traits\BelongsToTraveler;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory, BelongsToTraveler;

    public const PREFIX = 'INV00';
    protected $fillable = [
        'client_id',
        'travel_agency_id',
        'total_amount',
        'invoice_date',
        'created_by',
        'traveler_id'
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
        return $this->belongsTo(User::class, 'created_by');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function traveler()
    {
        return $this->belongsTo(Traveler::class);
    }
}
