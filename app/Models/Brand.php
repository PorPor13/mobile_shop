<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    protected $table = 'brands';
    protected $primaryKey = 'b_id';
    public $timestamps = false;
    protected $fillable = [
        'brand_name'
    ];

    public function products()
    {
        return $this->hasMany(Product::class,'b_id');
    }
}