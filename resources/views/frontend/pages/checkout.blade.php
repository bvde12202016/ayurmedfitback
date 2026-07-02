@extends('frontend.layout.master')

<style>
.ship{
	display:none;
}
</style>
@section('content')
	@php
		$coupon_details= Session::get('coupon');
		
	@endphp	
    <!--breadcrumbs area start-->
    <div class="breadcrumbs_area">
        <div class="container">   
            <div class="row">
                <div class="col-12">
                    <div class="breadcrumb_content">
                       <h3>Checkout</h3>
                        <ul>
                            <li><a href="{{ url('/')}}">home</a></li>
                            <li>Checkout</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>         
    </div>
	
    <!--breadcrumbs area end-->
    @if($cart_total)
    <!--Checkout page section-->
    <div class="Checkout_section">
       <div class="container">
           
            <div class="checkout_form">
				<form  id="checkout_form" method="POST" action="#" validate>
						@csrf
					<div class="row">
						<div class="col-lg-6 col-md-6">
                        
                            <h3>Billing Details</h3>
                            <div class="row">

                                <div class="col-lg-6 mb-20">
                                    <label>First Name <span>*</span></label>
                                    <input onkeypress="return /[a-z]/i.test(event.key)" type="text" name="first_name"  required @if($user!=NULL) value="{{ $user->first_name}}" @endif>    
                                </div>
                                <div class="col-lg-6 mb-20">
                                    <label>Last Name  <span>*</span></label>
                                    <input onkeypress="return /[a-z]/i.test(event.key)" type="text"  name="last_name" required @if($user!=NULL) value="{{ $user->last_name}}" @endif > 
                                </div>
                                
                                <div class="col-12 mb-20">
                                    <label for="country">country <span>*</span></label>
									<input type="text" name="country" value="India" readonly>
									
                                    
                                </div>
								
								@php
									$shippings=DB::table('shippings')->get();
								@endphp
									
									
								<div class="col-12 mb-20">
                                    <label>State  <span>*</span></label>
									 <select class="select_option" name="state" id="state" required> 
                                        <option value="">Select Your State</option>
                                              @foreach($shippings as $shipping)
											  <option value="{{ $shipping->id}}" >{{ $shipping->type}}</option>
											@endforeach	

                                    </select>
                                    
									@error('state')
                                        <span class='text-danger'>{{$message}}</span>
                                    @enderror											
                                </div>
								
                                <div class="col-12 mb-20">
                                    <label>Street address  <span>*</span></label>
                                    <input placeholder="House number and street name"  name="address1" type="text" required  @if($user!=NULL) value="{{ $user->address_1}}" @endif> 
								@error('address1')
									<span class='text-danger'>{{$message}}</span>
								@enderror									
                                </div>
                                <div class="col-lg-6 mb-20">
                                    <label>Zip Code <span>*</span></label>
                                    <input onkeypress="return /[0-9]/i.test(event.key)"  type="text" name="post_code" id="pincode" required @if($user!=NULL) value="{{ $user->pin_code}}" @endif>
									<input type="hidden" id="enteredpin" value="0">
									@error('post_code')
										<span class='text-danger'>{{$message}}</span>
									@enderror									
                                </div>
								<div class="col-lg-6 mb-20">
                                    <label for="city">City<span>*</span></label>
                                    <input  type="text" name="city" id="city"  required @if($user!=NULL) value="{{ $user->city}}" @endif>
									
									@error('city')
										<span class='text-danger'>{{$message}}</span>
									@enderror									
                                </div>
                                 
                                  
                                <div class="col-lg-6 mb-20">
                                    <label>Phone<span>*</span></label>
                                    <input onkeypress="return /[0-9]/i.test(event.key)" type="text" name="phone" required @if($user!=NULL) value="{{ $user->phone_no}}" @endif > 
                                </div> 
                                 <div class="col-lg-6 mb-20">
                                    <label> Email Address   <span>*</span></label>
                                      <input type="email" name="email" required @if($user!=NULL) value="{{ $user->email}}" @endif> 
                                </div> 
                                   	    	    	    	    	    	    
                            </div>
                           
                    </div>
                    <div class="col-lg-6 col-md-6">
                       
                            <h3>Your order</h3> 
                            <div class="order_table table-responsive">
                                <table>
                                    <thead>
                                        <tr>
                                            <th>Product</th>
                                            <th>Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
									@if($products)
									@php
									$weight=0.0;
									@endphp
										@foreach($products as $key=>$data) 
                                        <tr>
                                            <td> {{ $data->product['title']}}(
													@php
														
														$size=App\Models\SizeVariant::find($data->size_id);
													@endphp
													@if($data->size_id == NULL)
														{{ $data->product['size']}}
														@php
															if($data->product['weight']!=0 || $data->product['weight']!=null){
															$weight=$weight+($data->product['weight']*$data->quantity);
															}
														@endphp
													@else
														{{ $size->size}}
														@php
															if($size->weight!=0 || $size->weight!=null){
																$weight=$weight+($size->weight*$data->quantity);
															}
														@endphp
													@endif) <strong> × {{ $data->quantity}}</strong></td>
                                            <td> Rs {{ number_format($data->amount*$data->quantity,2)}}</td>
                                        </tr>
										@endforeach
										<input type="hidden" value="<?php echo $weight; ?>" name="cart_weight" id="cart_weight">
									@endif
                                        
                                    </tbody>
									
									
                                    <tfoot>
                                        <tr>
                                            <th>Cart Subtotal</th>
                                            <td class="order_subtotal" data-price="{{Helper::totalCartPrice()}}">Rs {{number_format($cart_total,2)}}</td>
                                        </tr>
										<tr class="ship">
                                            <th>Shipping</th>
											<input type="hidden" id="shipping" value="">
                                            <td><strong class="shipping">0</strong></td>
                                        </tr>
									
										 @if($coupon!=null)
                                        <tr>
                                            <th>Coupon</th>
                                            <td class="coupon_price" data-price="{{ $coupon['total_value']}}" >Rs {{ $coupon['total_value']}}</td>
                                        </tr>
										<input type="hidden" name="total_amount" id="total_amount" value="{{number_format($cart_total-$coupon['total_value'],2)}}">
                                        <tr class="order_total">
                                            <th>Order Total</th>
											<input type="hidden" id="no-shipping" value="{{number_format($cart_total-$coupon['total_value'],2)}}">
                                            <td><strong class="order_total_price">Rs {{number_format($cart_total-$coupon['total_value'],2)}}</strong></td>
                                        </tr>
										@else
										 <input type="hidden" name="total_amount" id="total_amount" value="{{number_format($cart_total,2)}}">
										<tr class="order_total">
                                            <th>Order Total</th>
											<input type="hidden" id="no-shipping" value="{{number_format($cart_total,2)}}">
                                            <td><strong class="order_total_price">Rs {{number_format($cart_total,2)}}</strong></td>
                                        </tr>
										
										@endif
                                    </tfoot>
									
									
                                </table>     
                            </div>
							
							<div class="form-group">
                                <div class="form-check-inline">
									<input required type="checkbox" name="terms" id="terms" placeholder="Email address *">
									<label class="checkout-radio" for="terms">By Checking this box you agree to our <a class="privacy" href="https://ayurmedfit.com/information/terms-an-d-conditions" target="_blank"> Terms and Conditions </a>and <a class="privacy" target="_blank" href="https://ayurmedfit.com/information/privacy-policy">Privacy Policy</a>.</label>
                                        
								</div>
							</div>
							
							@if($cart_total<1000)
	<div class="shop_more_alert">
        <div class="container">   
            <div class="row">
                <div class="col-12">
                    <div class="shop_more">
                       <span>Shop for Rs {{ 1000-$cart_total }} More for Free Shipping</span>
                    </div>
                </div>
            </div>
        </div>         
    </div>
	@endif
                            <div class="payment_method">
                                <div class="order_button">
                                    <button  type="submit" class="razor_pay_btn">Pay Now</button> 
                                </div>    
                            </div> 
						</div>
					</div> 
				</form> 
            </div> 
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
    <!--Checkout page section end-->
	
