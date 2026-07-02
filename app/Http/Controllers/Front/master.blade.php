<!doctype html>
<html class="no-js" lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Ayurved Aushadhi</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('frontend/img/favicon.ico')}}">
    
    <!-- CSS 
    ========================= -->
	 <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
	 
    <!--bootstrap min css-->
    <link rel="stylesheet" href="{{ asset('frontend/css/bootstrap.min.css')}}">
    <!--owl carousel min css-->
    <link rel="stylesheet" href="{{ asset('frontend/css/owl.carousel.min.css')}}">
    <!--slick min css-->
    <link rel="stylesheet" href="{{ asset('frontend/css/slick.css')}}">
    <!--magnific popup min css-->
    <link rel="stylesheet" href="{{ asset('frontend/css/magnific-popup.css')}}">
    <!--font awesome css-->
    <link rel="stylesheet" href="{{ asset('frontend/css/font.awesome.css')}}">
    <!--ionicons css-->
    <link rel="stylesheet" href="{{ asset('frontend/css/ionicons.min.css')}}">
    <!--linearicons css-->
    <link rel="stylesheet" href="{{ asset('frontend/css/linearicons.css')}}">
    <!--animate css-->
    <link rel="stylesheet" href="{{ asset('frontend/css/animate.css')}}">
    <!--jquery ui min css-->
    <link rel="stylesheet" href="{{ asset('frontend/css/jquery-ui.min.css')}}">
    <!--slinky menu css-->
    <link rel="stylesheet" href="{{ asset('frontend/css/slinky.menu.css')}}">
    <!--plugins css-->
    <link rel="stylesheet" href="{{ asset('frontend/css/plugins.css')}}">
    
    <!-- Main Style CSS -->
    <link rel="stylesheet" href="{{ asset('frontend/css/style.css')}}">
    
    <!--modernizr min js here-->
    <script src="{{ asset('frontend/js/vendor/modernizr-3.7.1.min.js')}}"></script>
</head>

