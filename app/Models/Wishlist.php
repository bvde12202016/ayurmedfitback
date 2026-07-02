<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wishlist extends Model
{
    protected $fillable=['user_id','product_id','cart_id','price','amount','quantity'];

    public function product(){
        return $this->belongsTo(Product::class,'product_id');
    }
	
	public static function getAllProductFromWishlist(){
        return Wishlist::with('product')->where('user_id',auth()->user()->id)->get();
    }
	/*  public static function getProductByWishlist($user_id){
        // dd($slug);
        return Product::with('products')->where('user_id',$user_id)->first();
        // return Product::where('cat_id',$id)->where('child_cat_id',null)->paginate(10);
    } */
}
