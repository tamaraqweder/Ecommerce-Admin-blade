<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
        use HasFactory,SoftDeletes;

    public function seller(){
        return $this->belongsTo(Seller::class);
    }

    public function catigore(){
        return $this->belongsTo(Catigore::class);
    }

     public function orders(){
        return $this->belongsToMany(Order::class,'orderitems');
    }


    public function orderitems()
{
    return $this->hasMany(Orderitem::class, 'product_id');
}
}