<body>
   
    <!--header area start-->
    
    <!--offcanvas menu area start-->
    <div class="off_canvars_overlay">
                
    </div>
    <div class="offcanvas_menu offcanvas_two">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="canvas_open">
                        <a href="javascript:void(0)"><i class="icon-menu"></i></a>
                    </div>
                    <div class="offcanvas_menu_wrapper">
                        <div class="canvas_close">
                            <a href="javascript:void(0)"><i class="icon-x"></i></a>  
                        </div>
                        
                        <div class="header_social text-right">
                            <ul>
                                <li><a href="{{ $setting->twitter}}" target="_blank"><i class="ion-social-twitter"></i></a></li>
                                
                                <li><a href="{{ $setting->facebook}}" target="_blank"><i class="ion-social-facebook"></i></a></li>
                                <li><a href="{{ $setting->instagram}}" target="_blank"><i class="ion-social-instagram-outline"></i></a></li>
                            </ul>
                        </div>
                        <div class="call-support">
                            <p><a href="tel:{{ $setting->phone}}">{{ $setting->phone}}</a> Customer Support</p>
                        </div>
						
						
                        <div id="menu" class="text-left ">
                            <ul class="offcanvas_main_menu">
								
                                <li class="menu-item-has-children active">
                                    <a href="{{ url('/')}}">Home</a>
                                    
                                </li>
								 
                                <li class="menu-item-has-children">
                                    <a href="#">Shop</a>
                                    <ul class="sub-menu">
									@foreach($menu as $key=>$cat_info)
									@if($key>5)
										@break
									@endif
												@if($cat_info->child_cat->count()>0)
                                        <li class="menu-item-has-children">
                                            <a href="{{ route('category',$cat_info->slug)}}">{{$cat_info->title}}</a>
                                            <ul class="sub-menu">
											@foreach($cat_info->child_cat as $sub_menu)
                                                <li><a href="{{ route('sub-category',$sub_menu->slug)}}">{{$sub_menu->title}}</a></li>
											@endforeach
                                                
                                                
                                            </ul>
                                        </li>
										@else
											<li><a href="{{ route('category',$cat_info->slug)}}">{{$cat_info->title}}</a></li>
										@endif
									@endforeach
                                   </ul>
                                </li>
                                <li class="menu-item-has-children">
                                    <a href="{{ route('blog')}}">blog</a>
                                    

                                </li>
                                <li class="menu-item-has-children">
                                    <a href="#">pages </a>
                                    <ul class="sub-menu">
                                        
                                        <li><a href="{{ route('contact',4)}}">contact</a></li>
                                        <li><a href="{{ route('login')}}">login</a></li>
                                        
                                    </ul>
                                </li>
                                <li class="menu-item-has-children">
                                    <a href="{{route('user.account')}}">my account</a>
                                </li>
                                
                                <li class="menu-item-has-children">
                                    <a href="{{ route('contact',4)}}"> Contact Us</a> 
                                </li>
                            </ul>
                        </div>
                        <div class="offcanvas_footer">
                            <span><a href="mailto:{{ $setting->email}}"><i class="fa fa-envelope-o"></i> {{ $setting->email}}</a></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--offcanvas menu area end-->
    
    <header>
        <div class="main_header ">
            <div class="header_top">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-lg-6 col-md-6">
                            
                        </div>
                        <div class="col-lg-6">
                            <div class="header_social text-right">
                                <ul>
                                    <li><a href="{{ $setting->twitter}}" target="_blank"><i class="ion-social-twitter"></i></a></li>
                                    <li><a href="{{ $setting->linked_in}}" target="_blank"><i class="ion-social-linkedin"></i></a></li>
                                
                                <li><a href="{{ $setting->facebook}}" target="_blank"><i class="ion-social-facebook"></i></a></li>
                                <li><a href="{{ $setting->instagram}}" target="_blank"><i class="ion-social-instagram-outline"></i></a></li>
                            
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="header_middle header_middle2">
                <div class="container">
                    <div class="row align-items-center">
					<div class="col-lg-4 col-md-3 col-sm-3 col-3">
                            <div class="logo">
                                <a href="{{ url('/')}}"><img src="{{ asset('images/settings'.'/'.$setting->logo)}} " alt=""></a>
                            </div>
                        </div>
                       <div class="col-lg-4 col_search">
                           <div class="search_container mobail_s_none">
                                <form action="{{ route('search')}}" method="POST">
								@csrf
                                    <div class="search_box">
                                        <input placeholder="Search here..." name="search" type="text">
                                         <button type="submit"><span class="lnr lnr-magnifier"></span></button>
                                    </div>
                                </form>
                            </div>
                       </div>
                        
                        <div class="col-lg-4 col-md-6 col-sm-7 col-12">
                            <div class="header_account_area">
							
								@auth 
								@if(Auth::user()->role=='admin')
								<div class="header_account_list register user main_menu "> 
							<nav>
								<ul>
								<li><a class=""  >{{ Auth()->user()->name }}<i class="fa fa-angle-down"></i></a>
                                            <ul class="sub_menu  ">
                                                	
                                                        <li><a href="{{route('logout')}}"><span>Logout</span></a></li>
											</ul>
											
                                </li>
								</ul>
								</nav>
								</div>
								
							  @else
								  
							  
							  
							  <div class="header_account_list register user main_menu "> 
							<nav>
								<ul>
								<li><a class=""  >{{ Auth()->user()->name }}<i class="fa fa-angle-down"></i></a>
                                            <ul class="sub_menu  ">
                                                	<li><a href="{{route('user.account')}}"><span>Dashboard</span></a></li>
                                                    <li><a href="{{route('user.logout')}}"><span>Logout</span></a></li>
											</ul>
											
                                </li>
								</ul>
								</nav>
								</div>
								
								
								
							  
							   @endif
								@else
                                <div class="header_account_list register">
                                    <ul>
                                        <li><a href="{{ route('login.form')}}">Register</a></li>
                                        <li><span>/</span></li>
                                        <li><a href="{{ route('login.form')}}">Login</a></li>
                                    </ul>
                                </div>
							@endauth
								
                                <div class="header_account_list header_wishlist">
                                    <a href="{{ route('show-wishlist')}}"><span class="lnr lnr-heart"></span> <span class="item_count"> {{ Helper::wishlistCount() }}</span> </a>
                                </div>
                                
								
								
								<div class="header_account_list  mini_cart_wrapper">
                                   <a href="javascript:void(0)"><span class="lnr lnr-cart"></span><span class="item_count">{{ Helper::cartCount() }}</span></a>
                                    <!--mini cart-->
                                    <div class="mini_cart">
                                        <div class="cart_gallery">
										
                                            <div class="cart_close">
												<div class="cart_text">
													<h3>cart</h3>
												</div>
												<div class="mini_cart_close">
													<a href="javascript:void(0)"><i class="icon-x"></i></a>
												</div>
											</div>
											
                                         @if(Helper::getAllProductFromCart())
										@foreach(Helper::getAllProductFromCart() as $key=>$data) 
										
                                            <div class="cart_item">
                                               <div class="cart_img">
                                                   <a href="{{ route('product-detail',$data->product['slug'])}}">
												
													<img src="{{ asset('images/product/'.'/'.$data->product['id'].'/'. $data->product['photo'])}} " alt=""></a>
													
												
                                               </div>
											    <div class="cart_info">
                                                    <a href="{{ route('product-detail',$data->product['slug'])}}">{{$data->product['title']}}
												@php
													$size=App\Models\SizeVariant::find($data->size_id);
												@endphp													
													@if($data->size_id == NULL)
														{{ $data->product['size']}}
													@else
														
														{{ $size->weight}}
													@endif
													</a>
                                                    <p>{{ $data->quantity}} x <span> Rs {{ $data->price}} </span></p>    
                                                </div>
												
                                                <div class="cart_remove">
                                                    <a href="{{ route('cart-delete',$data->id)}}"><i class="icon-x"></i></a>
                                                </div>
                                            </div>
											@endforeach
											@endif
											
                                            </div>
                                        <div class="mini_cart_table">
                                            <div class="cart_table_border">
                                               
                                                <div class="cart_total mt-10">
                                                    <span>total:</span>
                                                    <span class="price">Rs {{number_format(Helper::totalCartPrice(),2)}}</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="mini_cart_footer">
                                           <div class="cart_button">
                                                <a href="{{ route('cart')}}"><i class="fa fa-shopping-cart"></i> View cart</a>
                                            </div>
                                           <!-- <div class="cart_button">
                                                <a href="{{ route('checkout')}}"><i class="fa fa-sign-in"></i> Checkout</a>
                                            </div>-->

                                        </div>
                                    </div>
                                    <!--mini cart end-->
                               </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
			
			
            <div class="header_bottom sticky-header sthead">
                <div class="container">  
                    <div class="row align-items-center">
					
					
                        <div class="col-lg-8 offset-lg-2">
                            <!--main menu start-->
                            <div class="main_menu  menu_two menu_position"> 
                               <!-- <nav>  
                                    <ul>
									@foreach($menu as $key=>$cat_info)
										@if($key>4)
											@break
										@endif
									@if($cat_info->child_cat->count()>0)
                                        <li><a class="active"  href="{{ route('category',$cat_info->slug)}}">{{$cat_info->title}}<i class="fa fa-angle-down"></i></a>
                                            <ul class="sub_menu home_sub_menu d-flex">
                                                
                                                    <ul>
													@foreach($cat_info->child_cat as $sub_menu)
                                                        <li><a href="{{ route('sub-category',$sub_menu->slug)}}">{{$sub_menu->title}}</a></li>
													@endforeach
                                                        
                                                    </ul>
                                                
                                                
                                            </ul>
											
                                        </li>
									@else
										<li><a href="{{ route('category',$cat_info->slug)}}"> {{$cat_info->title}}</a></li>
									@endif
									@endforeach
                                        
                                    </ul>  
                                </nav> -->
