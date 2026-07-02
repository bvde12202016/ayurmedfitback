@extends('front.layout.master')
@section('content')
<div class="text">
	<div class="container-fluid">
		<div class="row">
            <div class="mv_page_heading hf">
				<h3>Contact Us</h3>
				
			</div>
		</div>
    
      
	</div>
</div>
  <div class="mv_lightgray_wrapper mv_lightgray_contact" data-scroll-index='6'>
		<div class="container">
			<div class="row">
				<div class="col-lg-8 col-md-8 col-sm-12 col-xs-12 col-lg-offset-2 col-md-offset-2">
					<div class="mv_page_heading">
						<span><img src="" alt="" class="img-responsive"></span>
						
						<center><p>Contact Person</p></center>
                         <center><p><b>{{ $setting->contact_person_1}}</b></p></center>
                         <center><p><b>{{ $setting->contact_person_2}}</b></p></center>
                         <center><p><b>{{ $setting->contact_person_3}}</b></p></center>
                         <center><p><b>ADDRESS:-{{ $setting->address}}</b></p></center>
                         <center><p>Email:-{{ $setting->email}}</p></center>
                         <center><p>Contact Info-{{ $setting->phone_no}}</p></center>


					</div>
				</div>
			</div>
			<div class="contact_bg">
				<div class="row">
					<div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
						<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d403480.2587263885!2d144.68319493132654!3d-37.80902959750632!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6ad653cf1e4d6ee9%3A0xd8ef73d603f0ea5d!2sMoversnPackers!5e0!3m2!1sen!2sau!4v1554017127160!5m2!1sen!2sau" width="550" height="600" frameborder="0" style="border:0" allowfullscreen=""></iframe>
					</div>
					<div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
						<div class="mv_contact_form_div">
							<h3>get in touch</h3>
							<form action="{{ route('message')}}" method="POST">
								@csrf
								<div class="mv_contactform">
									<div class="form-group">
										<input type="text" id="ur_name" name="name" class="form-control require" placeholder="Enter Your Name" />
									</div>
									<div class="form-group">
										<input type="text" name="email" id="ur_mail" class="form-control require" placeholder="Enter Your Email" data-valid="email" data-error="Email should be valid." />
									</div>
									<div class="form-group">
										<input type="text" name="subject" id="sub" class="form-control require" placeholder="Enter Your Subject" />
									</div>
									<div class="form-group">
										<textarea class="form-control require" name="message" id="msg" placeholder="Messagee" rows="12"></textarea>
									</div>
									<div class="mv_contact_btndiv">
										<button class="mv_btn submitForm" id="" type="submit" form-type="contact">Submit</button>
										<p class="response"></p>
									</div>
								</div>
							</form>
						</div>	
					</div>
				</div>
			</div>
		</div>
	</div>
	
	@endsection