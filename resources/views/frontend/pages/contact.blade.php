@extends('frontend.layout.master')

@section('content')
 <div class="breadcrumbs_area">
        <div class="container">   
            <div class="row">
                <div class="col-12">
                    <div class="breadcrumb_content">
                       <h3>{{ $data->breadcrum ?? '' }}</h3>
                        <ul>
                            <li><a href="{{ url('/')}}">home</a></li>
                            <li>{{ $data->breadcrum ?? '' }}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>         
    </div>
    <!--breadcrumbs area end-->
    
    <!--contact map start-->
	
	
	 <!--
    <div class="contact_map mt-70">
       <div class="map-area">
          <div id="googleMap"></div>
       </div>
    </div> 
	-->
    <!--contact map end-->
    
    <!--contact area start-->
    <div class="contact_area mt-70">
        <div class="container">   
            <div class="row">
                <div class="col-lg-6 col-md-6">
                   <div class="contact_message content">
                        <h3>contact us</h3>    
                         
                        <ul>
                            <li><i class="fa fa-fax"></i>  Address :AMF ENTERPRISES, {{ $data->address}}</li>
                            <li><i class="fa fa-envelope-o"></i> <a href="mailto:{{ $data->email}}">{{ $data->email}}</a></li>
                            <li><i class="fa fa-phone"></i><a href="tel:{{ $data->phone}}">{{ $data->phone}}</a>  </li>
                        </ul>             
                    </div> 
                </div>
                <div class="col-lg-6 col-md-6">
                   <div class="contact_message form">
									   @if ($errors->any())
											<div class="alert alert-danger">
												<ul>
													@foreach ($errors->all() as $error)
														<li>{{ $error }}</li>
													@endforeach
												</ul>
											</div>
										@endif
                        {{-- <h3>Tell us your project</h3>    --}}
                        <form id="contactForm" method="POST"  action="{{ route('contact.store')}}" enctype="multipart/form-data">
						@csrf
                            <p>  
							<input type="hidden" name="breadcrum_id" <?php if($id){ ?> value="{{ $id}} <?php }else{?> value="null"<?php } ?> ">
                               <label> Your Name <span>*</span></label>
                                <input name="name" onkeypress="return /[a-z]/i.test(event.key)" placeholder="Name *" type="text" required> 
                            </p>
                            <p>       
                               <label>  Your Email <span>*</span></label>
                                <input name="email" placeholder="Email *" type="email" required>
                            </p><p>       
                               <label>  Your Phone No<span>*</span></label>
                                <input name="phone" placeholder="Phone No. *" onkeypress="return /[0-9]/i.test(event.key)"type="text" required>
                            </p>
                            <p>          
                               <label>  Subject</label>
                                <input name="subject" onkeypress="return /[a-z]/i.test(event.key)" placeholder="Subject *" type="text" required>
                            </p>
							<p>          
                               <label>  Upload Prescription</label>
                                <input name="prescription"  type="file">
                            </p>    
                            <div class="contact_textarea">
                                <label>  Your Message</label>
                                <textarea placeholder="Message " name="message"  class="form-control2" ></textarea>     
                            </div>   
                            <button type="submit"> Send</button>  
                            
                        </form> 

                    </div> 
                </div>
            </div>
        </div>    
    </div>

    <!--contact area end-->

   @endsection