<nav class="navbar navbar-expand-lg navbar-dark ">
<div class="container-fluid">
	
	<div class="collapse navbar-collapse" id="main_nav">
		<ul class="navbar-nav">
			
			@foreach($menu as $key=>$cat_info)
				@if($key>2)
					@break
				@endif
			@if($cat_info->child_cat->count()>0)
			<li class="nav-item dropdown has-megamenu megamenu_list dropdownayur"  id="123">
				<a class="nav-link dropdown-toggle megamenu-list dropbtna " href="#" data-bs-toggle="dropdown">{{$cat_info->title}}</a>
				<div class="dropdown-menu megamenu dropdown-contenta" id="123" role="menu">
					<div class="row g-3">
					@foreach($cat_info->child_cat as $sub_menu)
						<div class="col-lg-3 col-6">
							<div class="col-megamenu">
								
								<ul class="list-unstyled ">
									<li><a href="{{ route('sub-category',$sub_menu->slug)}}">{{$sub_menu->title}}</a></li>
								</ul>
							</div>  <!-- col-megamenu.// -->
						</div><!-- end col-3 -->
					@endforeach
					</div>
				</div> <!-- dropdown-mega-menu.// -->
			</li>	
			@else
				
				<li class="nav-item active megamenu_list"> <a class="nav-link" href="{{ route('category',$cat_info->slug)}}">{{$cat_info->title}} </a> </li>
			@endif
			@endforeach
			
			
			<li class="nav-item dropdown dropdownshop has-megamenu megamenu_list">
				<a class="nav-link dropdown-toggle dropbtn" href="#" data-bs-toggle="dropdown">Shop By Brand</a>
				<div class="dropdown-menu megamenu dropdown-content" role="menu">
					<div class="row g-3">
					
						@if($setting->brand_image)
							<div class="col-lg-9 col-6">
							@foreach($brands as $brand)
								<div class="col-lg-4 col-6">
									<div class="col-megamenu">
										
										<ul class="list-unstyled">
											<li><a href="{{ route('brand',$brand->slug)}}">{{$brand->title}}</a></li>
										</ul>
									</div>  <!-- col-megamenu.// -->
								</div><!-- end col-3 -->
							@endforeach
							</div><!-- end col-3 -->
							<div class="col-lg-3 col-6">
								<img src="{{ asset('images/settings'.'/'.$setting->brand_image )}}" alt="brand Image">
							</div>
						@else
							@foreach($brands as $brand)
							<div class="col-lg-3 col-6">
								<div class="col-megamenu">
									
									<ul class="list-unstyled">
										<li><a href="{{ route('brand',$brand->slug)}}">{{$brand->title}}</a></li>
									</ul>
								</div>  <!-- col-megamenu.// -->
							</div><!-- end col-3 -->
							@endforeach
						@endif
					
					</div>
				</div> <!-- dropdown-mega-menu.// -->
			</li>
			<li class="nav-item dropdown has-megamenu megamenu_list dropdownhealth">
				<a class="nav-link dropdown-toggle dropbtnh" href="#" data-bs-toggle="dropdown">Shop By Health</a>
				<div class="dropdown-menu megamenu dropdown-contenth" role="menu">
					<div class="row g-3">
					@if($setting->health_image)
						<div class="col-lg-9 col-6">
							@foreach($diseases as $disease)
								<div class="col-lg-4 col-6">
									<div class="col-megamenu">
										
										<ul class="list-unstyled">
											<li><a href="{{ route('health',$disease->id)}}">{{$disease->title}}</a></li>
										</ul>
									</div>  <!-- col-megamenu.// -->
								</div><!-- end col-3 -->
							@endforeach
						</div>
						<div class="col-lg-3 col-6">
								<img src="{{ asset('images/settings'.'/'.$setting->brand_image )}}" alt="brand Image">
							</div>
					@else
						<div class="col-lg-3 col-6">
							<div class="col-megamenu">
								
								<ul class="list-unstyled">
									<li><a href=" route('brand',$brand->slug)}}">{{$disease->title}}</a></li>
								</ul>
							</div>  <!-- col-megamenu.// -->
						</div><!-- end col-3 -->
					@endif
					</div>
				</div> <!-- dropdown-mega-menu.// -->
			</li>
			<li class="nav-item dropdown has-megamenu megamenu_list dropdownmore">
				<a class="nav-link dropdown-toggle more dropbtnm" href="#" data-bs-toggle="dropdown">More</a>
				<div class="dropdown-menu dropdown-contentm dropdown-menu-lg-right" role="menu">
					<div class="row p-2">
						<ul class="list-unstyled">
						{{-- <li><a href="{{ route('contact',1)}} ">Reading Books</a></li> --}}
									<li><a href="{{ route('contact',2)}}">Free Consultation</a></li>
									<li><a href="{{ route('contact',3)}}">Bulk Enquiry</a></li>
						</ul>
						
					
					</div>
				</div> <!-- dropdown-mega-menu.// -->
			</li>
									
			</ul>
		</div> <!-- navbar-collapse.// -->
