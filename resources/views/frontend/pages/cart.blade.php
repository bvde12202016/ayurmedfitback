@extends('frontend.layout.master') 
@section('content')  
 
    <!--breadcrumbs area start-->
    <div class="breadcrumbs_area">
        <div class="container">   
            <div class="row">
                <div class="col-12">
                    <div class="breadcrumb_content">
                       <h3>Cart</h3>
                        <ul>
                            <li><a href="{{ url('/')}}">home</a></li>
                            <li>Shopping Cart</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>         
    </div>
    <!--breadcrumbs area end-->
	@php
		$coupon_details= Session::get('coupon');
		
	@endphp	
	
	
     @if($cart_total)
     <!--shopping cart area start -->
    <div class="shopping_cart_area mt-70">
        <div class="container">  
           
                <div class="row">
                    <div class="col-12">
                        <div class="table_desc">
                            <div class="cart_page">
                            <table>
                            <thead>
                                <tr>
                                    <th class="product_remove">Delete</th>
                                    <th class="product_thumb">Image</th>
                                    <th class="product_name">Product</th>
                                    <th class="product-price">Price</th>
                                    <th class="product_quantity">Quantity</th>
									
									<th class="product_discount">Discount</th>
									<th class="product_total">Total</th>
                                </tr>
                            </thead>
                            <tbody>
							 @if($products)
							
								@foreach($products as $key=>$data) 
								
                                <tr>
                                   <td class="product_remove"><a href="{{ route('cart-delete',$data->id)}}"><i class="fa fa-trash-o"></i></a></td>
                                    <td class="product_thumb"><a href="{{ route('product-detail',$data->product['slug'])}}"><img src="{{ $data->product ? $data->product->photo_url : asset('images/default/default.png') }} " alt=""></a></td>
                                    <td class="product_name"><a href="{{ route('product-detail',$data->product['slug'])}}">{{$data->product['title']}}
									@php
										$size=App\Models\SizeVariant::find($data->size_id);
									@endphp
									@if($data->size_id == NULL)
										{{ $data->product['size']}}
									@else
										{{ $size->weight}}
									@endif
									</a></td>
										
                                    <td class="product-price">Rs {{  number_format($data->price,2) }} </td>
                                    <td class="product_quantity"><label>{{ $data->quantity}} </label> </td>
									@if($data->coupon_discount !=false)
                                    <td class="product_discount"><label>{{ $data->coupon_discount}}</label> </td>
									@else
									<td class="product_discount"><label>N/A</label></td>
									@endif
                                    <td class="product_total">Rs {{ number_format($data->amount,2)}} </td>


                                </tr>
								@endforeach
								@endif

                               
                            </tbody>
                        </table>   
                            </div>  
                                 
                        </div>
                     </div>
                 </div>
                 <!--coupon code area start-->
                <div class="coupon_area">
                    <div class="row">
                        <div class="col-lg-6 col-md-6">
                            <div class="coupon_code left">
                                <h3>Coupon</h3>
                                <div class="coupon_inner">   
									@php
										if($coupon!=null){
									@endphp
										<p>Coupone valid</p>		
									@php
										}else{
									@endphp	
										<p>Enter your coupon code if you have one.</p>
										<form action="{{ route('coupon-store')}}" method="post">@csrf                               
										<input placeholder="Coupon code" name="code" type="text">
										<button type="submit">Apply coupon</button>
										</form> 
									@php
										}
									@endphp
                                                                   
								</div>    
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                            <div class="coupon_code right">
                                <h3>Cart Totals</h3>
                                <div class="coupon_inner">
									<div class="cart_subtotal">
                                       <p>Subtotal</p>
                                       <p class="cart_amount">Rs {{number_format($cart_total,2)}}</p>
									</div>
									@if($coupon)
									<div class="cart_subtotal">
                                       <p>Coupon</p>
                                       <p class="cart_amount">Rs {{ $coupon['total_value']}}</p>
									</div>
									<div class="cart_subtotal">
                                       <p>Total</p>
                                       <p class="cart_amount">Rs {{number_format($cart_total-$coupon['total_value'],2)}}</p>
									</div>
									@else
									<div class="cart_subtotal">
                                       <p>Total</p>
                                       <p class="cart_amount">Rs {{number_format($cart_total,2)}}</p>
									</div>
									@endif
                                   <div class="checkout_btn">
                                       <a href="{{route('checkout')}}">Proceed to Checkout</a>
                                   </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--coupon code area end-->
           
        </div>     
    </div>
	@else
	<div class="container">
        <div class="row">
            <div class="col-12">
				<div class="checkout-empty">
					<p>Your Cart is Empty!!</p>
				</div> 
			</div> 
        </div>       
    </div>
	@endif
     <!--shopping cart area end -->
 @endsection