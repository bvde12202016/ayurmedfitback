<?php

namespace App\Http\Controllers\Admin;
use App;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Order;
use App\Models\Shipping;
use App\Models\Coupon;
use App\Models\Product;
use App\Models\SizeVariant;
use App\User;
use \PDF;
use Notification;
use Helper;
use Illuminate\Support\Str;
use App\Notifications\StatusNotification;
use Razorpay\Api\Card;
use Seshac\Shiprocket\Shiprocket;
class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

 

        $orders=Order::orderBy('id','DESC')->paginate(10);
        return view('backend.order.index')->with('orders',$orders);
    }



	  public function downloadOrders()
    {
        $orders=Order::orderBy('id','DESC')->get()->toArray();
		
		$this->array_to_csv_download($orders);
    }
	
	
	function array_to_csv_download($array, $filename = "order.csv", $delimiter=";") {
    // open raw memory as file so no temp files needed, you might run out of memory though
    $f = fopen('php://memory', 'w'); 
    // loop over the input array
    foreach ($array as $line) { 
        // generate csv lines from the inner arrays
        fputcsv($f, $line, $delimiter); 
    }
    // reset the file pointer to the start of the file
    fseek($f, 0);
    // tell the browser it's going to be a csv file
    header('Content-Type: application/csv');
    // tell the browser we want to save it instead of displaying it
    header('Content-Disposition: attachment; filename="'.$filename.'";');
    // make php send the generated csv lines to the browser
    fpassthru($f);
}
	
	

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request,[
            'first_name'=>'string|required',
            'last_name'=>'string|required',
            'address1'=>'string|required',
            'address2'=>'string|nullable',
            'coupon'=>'nullable|numeric',
            'phone'=>'numeric|required',
            'post_code'=>'string|nullable',
            'email'=>'string|required'
        ]);
        // return $request->all();

        if(empty(Cart::where('user_id',auth()->user()->id)->where('order_id',null)->first())){
            request()->session()->flash('error','Cart is Empty !');
            return back();
        }
        // $cart=Cart::get();
        // // return $cart;
        // $cart_index='ORD-'.strtoupper(uniqid());
        // $sub_total=0;
        // foreach($cart as $cart_item){
        //     $sub_total+=$cart_item['amount'];
        //     $data=array(
        //         'cart_id'=>$cart_index,
        //         'user_id'=>$request->user()->id,
        //         'product_id'=>$cart_item['id'],
        //         'quantity'=>$cart_item['quantity'],
        //         'amount'=>$cart_item['amount'],
        //         'status'=>'new',
        //         'price'=>$cart_item['price'],
        //     );

        //     $cart=new Cart();
        //     $cart->fill($data);
        //     $cart->save();
        // }

        // $total_prod=0;
        // if(session('cart')){
        //         foreach(session('cart') as $cart_items){
        //             $total_prod+=$cart_items['quantity'];
        //         }
        // }

        $order=new Order();
        $order_data=$request->all();
        $order_data['order_number']='ORD-'.strtoupper(Str::random(10));
        $order_data['user_id']=$request->user()->id;
        $order_data['shipping_id']=$request->shipping;
       
        $shipping=Shipping::where('id',$order_data['shipping_id'])->pluck('price');
        // return session('coupon')['value'];
        $order_data['sub_total']=Helper::totalCartPrice();
        $order_data['quantity']=Helper::cartCount();
        if(session('coupon')){
            $order_data['coupon']=session('coupon')['value'];
        }
        if($request->shipping){
            if(session('coupon')){
                $order_data['total_amount']=Helper::totalCartPrice()+$shipping[0]-session('coupon')['value'];
            }
            else{
                $order_data['total_amount']=Helper::totalCartPrice()+$shipping[0];
            }
        }
        else{
            if(session('coupon')){
                $order_data['total_amount']=Helper::totalCartPrice()-session('coupon')['value'];
            }
            else{
                $order_data['total_amount']=Helper::totalCartPrice();
            }
        }
        // return $order_data['total_amount'];
        $order_data['status']="new";
        if(request('payment_method')=='razorpay'){
            $order_data['payment_method']='razorpay';
            $order_data['payment_status']='unpaid';
        }
        else{
            $order_data['payment_method']='cod';
            $order_data['payment_status']='Unpaid';
        }
        $order->fill($order_data);
        $status=$order->save();
        if($order)
        // dd($order->id);
        $users=User::where('role','admin')->first();
        $details=[
            'title'=>'New order created',
            'actionURL'=>route('admin.order.show',$order->id),
            'fas'=>'fa-file-alt'
        ];
        Notification::send($users, new StatusNotification($details));
        if(request('payment_method')=='razorpay'){
            return redirect()->route('payment')->with(['id'=>$order->id]);
        }
        else{
            session()->forget('cart');
            session()->forget('coupon');
        }
        Cart::where('user_id', auth()->user()->id)->where('order_id', null)->update(['order_id' => $order->id]);

        // dd($users);        
        request()->session()->flash('success','Your product successfully placed in order');
        return redirect()->route('home');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        
        $order=Order::find($id);

        $order->products=Cart::where('order_id',$id)->get();

        return view('backend.order.show')->with('order',$order);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $order=Order::find($id);
        return view('backend.order.edit')->with('order',$order);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
		// dd($request);
        $order=Order::find($id);
        $this->validate($request,[
            'status'=>'required|in:new,process,delivered,cancel'
        ]);
        $data=$request->all();
        // return $request->status;
        if($request->status=='delivered'){
            foreach($order->cart as $cart){
                $product=$cart->product;
                // return $product;
                $product->stock -=$cart->quantity;
                $product->save();
            }
        }

        
        $status=$order->fill($data)->save();
		
        if($status){

            if(strtolower($request->status)=='process'){
                 
               
                $order->items=array();
                $order_items=$order->cart_info;
                

           
                $count=0;
                 foreach($order_items    as $item){
                  $count++;  
                    $order_cart_items[]=array(
                                        "name"=>$item->product->title,
                                        "sku"=>$item->product->id."_".$count,
                                        "units"=>$item->quantity,
                                        "selling_price"=> $item->price,
                                         "hsn"=>$item->product->hsn_code
                                    );

                 }
				 // dd($order_items);

                $orderDetails=  array(

                    "order_id"=> $order->order_number,
                    "order_date"=> date_format(date_create($order->created_at),"Y/m/d H:i"),
                    "pickup_location"=> env('PICKUP_LOCATION'),
                    "channel_id"=>env('SHIPROCKET_CHANNEL'),
                    "comment"=> "From online sale",
                    "billing_customer_name"=> $order->first_name,
                    "billing_last_name"=>$order->last_name,
                    "billing_address"=>$order->address1,
                    "billing_address_2"=> $order->address2,
                    "billing_city"=> "Dehradun",//$order->city,
                    "billing_pincode"=>$order->post_code,
                    "billing_state"=>"Uttarakhand",//$order->state,
                    "billing_country"=>$order->country,
                    "billing_email"=>$order->email,
                    "billing_phone"=>$order->phone,
                    "shipping_is_billing"=> true,
                    "order_items"=> $order_cart_items,
                    "payment_method"=> "Prepaid",
                    "transaction_charges"=> 0,
                    "total_discount"=> 0,
                    "sub_total"=> $order->sub_total,
                    "shipping_charges"=>$order->shipping_id,
                    "length"=> $order->length,
                    "breadth"=> $order->width,
                    "height"=> $order->height,
                    "weight"=> $order->weight,
                    );

    //          dd(env('SHIPROCKET_EMAIL'));
                
                    $loginShiprocketDetails =  Shiprocket::login([
                        'email' => env('SHIPROCKET_EMAIL'), 
                        'password' => env('SHIPROCKET_PASSWORD')
                    ]);


           //dd($loginShiprocketDetails);

                $token =   $loginShiprocketDetails['token'];
                $response =  Shiprocket::order($token)->create($orderDetails);
				// dd($response);
				$shipment_id=$response['shipment_id'];
			// dd($data);
			$status=Order::find($id)->update(['shipment_id'=>$shipment_id]);
            // $status=$order->fill(['shipment_id'=>$shipment_id])->save();
                //collect order id and shipment id
				// dd($status);
               // dd($response);


                
              

            }

            request()->session()->flash('success','Successfully updated order');
        }
        else{
            request()->session()->flash('error','Error while updating order');
        }
        return redirect()->route('admin.order.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $order=Order::find($id);
        if($order){
            $status=$order->delete();
            if($status){
                request()->session()->flash('success','Order Successfully deleted');
            }
            else{
                request()->session()->flash('error','Order can not deleted');
            }
            return redirect()->route('admin.order.index');
        }
        else{
            request()->session()->flash('error','Order can not found');
            return redirect()->back();
        }
    }

    public function orderTrack(){
        return view('frontend.pages.order-track');
    }

    public function productTrackOrder(Request $request){
        // return $request->all();
        $order=Order::where('user_id',auth()->user()->id)->where('order_number',$request->order_number)->first();
        if($order){
            if($order->status=="new"){
            request()->session()->flash('success','Your order has been placed. please wait.');
            return redirect()->route('home');

            }
            elseif($order->status=="process"){
                request()->session()->flash('success','Your order is under processing please wait.');
                return redirect()->route('home');
    
            }
            elseif($order->status=="delivered"){
                request()->session()->flash('success','Your order is successfully delivered.');
                return redirect()->route('home');
    
            }
            else{
                request()->session()->flash('error','Your order canceled. please try again');
                return redirect()->route('home');
    
            }
        }
        else{
            request()->session()->flash('error','Invalid order numer please try again');
            return back();
        }
    }

    // PDF generate
    public function pdf(Request $request){
        $order=Order::getAllOrder($request->id);
		//dd($order);
        $order->products=Cart::where('order_id',$request->id)->get();
		$order->max_gst = Cart::where('order_id', $request->id)->orderBy('gst_per', 'DESC')->pluck('gst_per')->first();
		//dd($order->max_gst);
        $order_products=array();

        
        $order->total=0;
        $order->gst=0;
        $order->taxable=0;
		$order->total_quantity=0;
        foreach($order->products as $key=>$order_product):
         
			// dd($order_product);
            $product=Product::where('id',$order_product->product_id)->first();
           // dd($product);
            $order_products[$key] = new \stdClass();
            $order_products[$key]->product_name =$product->title; 
            $order_products[$key]->hsn_code = $product->hsn_code;
            $order_products[$key]->qty= $order_product->quantity;
            $order_products[$key]->size= $order_product->quantity;
            
            $order->total_quantity=$order->total_quantity+$order_product->quantity;

            $order_products[$key]->mrp=$order_product->product_price;
			if($order_product->size_id==NULL){
            $order_products[$key]->size=$product->size;
			}
			else{
				$size=SizeVariant::find($order_product->size_id);
				$order_products[$key]->size=$size->weight;
			}



            $order_products[$key]->discount=$order_product->product_price-$order_product->price;

            $order_products[$key]->discount_per= (100*$order_products[$key]->discount)/$order_product->product_price;


          
          

            if($order->coupon_percent){

                
                $order_products[$key]->sp_discount_per=$order->coupon_percent;

                $order_products[$key]->sp_discount=($order_product->price * $order_products[$key]->sp_discount_per)/100;

    
            }else{

                $order_products[$key]->sp_discount_per=false;
                $order_products[$key]->sp_discount=0;
            }

            $order_products[$key]->amount = ($order_product->price - $order_products[$key]->sp_discount)*$order_product->quantity;
            
            $order_products[$key]->unitamount=(100*$order_products[$key]->amount)/(100+$product->tax);
        
            $order_products[$key]->gst_per =  $product->tax;


       


            $order_products[$key]->gst =  ($order_products[$key]->amount * $product->tax)/100;
            

            $order_products[$key]->total= $order_products[$key]->amount+$order_products[$key]->gst;
            $order->total+= $order_products[$key]->total;
            $order->gst+=  $order_products[$key]->gst ;
            $order->taxable+=$order_products[$key]->amount ;
        endforeach;
        $file_name=$order->order_number.'-'.$order->first_name.'.pdf';
      
	  $order['order_products']=$order_products;
	  //return view('backend.order.pdf')->with('order',$order);
	 $customPaper = array(0,0,1440,1440);
        $pdf=PDF::loadview('backend.order.pdf',compact('order',$order));
		 $pdf->setPaper($customPaper, 'landscape')->setWarnings(false);
        return $pdf->download($file_name);
    }
    // Income chart
    public function incomeChart(Request $request){
        $year=\Carbon\Carbon::now()->year;
        // dd($year);
        $items=Order::with(['cart_info'])->whereYear('created_at',$year)->where('status','delivered')->get()
            ->groupBy(function($d){
                return \Carbon\Carbon::parse($d->created_at)->format('m');
            });
            // dd($items);
        $result=[];
        foreach($items as $month=>$item_collections){
            foreach($item_collections as $item){
                $amount=$item->cart_info->sum('amount');
                // dd($amount);
                $m=intval($month);
                // return $m;
                isset($result[$m]) ? $result[$m] += $amount :$result[$m]=$amount;
            }
        }
        $data=[];
        for($i=1; $i <=12; $i++){
            $monthName=date('F', mktime(0,0,0,$i,1));
            $data[$monthName] = (!empty($result[$i]))? number_format((float)($result[$i]), 2, '.', '') : 0.0;
        }
        return $data;
    }
    public function orderdownload(Request $request)
    {
$from=$request->from." 00:00:00";

        // $orders=Order::orderBy('id','DESC')->get()->toArray();
       $orders=Order::whereBetween('created_at', [$request->from." 00:00:00", $request->to." 23:59:59"])->get()->toArray();

$this->array_to_csv_downloads($orders);
    }


