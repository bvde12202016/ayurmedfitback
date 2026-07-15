@extends('frontend.layout.master')
@section('content')
   <!--breadcrumbs area start-->
    <div class="breadcrumbs_area">
        <div class="container">   
            <div class="row">
                <div class="col-12">
                    <div class="breadcrumb_content">
                       <h3>Login</h3>
                        <ul>
                            <li><a href="index.html">home</a></li>
                            <li>Login</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>         
    </div>
    <!--breadcrumbs area end-->
        {{-- @dd($errors->login) --}}
    <!-- customer login start -->
    <div class="customer_login">
        <div class="container">
            <div class="row">
               <!--login area start-->
                <div class="col-lg-6 col-md-6">
                    <div class="account_form">
                        <h2>login</h2>
                        <form action="{{ route('login.submit')}}" method="POST" id="login-form">
						@csrf
                        <input type="hidden" name="login" value="1">
                            <p>   
                                <label>Email <span>*</span></label>
                                <input name="email" type="text" value="{{ old('login') ? old('email') : '' }}">
                                @if($errors->login->has('email'))
                                    <span class="text-danger" style="display: block; margin-top: 5px;">{{ $errors->login->first('email') }}</span>
                                @endif
                             </p>
                             <p>   
                                <label>Passwords <span>*</span></label>
                                <input name="password" type="password">
                                @if($errors->login->has('password'))
                                    <span class="text-danger" style="display: block; margin-top: 5px;">{{ $errors->login->first('password') }}</span>
                                @endif
                             </p>   
                            <div class="login_submit">
                               
                                <label for="remember">
                                    <input id="remember" type="checkbox">
                                    Remember me
                                </label>
                                <button type="submit">login</button>
                                
                            </div>
						<div class="user-actions">
                        <h3> 
						 <a class="Returning" href="{{ route('user.login')}}" >
                           <img src="{{ asset('frontend/fonts/google.png')}}"  style="width: 36px;">
                           Click here to Login With Google</a>     

                        </h3>
                           
                    </div> 	
                        </form>
						
                     </div>    
                </div>
                <!--login area start-->

                <!--register area start-->
                <div class="col-lg-6 col-md-6">
                    <div class="account_form register">
                        <h2>Register</h2>
                        <form action="{{ route('register.submit')}}" method="POST" id="register-form">
						@csrf
                        <input type="hidden" name="register" value="1">
                            <p>   
                                <label>Name  <span>*</span></label>
                                <input name="name" type="text" value="{{ old('name') }}">
                                @if($errors->register->has('name'))
                                    <span class="text-danger" style="display: block; margin-top: 5px;">{{ $errors->register->first('name') }}</span>
                                @endif
                             </p>
							 <p>   
                                <label>Email address  <span>*</span></label>
                                <input name="email" type="text" value="{{ old('register') ? old('email') : '' }}">
                                @if($errors->register->has('email'))
                                    <span class="text-danger" style="display: block; margin-top: 5px;">{{ $errors->register->first('email') }}</span>
                                @endif
                             </p>
                             <p>   
                                <label>Password <span>*</span></label>
                                <input name="password" type="password">
                                @if($errors->register->has('password'))
                                    <span class="text-danger" style="display: block; margin-top: 5px;">{{ $errors->register->first('password') }}</span>
                                @endif
                             </p> 
							 <p>   
                                <label>Confirm Password <span>*</span></label>
                                <input name="password_confirmation" type="password">
                                @if($errors->register->has('password_confirmation'))
                                    <span class="text-danger" style="display: block; margin-top: 5px;">{{ $errors->register->first('password_confirmation') }}</span>
                                @endif
                             </p>
                            <div class="login_submit">
                                <button type="submit">Register</button>
                            </div>
                        </form>
                    </div>    
                </div>
                <!--register area end-->
            </div>
        </div>    
    </div>
    <!-- customer login end -->
    
<script>
    $(document).ready(function() {
        $("#login-form").validate({
            rules: {
                email: {
                    required: true,
                    email: true
                },
                password: {
                    required: true,
                    minlength: 6
                }
            },
            messages: {
                email: {
                    required: "Please enter your email address.",
                    email: "Please enter a valid email address."
                },
                password: {
                    required: "Please enter your password.",
                    minlength: "Password must be at least 6 characters long."
                }
            },
            errorElement: 'span',
            errorClass: 'text-danger',
            errorPlacement: function(error, element) {
                error.css({
                    "display": "block",
                    "margin-top": "5px"
                });
                error.insertAfter(element);
            }
        });

        $("#register-form").validate({
            rules: {
                name: {
                    required: true,
                    minlength: 2
                },
                email: {
                    required: true,
                    email: true
                },
                password: {
                    required: true,
                    minlength: 6
                },
                password_confirmation: {
                    required: true,
                    minlength: 6,
                    equalTo: '[name="password"]'
                }
            },
            messages: {
                name: {
                    required: "Please enter your name.",
                    minlength: "Your name must consist of at least 2 characters."
                },
                email: {
                    required: "Please enter your email address.",
                    email: "Please enter a valid email address."
                },
                password: {
                    required: "Please enter your password.",
                    minlength: "Password must be at least 6 characters long."
                },
                password_confirmation: {
                    required: "Please confirm your password.",
                    minlength: "Password must be at least 6 characters long.",
                    equalTo: "Passwords do not match."
                }
            },
            errorElement: 'span',
            errorClass: 'text-danger',
            errorPlacement: function(error, element) {
                error.css({
                    "display": "block",
                    "margin-top": "5px"
                });
                error.insertAfter(element);
            }
        });
    });
</script>
@endsection