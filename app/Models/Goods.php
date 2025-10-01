<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Goods extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'description',
        'price',
        'stock',
        'sku',
        'category_id',
        'image_url',
        'is_active'
    ];

    // relations to categories if needed
    public function category()
    {
        return $this->belongsTo(Category::class, 'category', 'name');
    }
}
