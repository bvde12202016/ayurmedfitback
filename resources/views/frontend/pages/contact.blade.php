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
                        {{-- <h3>Tell us your project</h3>    --}}
                        <form id="contactForm" method="POST"  action="{{ route('contact.store')}}" enctype="multipart/form-data">
						@csrf
                            <p>  
							<input type="hidden" name="breadcrum_id" <?php if($id){ ?> value="{{ $id}} <?php }else{?> value="null"<?php } ?> ">
                               <label> Your Name <span>*</span></label>
                                <input name="name" id="contact_name" onkeypress="return /[a-zA-Z\s]/i.test(event.key)" placeholder="Name *" type="text" value="{{ old('name') }}" class="@error('name') is-invalid @enderror" required> 
                                @error('name')
                                    <span class="text-danger error-message">{{ $message }}</span>
                                @enderror
                            </p>
                            <p>       
                               <label>  Your Email <span>*</span></label>
                                <input name="email" id="contact_email" placeholder="Email *" type="email" value="{{ old('email') }}" class="@error('email') is-invalid @enderror" required>
                                @error('email')
                                    <span class="text-danger error-message">{{ $message }}</span>
                                @enderror
                            </p><p>       
                               <label>  Your Phone No<span>*</span></label>
                                <input name="phone" id="contact_phone" placeholder="Phone No. *" onkeypress="return /[0-9]/i.test(event.key)" type="text" value="{{ old('phone') }}" class="@error('phone') is-invalid @enderror" required>
                                @error('phone')
                                    <span class="text-danger error-message">{{ $message }}</span>
                                @enderror
                            </p>
                            <p>          
                               <label>  Subject <span>*</span></label>
                                <input name="subject" id="contact_subject" placeholder="Subject *" type="text" value="{{ old('subject') }}" class="@error('subject') is-invalid @enderror" required>
                                @error('subject')
                                    <span class="text-danger error-message">{{ $message }}</span>
                                @enderror
                            </p>
							<p>          
                               <label>  Upload Prescription <span>(Max: 5 MB)</span> </label>
                                <input name="prescription" id="contact_prescription" type="file" class="@error('prescription') is-invalid @enderror">
                                @error('prescription')
                                    <span class="text-danger error-message">{{ $message }}</span>
                                @enderror
                            </p>    
                            <div class="contact_textarea">
                                <label>  Your Message <span>*</span></label>
                                <textarea placeholder="Message *" name="message" id="contact_message" class="form-control2 @error('message') is-invalid @enderror" required>{{ old('message') }}</textarea>     
                                @error('message')
                                    <span class="text-danger error-message">{{ $message }}</span>
                                @enderror
                            </div>   
                            <button type="submit"> Send</button>  
                            
                        </form> 

                    </div> 
                </div>
            </div>
        </div>    
    </div>

    <!--contact area end-->

    <style>
        .error-message {
            display: block;
            color: #dc3545;
            font-size: 13px;
            margin-top: 5px;
            font-weight: 500;
        }
        input.is-invalid, textarea.is-invalid {
            border: 1px solid #dc3545 !important;
            background-color: #fff8f8 !important;
        }
        input.is-valid, textarea.is-valid {
            border: 1px solid #28a745 !important;
            background-color: #f8fff9 !important;
        }
    </style>

    <script>
        $(document).ready(function () {
            // Custom method for prescription file validation
            $.validator.addMethod("prescriptionFile", function(value, element) {
                if (element.files.length === 0) {
                    return true; // Optional field
                }
                var file = element.files[0];
                var extension = file.name.split('.').pop().toLowerCase();
                var allowedExtensions = ['jpg', 'jpeg', 'png', 'pdf'];
                var rejectedExtensions = ['php', 'phtml', 'php3', 'php4', 'php5', 'phar', 'exe', 'js', 'sh', 'bat'];
                
                // Validate allowed extensions
                if ($.inArray(extension, allowedExtensions) === -1) {
                    return false;
                }
                // Check rejected executable extensions explicitly
                if ($.inArray(extension, rejectedExtensions) !== -1) {
                    return false;
                }
                return true;
            }, "Only JPG, JPEG, PNG, or PDF files are allowed.");

            // Custom method for file size limit validation (5 MB)
            $.validator.addMethod("fileSizeLimit", function(value, element, param) {
                if (element.files.length === 0) {
                    return true; // Optional field
                }
                var file = element.files[0];
                return file.size <= param; // param is in bytes
            }, "File size must not exceed 5 MB.");

            // Initialize jQuery Validation on contactForm
            $("#contactForm").validate({
                rules: {
                    name: {
                        required: true,
                        minlength: 2,
                        maxlength: 255
                    },
                    email: {
                        required: true,
                        email: true,
                        maxlength: 255
                    },
                    phone: {
                        required: true,
                        digits: true,
                        minlength: 10,
                        maxlength: 10
                    },
                    subject: {
                        required: true,
                        minlength: 2,
                        maxlength: 255
                    },
                    message: {
                        required: true,
                        minlength: 5
                    },
                    prescription: {
                        prescriptionFile: true,
                        fileSizeLimit: 5242880 // 5 MB in bytes
                    }
                },
                messages: {
                    name: {
                        required: "Please enter your name.",
                        minlength: "Your name must consist of at least 2 characters.",
                        maxlength: "Your name cannot exceed 255 characters."
                    },
                    email: {
                        required: "Please enter your email address.",
                        email: "Please enter a valid email address.",
                        maxlength: "Your email cannot exceed 255 characters."
                    },
                    phone: {
                        required: "Please enter your phone number.",
                        digits: "Please enter only digits.",
                        minlength: "Your phone number must be exactly 10 digits.",
                        maxlength: "Your phone number must be exactly 10 digits."
                    },
                    subject: {
                        required: "Please enter a subject.",
                        minlength: "Subject must consist of at least 2 characters.",
                        maxlength: "Subject cannot exceed 255 characters."
                    },
                    message: {
                        required: "Please enter your message.",
                        minlength: "Your message must be at least 5 characters long."
                    }
                },
                errorElement: "span",
                errorClass: "text-danger error-message",
                highlight: function (element, errorClass, validClass) {
                    $(element).addClass("is-invalid").removeClass("is-valid");
                },
                unhighlight: function (element, errorClass, validClass) {
                    $(element).removeClass("is-invalid").addClass("is-valid");
                },
                errorPlacement: function (error, element) {
                    if (element.parent().is("p") || element.parent().hasClass("contact_textarea")) {
                        error.appendTo(element.parent());
                    } else {
                        error.insertAfter(element);
                    }
                }
            });
        });
    </script>
   @endsection