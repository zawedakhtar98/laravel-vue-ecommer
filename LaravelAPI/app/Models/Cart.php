<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $fillable = ['user_id','coupon_id','status','created_at','updated_at'];

    public function items(){
        return $this->hasMany(CartItem::class)->orderBy('id', 'desc');
    }

    public function user(){
        return $this->belongsTo(User::class);
    }
}
