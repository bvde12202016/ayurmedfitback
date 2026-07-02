<?php

namespace App\Http\Controllers\Front;
use Auth;
use Session;
use App\Cart;
use Illuminate\Http\Request;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Wishlist;
class WishlistController extends Controller
{
    protected $product=null;
    public function __construct(Product $product){
        $this->product=$product;
    }

    public function wishlist(Request $request){
     
		
        if (empty($request->slug)) {
            request()->session()->flash('error','Invalid Products');
            return back();
        }        
        $product = Product::where('slug', $request->slug)->first();
        // return $product;
        if (empty($product)) {
            request()->session()->flash('error','Invalid Products');
            return back();
        }
		$user_id=Auth()->user()->id;
		
		$already_wishlist=Wishlist::where('product_id',$product->id)->where('user_id',$user_id)->first();
		if($already_wishlist){
			request()->session()->flash('error','Already in Your Wishlist. Check Your Wishlist');
			return back();
		}

      
        $wishlist = new Wishlist;
            
            $wishlist->product_id = $product->id;
            $wishlist->price = ($product->price-($product->price*$product->discount)/100);
            $wishlist->quantity = 1;
            $wishlist->amount=$wishlist->price*$wishlist->quantity;
			$wishlist->user_id=$user_id;
            $wishlist->save();
			
			$oldCart=Session::has('cart') ? Session::get('cart'):null;
			$cart=new Cart($oldCart);
			$cart->add($product,  $product->id );
			$request->session()->put('cart',$cart);
			// dd($request->session()->get('cart')->items);
			// $request->session()->put('whishlist');
        request()->session()->flash('success','Product successfully added to wishlist');
        return back();       
    }  
    
    public function wishlistDelete($id){
		// dd($id);
        $wishlist = Wishlist::find($id);
        if ($wishlist) {
            $wishlist->delete();
            request()->session()->flash('success','Wishlist successfully removed');
            return back();  
        }
        request()->session()->flash('error','Error please try again');
        return back();       
    }     
}