<script>
	
	$(document).ready(function(){
		$("#state").on("change", function() {
			
			var state=$('#state').val();
			var cart_weight=$('#cart_weight').val();
			$.ajax({
					headers: {
						'X-CSRF-TOKEN': '{{ csrf_token() }}'
					},
					type: "POST",
					url:"{{ url('/shipping-cost') }}",
					data : {"_token": "{{ csrf_token() }}","state" : state , "cart_weight" : cart_weight},
					dataType: 'json',
					
			}).done(function( data ) {
				if(data == 0 || data == null){
					$(".ship").css({"display":"none"});
					alert("YOU'R SHIPPING IS FREE!!");
				}else{
					var no_shipping=parseInt($("#no-shipping").val());
					var total = parseInt(no_shipping+data);
					$(".ship").css({"display":"contents"});
					$('strong.shipping').text("Rs "+data),
					$('strong.order_total_price').text("Rs "+total)
				}
			});
		});
		
	});
	
	$(document).ready(function() {
		$('.razor_pay_btn').click(function(e) {
			e.preventDefault();
			var c = $("#checkout_form");
			c.validate({
				rules: {
					first_name: {required: true,minlength: 3},
					last_name: 	{required: true,minlength: 3},
					email: 		{required: true,email: true},
					address1: 	{required: true,minlength: 10},
					post_code: 	{required: true,maxlength: 6,minlength: 6},
					phone:		{required: true,minlength: 10},
					city: 		{required: true},
					state: 		{required: true},
					terms: 		{required: true},
				},
				messages: {
					first_name: {required: 'This Field is Required',minlength: 'Min Length should be 3'},
					last_name: 	{required: 'This Field is Required',minlength: 'Min Length should be 3'},
					email: 		{required: 'This Field is Required',email: 'Enter a valid Email'},
					state: 		{required: 'This Field is Required'},
					address1: 	{required: 'This Field is Required',minlength: 'Min Length Should be 10'},
					post_code: 	{required: 'This Field is Required',minlength: ' Length should be 6',maxlength: ' Length should be 6'},
					phone: 		{required: 'This Field is Required',minlength: 'Min Length should be 10',maxlength: 'Min Length should be 10'},
					city: 		{required: 'This Field is Required'},
					terms: 		{required: 'You need to Agree to the Terms and condition to buy this product'},
				},
				errorPlacement: function(error, element) {
					console.log(error);
					error.insertBefore(element);
				}
			});
			if (c.valid() == true) {
				var data = {
                "_token": "{{ csrf_token() }}",
                'first_name': $('input[name="first_name"]').val(),
                'last_name': $('input[name="last_name"]').val(),
                'email': $('input[name="email"]').val(),
                'post_code': $('input[name="post_code"]').val(),
                'address1': $('input[name="address1"]').val(),
                'city': $('input[name="city"]').val(),
                'state': $('select[name="state"]').val(),
                'coupon': $('input[name="coupon"]').val(),
                'phone': $('input[name="phone"]').val(),

				};
				$.ajax({
					type: 'POST',
					url: '/confirm-razorpay',
					data: data,
					success: function(response) {
						console.log(response);
						
                    if (response.status_code == "no_data_in_cart") {
                        alert("No data Found");
                    } else {
                        var options = {
                            "key": response.key, // Enter the Key ID generated from the Dashboard
                            "amount": (response.total_amount * 100),
                            "name": "AyurmedFit",
                            "description": "Thank You For Purchasing",
                            "image": "http://ayurmedfit.com/images/settings/ayurmedfit-logo.png ",
                            "handler": function(razorpay_response) {
                                
                                jQuery.ajax({

                                    type: 'POST',
                                    url: '/place-order',
                                    
                                    data: {
                                        '_token': "{{ csrf_token() }}",
                                        'razorpay_payment_id': razorpay_response.razorpay_payment_id,
                                        'first_name': response.first_name,
                                        'last_name': response.last_name,
                                        'email': response.email,
                                        'post_code': response.post_code,
                                        'address1': response.address1,
                                        'city': response.city,
                                        'country': 'India',
                                        'state': response.state,
                                        'coupon': response.coupon,
                                        'discounted_amount': response.discounted_amount,
                                        'shipping_amount': response.shipping_amount,
                                        'shipping_id': response.state,
                                        'quantity': response.quantity,
                                        'sub_total': response.sub_total,
                                        'total_amount': response.total_amount,
                                        'phone': response.phone,
                                        'payment_method': response.payment_method,
                                        'length': response.length,
                                        'height': response.height,
                                        'weight': response.weight,
                                        'width': response.width,
                                        'payment_status': response.payment_status,
                                    },

                                    success: function(reply) {
                                        alert("Thank You For Shopping");
										window.location = '{{ url("/")}}';
                                    }
                                });

                            },
                            "prefill": {
                                "name": response.first_name + response.last_name,
                                "email": response.email,
                                "contact": response.phone,
                            },
                            "theme": {
                                "color": "#49c73e"
                            }
                        };
                        var rzp1 = new Razorpay(options);

                        rzp1.open();
                        e.preventDefault();
							
						}
						
					}
				});
			}
		});
	});
	
	
</script>
	
	
    
 @endsection
 
 