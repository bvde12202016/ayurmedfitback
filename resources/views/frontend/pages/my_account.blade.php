@extends('frontend.layout.master')
@section('content')

<!--breadcrumbs area start-->
    <div class="breadcrumbs_area">
        <div class="container">   
            <div class="row">
                <div class="col-12">
                    <div class="breadcrumb_content">
                       <h3>My Account</h3>
                        <ul>
                            <li><a href="index.html">home</a></li>
                            <li>My account</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>         
    </div>
    <!--breadcrumbs area end-->


    <!-- my account start  -->
    <section class="main_content_area">
        <div class="container">   
            <div class="account_dashboard">
                <div class="row">
                    <div class="col-sm-12 col-md-3 col-lg-3">
                        <!-- Nav tabs -->
                        <div class="dashboard_tab_button">
                            <ul role="tablist" class="nav flex-column dashboard-list" id="nav-tab">
							{{--  <li><a href="#dashboard" data-toggle="tab" class="nav-link active">Dashboard</a></li> --}}
                                <li> <a href="#orders" data-toggle="tab" class="nav-link active">Orders</a></li>
                               
                               <li><a href="#address" data-toggle="tab" class="nav-link">Address</a></li> 
                                <!--<li><a href="#account-details" data-toggle="tab" class="nav-link">Account details</a></li>-->
                               <!-- <li><a href="" class="nav-link">logout</a></li> -->
                            </ul>
                        </div>    
                    </div>
                    <div class="col-sm-12 col-md-9 col-lg-9">
                        <!-- Tab panes -->
                        <div class="tab-content dashboard_content">
						{{--  <div class="tab-pane fade show active" id="dashboard">
                                <h3>Dashboard </h3>
                                <p>From your account dashboard. you can easily check &amp; view your <a href="#">recent orders</a>, manage your <a href="#">shipping and billing addresses .</a> </p>
						</div> --}}
                            <div class="tab-pane fade show active" id="orders">
                                <h3>Orders</h3>
                                <div class="table-responsive">
								@if(count($orders)>0)
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>Order No.</th>
                                                <th>Date</th>
                                                <th>Status</th>
                                                <th>Total</th>
                                                <th>Actions</th>	 	 	 	
                                            </tr>
                                        </thead>
                                        <tbody>
										@foreach($orders as $order)  
										@php
											$shipping_charge=DB::table('shippings')->where('id',$order->shipping_id)->pluck('price');
										@endphp  
                                            <tr>
                                                <td>{{$order->order_number}}</td>
                                                <td>{{$order->updated_at->format('M d, Y')}}</td>
                                                <td><span class="success">{{ $order->status}}</span></td>
                                                <td>Rs {{$order->total_amount}} </td>
                                                <td><a  class="view" href="#">Download Bill</a></td>
                                            </tr>
											
										@endforeach
                                            
                                        </tbody>
                                    </table>
									@else
								  <h6 class="text-center">No orders found!!! Please order some products</h6>
								@endif
                                </div>
                            </div>
                            <!-- <div class="tab-pane fade" id="downloads">
                                <h3>Downloads</h3>
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>Product</th>
                                                <th>Downloads</th>
                                                <th>Expires</th>
                                                <th>Download</th>	 	 	 	
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>Shopnovilla - Free Real Estate PSD Template</td>
                                                <td>May 10, 2018</td>
                                                <td><span class="danger">Expired</span></td>
                                                <td><a href="#" class="view">Click Here To Download Your File</a></td>
                                            </tr>
                                            <tr>
                                                <td>Organic - ecommerce html template</td>
                                                <td>Sep 11, 2018</td>
                                                <td>Never</td>
                                                <td><a href="#" class="view">Click Here To Download Your File</a></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div> -->
                           <div class="tab-pane" id="address">
                               <p>The following addresses will be used on the checkout page by default.</p>
                                <h4 class="billing-address">Billing address</h4>
								@if($user==null)
									<a type="button"  data-tippy-placement="top" data-tippy-arrow="true" data-tippy-inertia="true" data-bs-toggle="modal" data-bs-target="#myModal" class="view">Create Your Billing Address</a>
								@elseif($user!=NULL)
									<a type="button" data-tippy-placement="top" data-tippy-arrow="true" data-tippy-inertia="true" data-bs-toggle="modal" data-bs-target="#myModal" class="view">Edit</a>
								 <p><strong>{{ $user->first_name}} {{ $user->last_name}}</strong></p>
								 @php
									$state=DB::table('shippings')->find($user->state);
								@endphp
                                <address>
								{{ $user->address_1}},<br>
								{{ $user->city}},<br>
								{{ $state->type}},<br>
								{{ $user->pin_code}},<br>
								{{ $user->phone_no}},<br>
								
                                
                                </address>
                                 <p>India</p>  
								@endif
                                 
                            </div>
                            </div>
                    </div>
                </div>
            </div>  
        </div>        	
    </section>			
    <!-- my account end   --> 

