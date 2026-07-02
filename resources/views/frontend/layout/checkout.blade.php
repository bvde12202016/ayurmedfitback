@extends('frontend.layout.master')
@section('content')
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
    
    <!--Checkout page section-->
    <div class="Checkout_section mt-70">
       <div class="container">
            <div class="row">
               <div class="col-12">
                   
				   {{-- @if(!session()->has('coupon'))
                    <div class="user-actions">
                        <h3> 
                            <i class="fa fa-file-o" aria-hidden="true"></i>
                            Returning customer?
                            <a class="Returning" href="#checkout_coupon" data-bs-toggle="collapse"  aria-expanded="true">Click here to enter your code</a>     

                        </h3>
                         <div id="checkout_coupon" class="collapse" data-parent="#accordion">
                            <div class="checkout_info coupon_info">
                                <form action="{{ route('coupon-store')}}" method="POST">
                                    <input placeholder="Coupon code" name="code" type="text">
                                    <button type="submit">Apply coupon</button>
                                </form>
                            </div>
                        </div>    
                    </div> 
				@endif	 --}}				
               </div>
            </div>
            <div class="checkout_form">
                <div class="row">
                    <div class="col-lg-6 col-md-6">
                        <form  id="checkout_form" method="POST" action="#" validate>
						@csrf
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
                                    <select class="select_option" name="country" id="country"> 
                                        <option value="India" selected>India</option>      
                                        

                                    </select>
                                </div>
								
								@php
									$shippings=DB::table('shippings')->get();
								@endphp
									
									
								<div class="col-12 mb-20">
                                    <label>State  <span>*</span></label>
									 <select class="select_option" name="state" id="state" required> 
                                        <option value="">Select Your State</option>
                                              @foreach($shippings as $shipping)
											  <option value="{{ $shipping->id}}" @if($user!=NULL) {{ $user->state == $shipping->id ? 'selected' : ''}} @endif>{{ $shipping->type}}</option>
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
									@if(Helper::getAllProductFromCart())
										@foreach(Helper::getAllProductFromCart() as $key=>$data) 
                                        <tr>
                                            <td> {{ $data->product['title']}}(@php
										$size=App\Models\SizeVariant::find($data->size_id);
									@endphp
									@if($data->size_id == NULL)
														{{ $data->product['size']}}
													@else
														
														{{ $size->weight}}
													@endif) <strong> × {{ $data->quantity}}</strong></td>
                                            <td> Rs {{ number_format($data->amount,2)}}</td>
                                        </tr>
										@endforeach
									@endif
                                        
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th>Cart Subtotal</th>
                                            <td class="order_subtotal" data-price="{{Helper::totalCartPrice()}}">Rs {{number_format(Helper::totalCartPrice(),2)}}</td>
                                        </tr>
										 @if(session()->has('coupon'))
                                        <tr>
                                            <th>Coupon</th>
                                            <td class="coupon_price" data-price="{{session('coupon')['value']}}" >Rs {{number_format(Session::get('coupon')['value'],2)}}</td>
                                        </tr>
										@endif
										@php
                                                $total_amount=Helper::totalCartPrice();
                                                if(session('coupon')){
                                                    $total_amount=$total_amount-session('coupon')['value'];
                                                }
                                        @endphp
										<tr>
                                            <th>Shipping</th>
                                            <td><strong class="shipping">Select your state to calulate shipping</strong></td>
                                        </tr>
										@if(session('coupon'))
											<input type="hidden" name="total_amount" id="total_amount" value="{{ $total_amount}}">
                                        <tr class="order_total">
                                            <th>Order Total</th>
                                            <td><strong class="order_total_price">Rs {{number_format($total_amount,2)}}</strong></td>
                                        </tr>
										 @else
											 <input type="hidden" name="total_amount" id="total_amount" value="{{ $total_amount}}">
											 <tr class="order_total">
                                            <th>Order Total</th>
                                            <td><strong class="order_total_price">Rs {{number_format($total_amount,2)}}</strong></td>
                                        </tr>
										@endif
                                    </tfoot>
                                </table>     
                            </div>
                            <div class="payment_method">
                                
                               <div class="panel-default">
                                   
									<input id="payment_defult" name="payment_method"  type="hidden" value="razorpay" data-target="createp_account"  checked>
                                     <a href="#collapsedefult" data-bs-toggle="collapse" aria-controls="collapsedefult">Razor Pay <img src="assets/img/icon/papyel.png" alt=""></a>   
                                    <div id="collapsedefult" class="collapse one" data-parent="#accordion">
                                        <div class="card-body1">
                                           <p>Pay via Razor Pay; you can pay with your credit card if you don’t have a Razor Pay account.</p> 
                                        </div>
                                    </div>
                                </div>
                                <div class="order_button">
                                    <button  type="submit" class="razor_pay_btn">Pay Now</button> 
                                </div>    
                            </div> 
                        </form>         
                    </div>
                </div> 
            </div> 
        </div>       
    </div>
    <!--Checkout page section end-->
	
	
    
 @endsection
 
 