function array_to_csv_downloads($array, $filename = "order.csv", $delimiter=",") {
    // open raw memory as file so no temp files needed, you might run out of memory though
    $f = fopen('php://memory', 'w');
    // loop over the input array

// dd($array);
$fields = array( 'id','order_number','user_id', 'sub
_total', 'shipping_id', 'coupon', 'total_amount', 'quantity', 'payment_method', 'payment_status', 'shipping_id', 'status', 'first_name', 'last_name', 'email', 'phone', 'country', 'state', 'post_code', 'city', 'address1', 'address2', 'height', 'length', 'width', 'created_at', 'updated_at');
fputcsv($f, $fields, $delimiter);
    foreach ($array as $line) {
        if($line['state']){
       $state=Shipping::find($line['state']);
        $line['shipping_id']=$state['price'];
    }
        if($line['coupon']){
       $coupon=Coupon::find($line['coupon']);
        $line['coupon']=$coupon['price'];
    }
       fputcsv($f, $line, $delimiter);
              $products=Order::getAllOrder($line['id']);
       
       foreach($products->cart_info as $key=>$cart){
            //dd($cart);
            $product['1']="";
             $product['2']="";
              $product['3']="";
            $product['product']="product".($key+1);
             $product['title']="title  ".Product::where('id',$cart->product_id)->first()['title'];
            $product['price']="price : Rs ".$cart->price;
               $product['quantity']="quantity ".$cart->quantity;
               
               $size=SizeVariant::find($cart['size_id']);
               dd($size);
            if($color)
             $product['size_id']="color ".$color['size_id'];
             
             
              fputcsv($f, $fields, $delimiter);
          }
        }
    
    // reset the file pointer to the start of the file
    fseek($f, 0);
    // tell the browser it's going to be a csv file
    header('Content-Type: application/csv');
    // tell the browser we want to save it instead of displaying it
    header('Content-Disposition: attachment; filename="'.$filename.'";');
    // make php send the generated csv lines to the browser
    fpassthru($f);
}

}