</div> <!-- container-fluid.// -->
</nav>
                            </div>
                            <!--main menu end-->
                        </div>
                    </div>
                </div>
            </div>
        </div> 
    </header>
    <!--header area end-->
    
@if(Session::has('success'))
<div class="row">
  <div class="col-md-12">
	<p class="success {{ Session::get('alert-sucess', 'alert-sucess') }} fade-message " >{{ Session::get('success') }}</p>
	</div>
</div>
	@endif
	@if(Session::has('error'))
		<div class="row">
  <div class="col-md-12">
	<p class="alert {{ Session::get('alert-danger', 'alert-danger') }} fade-message">{{ Session::get('error') }}</p>
	</div>
</div>
	@endif


@section('content')
@show

<div class="footer-logos">
<div class="container">

    <div class="row">

        <div class="col-4">

            <img src="{{ asset('images/easy-return.jpg') }}" />

        </div>

        <div class="col-4">

            <img src="{{ asset('images/help-center.jpg') }}" />

            </div>


    <div class="col-4">

        <img src="{{ asset('images/payment-protection.jpg') }}" />

    </div>

    </div>

</div>
</div>
<!--footer area start-->
    <footer class="footer_widgets color_two">
        <div class="footer_top">
            <div class="container">
                <div class="row">
                    <div class="col-lg-3 col-md-12 col-sm-7">
                        <div class="widgets_container contact_us">
                           <div class="footer_logo">
                               <a href="{{ url('/')}}"><img src="{{ asset('images/settings'.'/'.$setting->bottom_logo)}}" alt=""></a>
                           </div>
                           
                            <p><span>Address:</span> {{ $setting->address}}</p>
                            <p><span>Email:</span> <a href="mailto:{{ $setting->email}}">{{ $setting->email}}</a></p>
                            <p><span>Call us:</span> <a href="tel:{{ $setting->phone}}">{{ $setting->phone}}</a> </p>
                        </div>          
                    </div>
					
					<div class="col-lg-2 col-md-3 col-sm-5">
                        <div class="widgets_container widget_menu">
                            <h3>Brand</h3>
                            <div class="footer_menu">
                            
                                <ul>
									
									@if($brands)
										@foreach($brands as $key=>$data)
                                        @if($key==6)
                                        @break
                                        @endif
										<li><a href="{{ route('brand',$data->slug)}}">{{ $data->title}}</a></li>
										@endforeach
									@endif
                                   
                                </ul>
                            </div>
                        </div>
                    </div>
					<div class="col-lg-2 col-md-3 col-sm-5">
                        <div class="widgets_container widget_menu">
                            <h3>Information</h3>
                            <div class="footer_menu">
                            
                                <ul>
									<li><a href="{{ route('contact',4)}}"> Contact Us</a></li>
									@if($information)
										@foreach($information as $data)
										<li><a href="{{ route('information',$data->slug)}}">{{ $data->title}}</a></li>
										@endforeach
									@endif
                                    <li><a href="{{ route('blog')}}">Our Blogs</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-3 col-sm-4">
                        <div class="widgets_container widget_menu">
                            <h3>Extras</h3>
                            <div class="footer_menu">
                                <ul>
									@if($help)
										@foreach($help as $data)
											<li><a href="{{ route('information',$data->slug)}}">{{ $data->title}}</a></li>
										@endforeach
									@endif
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-8">
                        <div class="widgets_container widget_newsletter">
                            <h3>Sign up newsletter</h3>
                            {{-- <p class="footer_desc">Get updates by subscribe our weekly newsletter</p> --}}
                            <div class="subscribe_form">
                                <form id="subscribeForm" class="mc-form footer-newsletter" >
								@CSRF
                                    <input id="email" type="email" autocomplete="off" placeholder="Enter you email"  required>
                                    <button id="mc-submit" type="submit">Subscribe</button>
                                </form>
                                <!-- mailchimp-alerts Start -->
                                <div class="mailchimp-alerts text-centre">
                                    <div class="mailchimp-submitting"></div><!-- mailchimp-submitting end -->
                                    <div class="mailchimp-success"></div><!-- mailchimp-success end -->
                                    <div class="mailchimp-error"></div><!-- mailchimp-error end -->
                                </div><!-- mailchimp-alerts end -->
                            </div>
							  
                                
                        
							 
                        </div>
						<div class="footer_social ">
                                <ul>
                                    <li><a href="{{ $setting->twitter}}" target="_blank"><i class="ion-social-twitter"></i></a></li>
                                    <li><a href="{{ $setting->linked_in}}" target="_blank"><i class="ion-social-linkedin"></i></a></li>
                                
                                <li><a href="{{ $setting->facebook}}" target="_blank"><i class="ion-social-facebook"></i></a></li>
                                <li><a href="{{ $setting->instagram}}" target="_blank"><i class="ion-social-instagram-outline"></i></a></li>
                            
                                </ul>
                        </div>
                        <div class="footer_payment mt-4">
                            <ul>
                                <li><a href="#"><img src="{{ asset('frontend/img/icon/paypal1.jpg')}} " alt=""></a></li>
                                <li><a href="#"><img src="{{ asset('frontend/img/icon/paypal2.jpg')}} " alt=""></a></li>
                                <li><a href="#"><img src="{{ asset('frontend/img/icon/paypal3.jpg')}} " alt=""></a></li>
                                <li><a href="#"><img src="{{ asset('frontend/img/icon/paypal4.jpg')}} " alt=""></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
       <div class="footer_bottom">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-12 col-md-7">
                        <div class="copyright_area text-center">
                            <p>Copyright  © 2021  <a href="{{ URL('/')}}">AyurmedFit</a>  . All Rights Reserved.Design by  <a href="https://babvipdevelopers.com" target="_blank">Babvip Developers</a></p>
                        </div>
                    </div>    
                    
                </div>
            </div>
        </div>   
    </footer>
    <!--footer area end-->
   
  
