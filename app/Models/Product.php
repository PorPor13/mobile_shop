<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'products';
    protected $primaryKey = 'p_id';
    public $timestamps = false;
    protected $fillable = [
        'product_name',
        'price',
        'qty',
        'image',
        'b_id'
    ];

    public function brand()
    {
        return $this->belongsTo(Brand::class,'b_id');
    }
    public function orders()
    {
        return $this->hasMany(Order::class,'p_id');
    }
}