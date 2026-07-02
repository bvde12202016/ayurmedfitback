<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable=['user_id','order_number','discounted_amount','shipment_id','total_tax','shipping_amount','sub_total','quantity','delivery_charge','status','total_amount','first_name','last_name','country','state','post_code', 'city', 'address1','address2','phone','email','payment_method','payment_status','razorpay_payment_id','shipping_id','coupon', 'coupon_id','coupon_percent', 'height', 'width', 'length', 'weight'];

    public function cart_info(){
        return $this->hasMany('App\Models\Cart','order_id','id')->with('product');
    }
	public function product(){
        return $this->hasOne('App\Models\Product','id','product_id');
    }
    public static function getAllOrder($id){
        return Order::with('cart_info')->with('shipping')->with('coupons')->find($id);
    }
    public static function countActiveOrder(){
        $data=Order::count();
        if($data){
            return $data;
        }
        return 0;
    }
    public function cart(){
        return $this->hasMany(Cart::class);
    }

    public function shipping(){
        return $this->belongsTo(Shipping::class,'shipping_id');
    }
	public function coupons(){
        return $this->belongsTo(Coupon::class,'coupon');
    }
    public function user()
    {
        return $this->belongsTo('App\User', 'user_id');
    }

}