<!-- JS
============================================ -->
<!--jquery min js-->
<script src="{{ asset('frontend/js/vendor/jquery-3.4.1.min.js')}}"></script>
<!--popper min js-->
<script src="{{ asset('frontend/js/popper.js')}}"></script>
<!--bootstrap min js-->
<script src="{{ asset('frontend/js/bootstrap.min.js')}}"></script>
<!--owl carousel min js-->
<script src="{{ asset('frontend/js/owl.carousel.min.js')}}"></script>
<!--slick min js-->
<script src="{{ asset('frontend/js/slick.min.js')}}"></script>
<!--magnific popup min js-->
<script src="{{ asset('frontend/js/jquery.magnific-popup.min.js')}}"></script>
<!--counterup min js-->
<script src="{{ asset('frontend/js/jquery.counterup.min.js')}}"></script>
<!--jquery countdown min js-->
<script src="{{ asset('frontend/js/jquery.countdown.js')}}"></script>
<!--jquery ui min js-->
<script src="{{ asset('frontend/js/jquery.ui.js')}}"></script>
<!--jquery elevatezoom min js-->
<script src="{{ asset('frontend/js/jquery.elevatezoom.js')}}"></script>
<!--isotope packaged min js-->
<script src="{{ asset('frontend/js/isotope.pkgd.min.js')}}"></script>
<!--slinky menu js-->
<script src="{{ asset('frontend/js/slinky.menu.js')}}"></script>
<!--instagramfeed menu js-->
<script src="{{ asset('frontend/js/jquery.instagramFeed.min.js')}}"></script>
<!-- tippy bundle umd js -->
<script src="{{ asset('frontend/js/tippy-bundle.umd.js')}}"></script>
<!-- Plugins JS -->
<script src="{{ asset('frontend/js/plugins.js')}}"></script>
<!--- Marquee ------------->
<script src="{{ asset('frontend/js/jquery.marquee.min.js')}}"></script>

