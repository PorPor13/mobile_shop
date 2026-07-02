<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $table = 'orders';
    protected $primaryKey = 'o_id';
    public $timestamps = false;
    protected $fillable = [
        'c_id',
        'p_id',
        'qty',
        'total_price',
        'order_date',
        'status'
    ];
    public function customer()
    {
        return $this->belongsTo(Customer::class,'c_id');
    }
    public function product()
    {
        return $this->belongsTo(Product::class,'p_id');
    }
}