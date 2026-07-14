<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use NunoMaduro\Collision\Provider;
use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Settings;
use DB;
use Session;
use App\Http\verify;
require 'razorpay-php/Razorpay.php';
use Razorpay\Api\Api;
use Razorpay\Api\Errors\SignatureVerificationError;

class RazorPayController extends Controller
{
	public function __construct(){
		$settings=Settings::first();
		$this->keyId=$settings->razorpay_client_key ?? config('services.razorpay.key');
		$this->keySecret=$settings->razorpay_secret_key ?? config('services.razorpay.secret');
	}
	
	
	
	public $displayCurrency="INR";
    public function payment()
    {
		// dd("razorpay_payment_id");
		if(!empty($_POST['razorpay_payment_id'])){
			
		   $order_suffix=Order::max('order_suffix')+1;
		   $order_number="ORD-CQS21".sprintf('%04d', $order_suffix); 
		  //dd($order_number);
		   $order= Order::where('user_id', auth()->user()->id)->where('id',$_POST['order_id'])->update(['razorpay_payment_id' => $_POST['razorpay_payment_id'],'payment_status'=>"paid",'order_suffix'=> $order_suffix, 'order_number'=>$order_number]);;
		    
		    $order_quantity=Order::getAllOrder($_POST['order_id']);
		   foreach($order_quantity->cart_info as $cart)
		 
		 {
    		   if($cart->size_id==NULL){
        		   $original_quantity=Product::find($cart->product_id )->first()['stock'];
        		   Product::find($cart->product_id )->update(['stock'=>$original_quantity-$cart->quantity]);
    		   }else{
    		       $original_quantity=SizeVariant::where('product_id',$cart->product_id )->first()['quantity'];
        		   SizeVariant::where('product_id',$cart->product_id )->update(['quantity'=>$original_quantity-$cart->quantity]);
    		   }
		   
		   }
		     request()->session()->flash('success','You successfully pay !! Thank You ');
            return redirect()->route('home');
		}else{
		
		
		// dd($_COOKIE);
		/* $session_id=$_COOKIE['session_id'];
		Session::put('session_id',$_COOKIE['session_id']); */
        $cart = Cart::where('user_id',auth()->user()->id)->where('order_id',null)->get()->toArray();
        
        $data = [];
        
        // return $cart;
        $data['items'] = array_map(function ($item) use($cart) {
            $name=Product::where('id',$item['product_id'])->pluck('title');
            return [
                'name' =>$name ,
                'price' => $item['price'],
                'desc'  => 'Thank you for using Razor Pay',
                'qty' => $item['quantity']
            ];
        }, $cart);

       
        $data['return_url'] = route('payment.success');
        $data['cancel_url'] = route('payment.cancel');

        $total = 0;
        foreach($data['items'] as $item) {
            $total += $item['price']*$item['qty'];
        }

        $data['total'] = $total;
        if(session('coupon')){
            $data['shipping_discount'] = session('coupon')['value'];
        }
       
        Cart::where('user_id', auth()->user()->id)->where('order_id', null)->update(['order_id' => session()->get('id')]);
		$customer_data= Order::where('user_id', auth()->user()->id)->where('id',session()->get('id'))->first();
		 // dd($customer_data);
	
		 $s_data=$this->data($customer_data);
		 
		 $this->submit($s_data);
		
      
		}
	   
	   
    }
	
	public function data($customer_data){
	
		$data = [
    "key"               => $this->keyId,
    "amount"            => $customer_data->total_amount, //$amount
    
    "prefill"           => [
    "name"              => $customer_data->first_name.' '.$customer_data->last_name,
    "email"             => $customer_data->email,
    "contact"           => $customer_data->phone,
    ],
    "notes"             => [
    "address"           => $customer_data->address1,
   
    ],
    "theme"             => [
    "color"             => "#F37254"
    ],
    "order_id"          => $customer_data->id,//$razorpayOrderId,
		];
		$data['return_url'] = route('payment.success');
        $data['cancel_url'] = route('payment.cancel');
		return $data;
	}
	
	public function submit($data)
	{
		$data['amount']=$data['amount']*100;
		
	
		   
		?>
			
		 <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
		
		<form action="" name="" method="POST" id="form">
				
				  <script
					src="https://checkout.razorpay.com/v1/checkout.js"
					data-key="<?php echo $data['key']?>"
					data-amount="<?php echo $data['amount'] ?>"
						
					data-currency="INR"
					data-prefill.name="<?php echo $data['prefill']['name']?>"
					data-prefill.email="<?php echo $data['prefill']['email']?>"
					data-prefill.contact="<?php echo $data['prefill']['contact']?>"
					data-notes.order_id="<?php echo $data['order_id']?>"
				  
					>
				  </script>
		  <!-- Any extra fields to be submitted with the form but not sent to Razorpay -->
		  <input type="hidden" id="order_id" name="order_id" value="<?php echo $data['order_id']?>">
		</form>
	
		<script>
			 $("document").ready(function(){
				
				$(".razorpay-payment-button").trigger('click');
				
			}) 
		</script> 
		
		
		<?php
		
		
		
		}
}