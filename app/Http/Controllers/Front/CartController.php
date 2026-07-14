<?php

namespace App\Http\Controllers\Front;
use Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Wishlist;
use App\Models\Cart;
use App\Models\SizeVariant;
use App\Models\UserDetail;
use Session;
use App\Models\Settings;
use App\Models\Coupon;
use App\Models\Shipping;
use App\Models\ProductDisease;
use App\Models\ShippingCost;
use Illuminate\Support\Str;
use Helper;
class CartController extends Controller
{
    protected $product=null;
    public function __construct(Product $product){
        $this->product=$product;
		$settings=Settings::first();
		$this->keyId=$settings->razorpay_client_key ?? config('services.razorpay.key');
		$this->keySecret=$settings->razorpay_secret_key ?? config('services.razorpay.secret');
    }
	
	
	public function cart(){
		if(Auth::check()){
			// on cart page refresh cart reload for calculation
			$user_id=auth()->user()->id;
			$cart_all = Cart::with('product')->where('user_id',$user_id)->where('order_id',null)->get();
			
			if(!empty($cart_all)){
				foreach($cart_all as $cart){
					$this->checkcart($cart);
				}
			// end
				
				if(Session::get('coupon')){ // check for coupon
				$coupon = Session::get('coupon')['id'];
					$this->data = $this->check_coupon($coupon);
					$this->data['cart_total']=$this->cart_total();
				}else{
					$this->data['products'] = Cart::with('product')->where('user_id',$user_id)->where('order_id',null)->get();
					$this->data['cart_total']=$this->cart_total();
					$this->data['coupon']=null;
					
				}
			return view('frontend.pages.cart',$this->data);
			}	
		}
        else{
			$this->data['cart_total'] = null;
            return view('frontend.pages.cart',$this->data);
        }
	}
	
	
	public function check_coupon($id){
		$coupon_details = Coupon::where('id',$id)->first();
		$user_id=auth()->user()->id;
		if($coupon_details->status != "inactive" || $coupon_details->value != 0 || $coupon_details->value !=null){
			if($coupon_details->min_cart_value ==null || $coupon_details->min_cart_value ==0 || $coupon_details->min_cart_value<$this->cart_total){ // check for cart total is greater and aplicable for coupon
				if($coupon_details->type == "fixed"){
					// fixed coupon amount
					$data['products'] = Cart::with('product')->where('user_id',$user_id)->where('order_id',null)->get();
					$data['coupon'] = $coupon_details;
					$data['coupon']['total_value'] = $coupon_details->value;
					return $data;
				}else{
					// percentage coupon amount
					if($coupon_details->target_type == 1){
						$data['products'] = Cart::with('product')->where('user_id',$user_id)->where('order_id',null)->get();
						if($coupon_details->target_type_id != null){ //coupon for Brand
							$data['coupon'] = $coupon_details;
							foreach($data['products'] as $key=>$d){
								
								if(in_array($d->product['brand_id'],json_decode($coupon_details->target_type_id))){
									
									$data['products'][$key]['coupon_discount']=round($d->product['sale_price']*$coupon_details->value/100,0);
									//dd($d->product['product_price']);
									$data['coupon']['total_value']=$data['coupon']['total_value']+$data['products'][$key]['coupon_discount'];
								}else{
									$data['products'][$key]['coupon_discount']=false;
								}
								
							}
							
							return $data;
							
						}
					}elseif($coupon_details->target_type == 2){
						$data['products'] = Cart::with('product')->where('user_id',$user_id)->where('order_id',null)->get();
						if($coupon_details->target_type_id != null){ //coupon for Disease other table for multiple
							
							$data['coupon'] = $coupon_details;
							foreach($data['products'] as $key=>$d){
								
								$disease = ProductDisease::where('product_id',$d->product['id'])->pluck('disease_id')->toArray();
								
								if(array_intersect($disease,json_decode($coupon_details->target_type_id))){
									
									$data['products'][$key]['coupon_discount']=round($d->product['sale_price']*$coupon_details->value/100,0);
									$data['coupon']['total_value']=$data['coupon']['total_value']+$data['products'][$key]['coupon_discount'];
								}else{
									$data['products'][$key]['coupon_discount']=false;
								}
								
							}
							
							return $data;
						}
					}elseif($coupon_details->target_type == 3){
						$data['products'] = Cart::with('product')->where('user_id',$user_id)->where('order_id',null)->get();
						if($coupon_details->target_type_id != null){ //coupon for Category
							$data['coupon'] = $coupon_details;
							foreach($data['products'] as $key=>$d){
								if(in_array($d->product['cat_id'],json_decode($coupon_details->target_type_id)) || in_array($d->product['child_cat_id'],json_decode($coupon_details->target_type_id))){
									
									$data['products'][$key]['coupon_discount']=round($d->product['sale_price']*$coupon_details->value/100,0);
									$data['coupon']['total_value']=$data['coupon']['total_value']+$data['products'][$key]['coupon_discount'];
								}else{
									$data['products'][$key]['coupon_discount']=false;
								}
								
							}
							
							return $data;
						}
					}else{
						// percentage for all
						$data['products'] = Cart::with('product')->where('user_id',$user_id)->where('order_id',null)->get();
							$data['coupon'] = $coupon_details;
							foreach($data['products'] as $key=>$d){
									$data['products'][$key]['coupon_discount']=round($d->product['sale_price']*$coupon_details->value/100,0);
									$data['coupon']['total_value']=$data['coupon']['total_value']+$data['products'][$key]['coupon_discount'];
							}
							return $data;
						}
					}
				}else{
					$data['products'] = Cart::with('product')->where('user_id',$user_id)->where('order_id',null)->get();
					$data['coupon']=null;
					return $data;
				}
			$data['products'] = Cart::with('product')->where('user_id',$user_id)->where('order_id',null)->get();
			$data['coupon']=null;
		}
	}
	public function cart_total(){
		$user_id=auth()->user()->id;
		$total=0;
		$raw_cart = Cart::select("price","quantity")->where('user_id',$user_id)->where('order_id',null)->get();
		 foreach($raw_cart as $key=>$cart){
			$total=$total+($cart->price*$cart->quantity);
		 }
		 return $total;
	}
	