<!-- Main JS -->
<script src="{{ asset('frontend/js/main.js')}}"></script>
<script>
 function showDetails(order_id){
	
    $.ajax({
				headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
				type: 'GET',
                url : '{{ url('order_data') }}',
                data:{ order_id:order_id },
				dataType: 'json',
                success:function(data){
					$('h5#exampleModalLabel').html("Order Number "+data.order_number);
					console.log(data);
					$('tbody#this').empty();
					jQuery.each(data.cart_info, function(index, item) {
						// dd(item);
						// console.log(item.product.title);
						$('tbody#this').append("<tr><td>"+(index+1)+"</td><td>"+item.product.title+"</td><td>"+item.quantity+"</td><td> Rs "+item.product.sale_price+"</td><td><strong>+</strong> Rs "+item.amount+"</td></tr>");
						
					});
					$('tbody#this').append("<tr><td colspan='4'>Sub Total</td><td> <strong>=</strong> Rs "+data.sub_total+"</td></tr>");
					if(data.shipping){
						$('tbody#this').append("<tr><td colspan='4'>Shipping</td><td> <strong>+</strong> Rs "+data.shipping.price+"</td></tr>");
					}
					if(data.coupons){
						$('tbody#this').append("<tr><td colspan='4'>Coupon</td><td> <strong>-</strong> Rs "+data.coupon.value+"</td></tr>");
					}
					$('tbody#this').append("<tr><td colspan='4'>Total</td><td> <strong>=</strong> Rs "+data.total_amount+"</td></tr>");
					// alert(data);
					/* console.log(data);
					var id= data.id;
					var title= data.title+"("+data.size+")";
					var slug= data.slug;
					var price= data.price;
					var sale_price= data.sale_price;
					var image= data.photo;
					var summary=  decodeURI(decodeURIComponent(data.summary));
					// alert(summary);
					
                    document.getElementById("t1").innerHTML = title;
                    document.getElementById("p2").innerHTML = " Rs "+sale_price;
                    document.getElementById("p1").innerHTML = " Rs "+price;
                    document.getElementById("p1").innerHTML = " Rs "+price;
					document.getElementById("s1").innerHTML = summary;
					document.getElementById("slug").value = slug;  */
					
					
                },

            });
}
 </script>
 <script>
 function trackOrder(order_id){
	
    $.ajax({
				headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
				type: 'GET',
                url : '{{ url('track_order') }}',
                data:{ order_id:order_id },
				dataType: 'json',
                success:function(data){
					// console.log(data);
					/* $('h5#title').html("Order Number "+data.products.order_number);
					$('div#track_body').empty(); */
					if(data.tracking_data.error){
					document.getElementById("track_body").innerHTML = data.tracking_data.error;
					}
					else{
						document.getElementById("track_body").innerHTML = data.tracking_data.track_status;
					}
					
					
				}
            });
}
 </script>
 <script>
$('document').ready(function(){
	
	// x=$('#thumb_9').trigger('click');
	
	$(".color.1").on("click",function(){
		 $(".color.1").removeClass("selected");
		$(this).addClass("selected");
		
		image_id = $(this).data('attr');
		price = $(this).data('price');
		sale_price = $(this).data('sale-price');
		size_id = $(this).data('size-id');
		
		weight = $(this).data('weight');
		off_price=price-sale_price;
		id='a#thumb_'+image_id;
		$(id).trigger("click") ;
		document.getElementById("demo").innerHTML = "Rs "+price;
		document.getElementById("sale_price").innerHTML = "Rs "+sale_price;
		document.getElementById("off_price").innerHTML = "( Rs "+off_price+" off )";
		document.getElementById("ml").innerHTML = "("+weight+")"; 
		document.getElementById("size_id").value = size_id; 
		
	});
	});