<!-- modal area start-->
    <div class="modal " id="modal_box" tabindex="-1" role="dialog"  >
        <div class="modal-dialog modal-dialog-centered modal-md" role="document">
            <div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="exampleModalLabel"></h5>
        
					<button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
					<span aria-hidden="true"><i class="icon-x"></i></span>
					</button>
				</div>
                <div class="modal_body">
				<table class="table table-bordered">
					<tr>
						<th>S.No.</th>
						<th>Product Name</th>
						<th>Quantity</th>
						<th>Price</th>
						<th>Total</th>
					</tr>
					<tbody id="this">
					</tbody>
				</table>
				
                </div>    
            </div>
        </div>
    </div>
    <!-- modal area end-->
	<!-- modal area start-->
    <div class="modal " id="modal_box_track" tabindex="-1" role="dialog"  >
        <div class="modal-dialog modal-dialog-centered modal-md" role="document">
            <div class="modal-content">
				
					
        
					<button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
					<span aria-hidden="true"><i class="icon-x"></i></span>
					</button>
				
                <div class="modal_body">
					<div id="track_body">
					
					
					</div>    
                </div>    
            </div>
        </div>
    </div>
	
	
	<div class="modal " id="myModal" tabindex="-1" role="dialog"  >
        <div class="modal-dialog modal-dialog-centered modal-md" role="document">
            <div class="modal-content">
				
					
        
					<button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
					<span aria-hidden="true"><i class="icon-x"></i></span>
					</button>
				
                <div class="modal_body">
					 <div class="col-lg-12 col-md-12">
					
                        <form  method="POST" action="{{route('user.address.save')}}">
					
						@csrf
                            <h3>Billing Details</h3>
                            <div class="row">

                                <div class="col-lg-6 mb-20 form-group" class="form-group">
                                    <label>First Name <span>*</span></label>
                                    <input onkeypress="return /[a-z]/i.test(event.key)" class="form-control" name="first_name"   required @if($user!=NULL) value="{{ $user->first_name}}" @endif type="text" >    
                                </div>
                                <div class="col-lg-6 mb-20 form-group" >
                                    <label>Last Name  <span>*</span></label>
                                    <input onkeypress="return /[a-z]/i.test(event.key)" type="text" class="form-control" name="last_name" required @if($user!=NULL) value="{{ $user->last_name}}" @endif  > 
                                </div>
                                
                                <div class="col-12 mb-20 form-group">
                                    <label for="country">country <span>*</span></label>
                                    <select class="form-control" name="country"  id="country"> 
                                        <option value="India" selected>India</option>      
                                        

                                    </select>
                                </div>
								
								@php
									$shippings=DB::table('shippings')->get();
								@endphp
									
									
								<div class="col-12 mb-20 form-group">
                                    <label>State  <span>*</span></label>
									 <select class="form-control" name="state" class="form-control"> 
                                        <option value="">Select Your State</option>
                                              @foreach($shippings as $shipping)
											  <option value="{{ $shipping->id}}" @if($user!=NULL) {{ $user->state == $shipping->id ? 'selected' : ''}} @endif >{{ $shipping->type}}</option>
											@endforeach	

                                    </select>
                                    
									@error('state')
                                        <span class='text-danger'>{{$message}}</span>
                                    @enderror											
                                </div>
								
                                <div class="col-12 mb-20 form-group">
                                    <label>Street address  <span>*</span></label>
                                    <input placeholder="House number and street name"   class="form-control"  name="address1" type="text" required @if($user!=NULL) value="{{ $user->address_1}}" @endif> 
								@error('address1')
									<span class='text-danger'>{{$message}}</span>
								@enderror									
                                </div>
                                <div class="col-lg-6 mb-20 form-group">
                                    <label>Zip Code <span>*</span></label>
                                    <input onkeypress="return /[0-9]/i.test(event.key)" type="text" class="form-control" name="post_code"  required @if($user!=NULL) value="{{ $user->pin_code}}" @endif  >
									
									@error('post_code')
										<span class='text-danger'>{{$message}}</span>
									@enderror									
                                </div>
								<div class="col-lg-6 mb-20 form-group">
                                    <label for="city">City<span>*</span></label>
                                    <input  type="text" name="city" class="form-control" required  @if($user!=NULL) value="{{ $user->city}}" @endif >
									
									@error('city')
										<span class='text-danger'>{{$message}}</span>
									@enderror									
                                </div>
                                 
                                  
                                <div class="col-lg-6 mb-20 form-group">
                                    <label>Phone<span>*</span></label>
                                    <input onkeypress="return /[0-9]/i.test(event.key)" class="form-control"   type="text" name="phone" required @if($user!=NULL) value="{{ $user->phone_no}}" @endif > 
                                </div> 
                                 <div class="col-lg-6 mb-20 form-group">
                                    <label> Email Address   <span>*</span></label>
                                      <input type="email" name="email" class="form-control" required  @if($user!=NULL) value="{{ $user->email}}" @endif > 
                                </div> 
                                   	    	    	    	    	    	    
                            </div>
							  <div >
                                    <button  type="submit">Save</button> 
                                </div>
                           
                    </div>  
                </div>    
            </div>
        </div>
    </div>
    <!-- modal area end-->

	
   @endsection