	public function checkcart($cart){
		if($cart->size_id==null){
			$product = Product::where('id', $cart->product_id)->first();
			if($product || $product->stock!=0){
				if($product->sale_price){
					$cart->price = $product->sale_price;
					$cart->amount=($product->sale_price * $cart->quantity);
					$cart->gst_per=$product->tax;
					
					$tax = $product->sale_price/(100+$product->tax)*$product->tax;					
					$cart->tax=round($tax * $cart->quantity,0);
				}
				else{
					$cart->price = $product->price;
					$cart->amount=($product->price * $cart->quantity);
					$cart->gst_per=$product->tax;
					
					$tax = $product->sale_price/(100+$product->tax)*$product->tax;					
					$cart->tax=round($tax * $cart->quantity,0);
				}
					$cart->product_price=$product->price;
					$cart->weight=$product->weight;
					$cart->hsn_code=$product->hsn_code;
					$cart->product_title=$product->title;
				//dd($cart);
				Cart::where('id',$cart->id)->update(['price'=>$cart->price,'amount'=>$cart->price,'product_price'=>$cart->product_price,'weight'=>$cart->weight,'gst_per'=>$cart->gst_per,'tax'=>$cart->tax,'hsn_code'=>$cart->hsn_code,'product_title'=>$cart->product_title]);
			}else{
				Cart::where('id',$cart->id)->delete();
			}
		}else{
			$size=SizeVariant::where('id',$cart->size_id)->first();
			if($size || $size->stock!=0){
				if($size->sale_price){
					$cart->price = $size->sale_price;
					$cart->amount=($size->sale_price * $cart->qty);
				}
				else{
					$cart->price = $size->price;
					$cart->amount=($size->price * $cart->qty);
				}
					$cart->size_title=$size->size;
					$cart->product_price=$size->price;
					$cart->weight=$size->weight;
				
				Cart::where('id',$cart->id)->update(['price'=>$cart->price,'amount'=>$cart->price,'size_title'=>$cart->size_title,'product_price'=>$cart->product_price,'weight'=>$cart->weight]);
			}else{
				Cart::where('id',$cart->id)->delete();
			}
		}
	}
	public function checkout(Request $request){
		if(Auth::check()){
			// on cart page refresh cart reload for calculation
			$user_id=auth()->user()->id;
			
			
			$cart_all = Cart::with('product')->where('user_id',$user_id)->where('order_id',null)->get();
			
			if(!empty($cart_all)){
				foreach($cart_all as $cart){
					$this->checkcart($cart);
				}
			// end
				
				if(Session::get('coupon')){ // check for coupon
					$coupon = Session::get('coupon')['id'];
					$this->data = $this->check_coupon($coupon);
					$this->data['cart_total']=$this->cart_total();
				}else{
					$this->data['products'] = Cart::with('product')->where('user_id',$user_id)->where('order_id',null)->get();
					$this->data['cart_total']=$this->cart_total();
					$this->data['coupon']=null;
					
				}
			}
			
			$this->data['user']=UserDetail::where('user_id',$user_id)->first();
			
			return view('frontend.pages.checkout',$this->data);
		}
        else{
			$this->data['cart_total'] = null;
            return view('frontend.pages.checkout',$this->data);
        }
	}
	