</script>
<script>
    $(function(){
        setTimeout(function() {
            $('.fade-message').slideUp(3000).delay(2000);
        });
    });
    </script>
	
	<script>
	
	jQuery(document).ready(function(){
		$("#pincode").on("input", function() {
			  var pincode=$(this).val();
			   $("#enteredpin").val(pincode);
			   
			   
			   parent_location_id=0;
			   let  pin=$("#enteredpin").val();
		jQuery.ajax({
				 contentType: "application/json; charset=utf-8",
				type: "GET",
				url:"{{ url('/shipping-cost')  }}/"+parent_location_id,
				 data : { pin : pin},
				dataType: 'json',
				
				
		}).done(function( data ) {
				
				let  subtotal = parseInt($("#total_amount").val());
				let  shipping = parseInt(data.price);
				let total= subtotal+shipping;
				
				
				$('strong.shipping').text("Rs "+data.price),
				 $('strong.order_total_price').text("Rs "+total)
				
				
			});
			  
		});
		
		
		
		
		 // console.log($("#pincode").val());
	jQuery('#state').on('change click', function(e) {
		
			 e.stopPropagation();
			let  pin=$("#enteredpin").val(pincode);
			
			parent_location_id=this.value;
			 // console.log(parent_location_id);
			jQuery.ajax({
				 contentType: "application/json; charset=utf-8",
				type: "GET",
				url:"{{ url('/shipping-cost')  }}/"+parent_location_id,
				 data : { pin : pin},
				 dataType: 'json',
				
				
				}).done(function( data ) {
				console.log(data);
				let  subtotal = parseInt($("#total_amount").val());
				let  shipping = parseInt(data.price);
				let total= subtotal+shipping;
				
				$('strong.shipping').text("Rs "+data.price),
				 $('strong.order_total_price').text("Rs "+total)
				
				
			});
		});  
		});
	</script>
	<script>
	
	jQuery(document).ready(function(){
		var pincode=$("#pincode").val();
			   $("#enteredpin").val(pincode);
			   
			   
			   parent_location_id=0;
			   let  pin=$("#enteredpin").val();
		jQuery.ajax({
				 contentType: "application/json; charset=utf-8",
				type: "GET",
				url:"{{ url('/shipping-cost')  }}/"+parent_location_id,
				 data : { pin : pin},
				dataType: 'json',
				
				
		}).done(function( data ) {
				
				let  subtotal = parseInt($("#total_amount").val());
				let  shipping = parseInt(data.price);
				let total= subtotal+shipping;
				
				
				$('strong.shipping').text("Rs "+data.price),
				 $('strong.order_total_price').text("Rs "+total)
				
				
			});
			  
	});
		
		
		
		
		 // console.log($("#pincode").val());
		
			
			
			/* parent_location_id=$("#state").value;
			jQuery.ajax({
				 contentType: "application/json; charset=utf-8",
				type: "GET",
				url:"{{ url('/shipping-cost')  }}/"+parent_location_id,
				 data : { pin : pin},
				dataType: 'json',
				
				
		}).done(function( data ) {
				console.log(data);
				let  subtotal = parseInt($("#total_amount").val());
				let  shipping = parseInt(data.price);
				let total= subtotal+shipping;
				
				$('strong.shipping').text("Rs "+data.price),
				 $('strong.order_total_price').text("Rs "+total)
				
				
			}); */
		
	
	</script>
	
	<script type="text/javascript">
	
    $('#subscribeForm').on('submit',function(event){
        event.preventDefault();

       
        let email = $('#email').val();
       
		console.log(email);
		
        $.ajax({
          url: "{{ route('subscribe')}}",
          type:"POST",
          data:{
            "_token": "{{ csrf_token() }}",
            
            email:email,
          },
          success:function(response){
			 $("#subscribeForm").trigger('reset'); 
			 alert("Successfully Subscribed!");
            console.log(response);
          },
         });
        });
      </script>
<script type="text/javascript">
$(document).ready(function() {
    $('#reviewForm').on('click',function(event){
        event.preventDefault();
        var rate = $("input[type = 'radio']:checked").val();
		
        var name = $('#name').val();
	
        var email = $('#email').val();
        var message = $('#review-text').val();
        var slug = $('#slug').val();
      
	 //alert(rate);
	
		$.ajax({
        
		 url:"/product/"+slug+"/review",
          type:"POST",
          data:{
            "_token": "{{ csrf_token() }}",
            
            rating:rate, name:name, email:email,message:message,slug:slug,
          },
          success:function(response){
			 $("#form_id").trigger('reset'); 
			 alert("Thanks For Your Feedback!");
            console.log(response);
          },
         });
		
		
	});
});
      </script>
	  <script type="text/javascript">
	  $(document).ready(function() {
		var owl = $('.owl-carousel');
		// console.log(owl);
		owl.owlCarousel({
			items:5,
			loop:true,
			
			autoplay:true,
			autoplayTimeout:0,
			autoplaySpeed: 3000,
			autoplayHoverPause:true
		});      
		});      
		</script>
		
        <script>
            $('document').ready(function(){

                $('.marquee').marquee({
                      speed: 5000,
                       gap: 50,
                        delayBeforeStart: 0,
                        direction: 'right',
                        duplicated: true,
                    pauseOnHover: true
                });

            });
        </script>
		<script>
			// $(document).ready(function(){
			//   $('#123').hover(function(){
			// 	  $(this).addClass('show')
			// 	//$('.nav-link.dropdown-toggle').addClass("show");
			// 	//$('.dropdown-menu.megamenu').addClass("show");
			// 	}, function(){
			// 		$(this).removeClass('show')
			// 		//$('.nav-link.dropdown-toggle').removeClass("show");
			// 	//$('.dropdown-menu.megamenu').removeClass("show");
			//   });
			// });
