<?php

namespace App\Models\Customer;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\User;

class Vehicles extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'license_plate',
        'brand',
        'type',
        'year',
        'color',
        'engine_number',
        'chassis_number',
    ];

    // Relation to User
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