	public function shippingCost(Request $request)
	{
		if($this->cart_total()<1000){
			$raw=ShippingCost::where('shipping_id',$request->state)->get();
			if($raw->isNotEmpty()){
				$shipping = ShippingCost::where('shipping_id',$request->state)->where('weight','>',$request->cart_weight)->orderBy('weight', 'asc')->first();
				if ($shipping) {
					return response($shipping->price);
				}
			}
			$shipping=Shipping::where('id',$request->state)->first();
			return response($shipping ? $shipping->price : 0);
		}else{
			return response(0);
		}
	}
	public function get_shippingCost($id,$weight)
	{
		if($this->cart_total()<1000){
		$raw=ShippingCost::where('shipping_id',$id)->get();
		if($raw->isNotEmpty()){
			$shipping = ShippingCost::where('shipping_id',$id)->where('weight','>',$weight)->orderBy('weight', 'asc')->first();
			if ($shipping) {
				return $shipping->price;
			}
		}
		$shipping=Shipping::where('id',$id)->first();
		return $shipping ? $shipping->price : 0;
		}else{
			return 0;
		}
	}
	function get_cart_weight(){
		$user_id=auth()->user()->id;
		$total_weight=0.0;
		$raw_weight = Cart::select("weight","quantity")->where('user_id',$user_id)->where('order_id',null)->get();
		if($raw_weight){
			foreach($raw_weight as $key=>$data){
				$total_weight=$total_weight+($data['weight']*$data['quantity']);
			}
			return $total_weight;
		}else{
			return 0;
		}
	}
	public function checkAmount(Request $request)
    {
		
		if(empty(Cart::where('user_id',auth()->user()->id)->where('order_id',null)->first())){
            return response()->json([
			'status_code'=>'no_data_in_cart',
			'status'=>'Your Cart is Empty',
			]);
        }
		else{
			$user_id=auth()->user()->id;
			$order_data=$request->all();
			$order_data['sub_total']=$this->cart_total();
			$order_data['quantity']=Cart::where('user_id',$user_id)->where('order_id',null)->sum('quantity');
			$order_data['key']=$this->keyId;
			$order_data['height']=0;
			$order_data['length']=0;
			$order_data['width']=0;
			$order_data['weight']=$this->get_cart_weight();
			$order_data['payment_method']='razorpay';
            $order_data['payment_status']='paid';
			$order_data['total_amount']=0;
			$coupon = null;
			if(isset(Session::get('coupon')['id'])){
			    $coupon = Session::get('coupon')['id'];
			}
			
			if($coupon!=null){ // check for coupon
				$data = $this->check_coupon($coupon);
				$order_data['coupon']=$data['coupon']['id'];
				$order_data['total_amount']=round($order_data['sub_total']-$data['coupon']['total_value'],0);
				$order_data['discounted_amount']=round($data['coupon']['total_value'],0);
			}else{
				$order_data['total_amount']=round($order_data['sub_total'],0);
			}
			
			$order_data['shipping_amount'] = $this->get_shippingCost($request->state,$order_data['weight']);
			
			$order_data['total_amount']=round($order_data['total_amount']+$order_data['shipping_amount'],0);
			return response()->json($order_data);
			
		}
		
	}
	
	
	
	
	
