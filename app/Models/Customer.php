<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $table = 'customers';

    protected $primaryKey = 'c_id';

    public $timestamps = false;

    protected $fillable = [
        'full_name',
        'phone',
        'email'
    ];

    public function orders()
    {
        return $this->hasMany(Order::class,'c_id');
    }
}