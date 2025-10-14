<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;

class GoodSales extends Model
{
    protected $table = 'good_sales';
    protected $fillable = [
        'good_id',
        'invoice',
        'user_id',
        'quantity',
        'total',
        'notes',
    ];

    public function good()
    {
        return $this->belongsTo(Good::class, 'good_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