	public function singleAddToCart(Request $request){
        $request->validate([
            'slug'      =>  'required',
            'qty'      =>  'required',
        ]);
		
		
		$size_id=NULL;
		$product = Product::where('slug', $request->slug)->first();
        $product->size_title=$product->size;
		
		
		
		if ( ($request->qty < 1) || empty($product) ) {
			request()->session()->flash('error','Invalid Products');
			return back();
		}

            

		if(is_numeric($request->size_id) ){
			    $size_id=$request->size_id;
			    $size=SizeVariant::find($size_id);
				if($size->stock  < $request->qty){
					return back()->with('error','Out of stock, You can add other products.');
		    	}


				
				 $already_cart = Cart::where('user_id', auth()->user()->id)->where('order_id',null)->where('product_id', $product->id)->where('size_id', $size_id)->first();
				 
		}
			else{
				
				if($product->stock  < $request->qty){
						return back()->with('error','Out of stock, You can add other products.');
					}
					
					 $already_cart = Cart::where('user_id', auth()->user()->id)->where('order_id',null)->where('product_id', $product->id)->where('size_id', NULL)->first();
					
			}
   if($already_cart) {
	  
            $already_cart->quantity = $already_cart->quantity + $request->qty;
			
            $already_cart->price = $already_cart->price ;
			$already_cart->amount = ($already_cart->price * $request->qty)+ $already_cart->amount;
			if($size_id){
				if ($size->stock < $already_cart->quantity || $size->stock<= 0) return back()->with('error','Stock not sufficient!.');
					
			}
			else{
				if ($product->stock < $already_cart->quantity || $product->stock<= 0) return back()->with('error','Stock not sufficient!.');
					
			}
			$already_cart->save();
	   
        }else{
            
			$cart = new Cart;
            $cart->user_id = auth()->user()->id;
            $cart->product_id = $product->id;
            $cart->size_id = $size_id;

			if($size_id){
				if($size->sale_price){
				$cart->price = $size->sale_price;
				 $cart->amount=($size->sale_price * $request->qty);
				}
				else{
				$cart->price = $size->price;
				 $cart->amount=($size->price * $request->qty);
				}
                $cart->size_title=$size->size;
                $cart->product_price=$size->price;
                $cart->weight=$size->weight;
			}
			else{
				if($product->sale_price){
				$cart->price = $product->sale_price;
				$cart->amount=($product->sale_price * $request->qty);
				}
				else{
				$cart->price = $product->price;
				$cart->amount=($product->price * $request->qty);
				}
                $cart->product_price=$product->price;
				
                $cart->weight=$product->weight;
                if(!empty($product->size)):
                    $cart->size_title=$product->size;
                else:
                    $cart->size_title="";    
                endif;
			}
          
            $cart->quantity = $request->qty;
			$abc=$cart->save();
		}
		//request()->session()->flash('success','Product successfully added to cart.');
        return back(); 
	}
    public function addToCart(Request $request){
     
        if (empty($request->slug)) {
            request()->session()->flash('error','Invalid Product');
            return back();
        }        
        $product = Product::where('slug', $request->slug)->first();
        
        if (empty($product)) {
            request()->session()->flash('error','Invalid Product');
            return back();
        }

        $already_cart = Cart::where('user_id', auth()->user()->id)->where('order_id',NULL)->where('product_id', $product->id)->where('size_id', NULL)->first();
       
        if($already_cart) {
            // dd($already_cart);
            $already_cart->quantity = $already_cart->quantity + 1;
            
            $already_cart->amount = $already_cart->price+ $already_cart->amount;
            // return $already_cart->quantity;
            if ($already_cart->product->stock < $already_cart->quantity || $already_cart->product->stock <= 0) return back()->with('error','Stock not sufficient!.');
            $already_cart->save();
            
        }else{
            
            $cart = new Cart;
            $cart->user_id = auth()->user()->id;
            $cart->product_id = $product->id;
			$cart->quantity = 1;
            $cart->product_price=$product->price;
          
			if($product->sale_price){
					$cart->price = $product->sale_price;
					
			}
			else{
				$cart->price = $product->price;
			}
  
            $cart->amount=$cart->price*$cart->quantity;
            
           
            if ($cart->product->stock < $cart->quantity || $cart->product->stock <= 0) return back()->with('error','Stock not sufficient!.');
            $cart->save();
            $wishlist=Wishlist::where('user_id',auth()->user()->id)->where('cart_id',null)->update(['cart_id'=>$cart->id]);
        }
        request()->session()->flash('success','Product successfully added to cart');
        return back();       
    }  

    public function cartDelete(Request $request){
        $cart = Cart::find($request->id);
        

        if ($cart) {
            if($cart->order_id==null){
                $cart->delete();
                request()->session()->flash('success','Cart successfully removed');
                return back();  
            }

        }
        request()->session()->flash('error','Error please try again');
        return back();       
    }     

    public function cartUpdate(Request $request){
       // dd($request->all());
        if($request->quant){
            $error = array();
            $success = '';
            // return $request->quant;
            foreach ($request->quant as $k=>$quant) {
                // return $k;
                $id = $request->qty_id[$k];
                // return $id;
                $cart = Cart::find($id);
                // return $cart;
                if($quant > 0 && $cart) {
                    // return $quant;

                    if($cart->product->stock < $quant){
                        request()->session()->flash('error','Out of stock');
                        return back();
                    }
                    $cart->quantity = ($cart->product->stock > $quant) ? $quant  : $cart->product->stock;
                    // return $cart;
                    
                    if ($cart->product->stock <=0) continue;
                    $after_price=($cart->product->price-($cart->product->price*$cart->product->discount)/100);
                    $cart->amount = $after_price * $quant;
                    // return $cart->price;
                    $cart->save();
                    $success = 'Cart successfully updated!';
                }else{
                    $error[] = 'Cart Invalid!';
                }
            }
            return back()->with($error)->with('success', $success);
        }else{
            return back()->with('Cart Invalid!');
        }    
    }

 



}
