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
    
    <!-- customer login start -->
    <div class="customer_login">
        <div class="container">
            <div class="row">
               <!--login area start-->
                <div class="col-lg-6 col-md-6">
                    <div class="account_form">
                        <h2>login</h2>
                        <form action="{{ route('login.submit')}}" method="POST">
						@csrf
                            <p>   
                                <label>Email <span>*</span></label>
                                <input name="email" type="text">
                             </p>
                             <p>   
                                <label>Passwords <span>*</span></label>
                                <input name="password" type="password">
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
                        <form action="{{ route('register.submit')}}" method="POST">
						@csrf
                            <p>   
                                <label>Name  <span>*</span></label>
                                <input name="name" type="text">
                             </p>
							 <p>   
                                <label>Email address  <span>*</span></label>
                                <input name="email" type="text">
                             </p>
                             <p>   
                                <label>Password <span>*</span></label>
                                <input name="password" type="password">
                             </p> 
							 <p>   
                                <label>Confirm Password <span>*</span></label>
                                <input name="password_confirmation" type="password">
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
    
 @endsection