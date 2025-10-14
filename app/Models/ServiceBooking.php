<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Customer\Vehicles;
use Illuminate\Database\Eloquent\SoftDeletes;

class ServiceBooking extends Model
{
    use SoftDeletes;
    protected $table = 'service_bookings';
    protected $fillable = [
        'user_id',
        'vehicle_id',
        'booking_date',
        'booking_time',
        'service_id',
        'notes',
        'status',
        'queue_number',
        'flag'
    ];

    // Relationships
    public function user(){
        return $this->belongsTo(User::class);
    }
    public function vehicle(){
        return $this->belongsTo(Vehicles::class);
    }
    public function service(){
        return $this->belongsTo(ServiceList::class, 'service_id');
    }
}