//             $(document).ready(function(){
//     $("#123").hover(function(){
//         var dropdownMenu = $(this).children("#123");
//         if(dropdownMenu.is(":visible")){
//             dropdownMenu.parent().toggleClass("open");
//         }
//     });
// });  
		</script>
		<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
		<script src="https://ajax.aspnetcdn.com/ajax/jquery.validate/1.11.1/jquery.validate.min.js"></script>
		<script>
	
	$(document).ready(function(){
		
									$.ajaxSetup({
								headers: {
									'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
								}
							});
	$('.razor_pay_btn').click(function(e){
		var c=$("#checkout_form");
		console.log(c);
		e.preventDefault();
		var val1 = c.validate({
						rules: {
						first_name : {
						required: true,
						minlength: 3
						},
						last_name: {
						required: true,
						minlength: 3
						},
						email: {
						required: true,
						email: true
						},
						
						address1: {
						required: true,
						minlength: 10
						},
						
						post_code: {
						required: true,
						maxlength: 6,
						minlength: 6
						},
						phone: {
						required: true,
						
						minlength: 10
						},
						city: {
						required: true,
						
						},
						},
						messages: {
								first_name : {
								required: 'This Field is Required',
								minlength: 'Min Length should be 3'
								},
								last_name: {
								required: 'This Field is Required',
								minlength:'Min Length should be 3'
								},
								email: {
								required: 'This Field is Required',
								email: 'Enter a valid Email'
								},
								state: {
								required: 'This Field is Required',
								
								},
								
								address1: {
								required: 'This Field is Required',
								minlength: 'Min Length Should be 10'
								},
								
								post_code: {
								required: 'This Field is Required',
								minlength: 'Min Length should be 6',
								maxlength: 'Min Length should be 6'
								},
								phone: {
								required: 'This Field is Required',
								minlength: 'Min Length should be 10'
								
								},
								city: {
								required: 'This Field is Required',
								
								},
						},
						  errorPlacement: function(error, element) 
						  {
							
								error.insertAfter( element );
							
							
						   }
						
						});
				val=c.valid(
			
			
		 
		 first_name=$('input[name="first_name"]').val();
		
			last_name=$('input[name="last_name"]').val();
			email=$('input[name="email"]').val();
			post_code=$('input[name="post_code"]').val();
			address1=$('input[name="address1"]').val();
			city=$('input[name="city"]').val();
			state=$('select[name="state"]').val();
			coupon=$('input[name="coupon"]').val();
			phone=$('input[name="phone"]').val();
		// console.log(first_name);
		
		var data ={
			  "_token": "{{ csrf_token() }}",
			'first_name' : first_name,
			'last_name':last_name,
			'email':email,
			'post_code':post_code,
			'address1':address1,
			'city':city,
			'state':state,
			'coupon':coupon,
			'phone':phone, 
			 
		};
			$.ajax({
				
					type:'POST',
					url:'/confirm-razorpay',
					data:data,
					
					success:function(response){
						console.log(response);
						if(response.status_code=="no_data_in_cart"){
							alert("No data Found");
						}
						else{
											var options = {
													"key": response.key, // Enter the Key ID generated from the Dashboard
													"amount": (response.total_amount*100),
													"name": "AyurmedFit",
													"description": "Thank You For Purchasing",
													"image": "http://ayurmedfit.com/images/settings/ayurmedfit-logo.png ",
													"handler": function (razorpay_response){
														// alert(razorpay_response.razorpay_payment_id);
														
														$.ajax({
				
														type:'POST',
														url:'/place-order',
														data:{
															 "_token": "{{ csrf_token() }}",
															'razorpay_payment_id' : razorpay_response.razorpay_payment_id,
															'first_name' : response.first_name,
															
															'last_name':response.last_name,
															'email':response.email,
															'post_code':response.post_code,
															'address1':response.address1,
															'city':response.city,
															'country':'India',
															'state':response.state,
															'coupon':response.coupon,
															'shipping_id':response.state,
															'quantity':response.quantity,
															'sub_total':response.sub_total, 
															'total_amount':response.total_amount, 
															'phone':response.phone, 
															'payment_method':response.payment_method, 
															'length':response.length, 
															'height':response.height, 
															'weight':response.weight, 
															'width':response.width, 
															'payment_status':response.payment_status, 
														},
														
														success:function(reply){
															alert("Thank You For Shopping");
															
															
														}
														});
														
													},
													"prefill": {
														"name": response.first_name + response.last_name ,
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
			});    );
		}); 
		
	});
	</script>
</body>

</html>