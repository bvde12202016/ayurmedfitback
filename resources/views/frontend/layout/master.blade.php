<!DOCTYPE html>
<html class="no-js" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="x-ua-compatible" content="ie=edge" />
        <title>Ayurved Aushadhi - Online Ayurved Aushadhi Store in India</title>
        <meta
            name="description"
            content="Ayurved MedFit Online Store provides ayurvedic medicine, classical ayurvedic products, herbs, and other ayurvedic products of all leading brands online at your doorstep. online Ayurved Aushadhi Provider in India."
        />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <!-- Favicon -->
        <link rel="shortcut icon" type="image/x-icon" href="{{ asset('frontend/img/favicon.ico')}}" />
        <!-- Global site tag (gtag.js) - Google Analytics -->
        <script async src="https://www.googletagmanager.com/gtag/js?id=G-03YVG8FHMP"></script>
        <script>
              window.dataLayer = window.dataLayer || [];
              function gtag(){dataLayer.push(arguments);}
              gtag('js', new Date());

              gtag('config', 'G-03YVG8FHMP');
        </script>
            <!-- Open Graph / Facebook -->
            <meta property="og:type" content="website">
            <meta property="og:url" content="https://www.ayurmedfit.com/">
            <meta property="og:title" content="Ayurved Aushadhi - Online Ayurved Aushadhi Store in India">
            <meta property="og:description" content="Ayurved MedFit Online Store provides ayurvedic medicine, classical ayurvedic products, herbs, and other ayurvedic products of all leading brands online at your doorstep. online Ayurved Aushadhi Provider in India. ">
            <meta property="og:image" content="">

            <!-- Twitter -->
            <meta property="twitter:card" content="summary_large_image">
            <meta property="twitter:url" content="https://www.ayurmedfit.com/">
            <meta property="twitter:title" content="Ayurved Aushadhi - Online Ayurved Aushadhi Store in India">
            <meta property="twitter:description" content="Ayurved MedFit Online Store provides ayurvedic medicine, classical ayurvedic products, herbs, and other ayurvedic products of all leading brands online at your doorstep. online Ayurved Aushadhi Provider in India. ">
            <meta property="twitter:image" content="">
            <script type="application/ld+json">
            {"@@context": "https://schema.org/","@type": "WebSite","name": "ayurmedfit","url": "https://ayurmedfit.com/","potentialAction": {"@type": "SearchAction","target": "{search_term_string}","query-input": "required name=search_term_string"}}
        </script>

        <!-- CSS 
    ========================= -->
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css" />

        <!--bootstrap min css-->
        <link rel="stylesheet" href="{{ asset('frontend/css/bootstrap.min.css')}}" />
        <!--owl carousel min css-->
        <link rel="stylesheet" href="{{ asset('frontend/css/owl.carousel.min.css')}}" />
        <!--slick min css-->
        <link rel="stylesheet" href="{{ asset('frontend/css/slick.css')}}" />
        <!--magnific popup min css-->
        <link rel="stylesheet" href="{{ asset('frontend/css/magnific-popup.css')}}" />
        <!--font awesome css-->
        <link rel="stylesheet" href="{{ asset('frontend/css/font.awesome.css')}}" />
        <!--ionicons css-->
        <link rel="stylesheet" href="{{ asset('frontend/css/ionicons.min.css')}}" />
        <!--linearicons css-->
        <link rel="stylesheet" href="{{ asset('frontend/css/linearicons.css')}}" />
        <!--animate css-->
        <link rel="stylesheet" href="{{ asset('frontend/css/animate.css')}}" />
        <!--jquery ui min css-->
        <link rel="stylesheet" href="{{ asset('frontend/css/jquery-ui.min.css')}}" />
        <!--slinky menu css-->
        <link rel="stylesheet" href="{{ asset('frontend/css/slinky.menu.css')}}" />
        <!--plugins css-->
        <link rel="stylesheet" href="{{ asset('frontend/css/plugins.css')}}" />

        <!-- Main Style CSS -->
        <link rel="stylesheet" href="{{ asset('frontend/css/style.css')}}" />

        <!-- Toastr CSS -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />

        <!--modernizr min js here-->
        <script src="{{ asset('frontend/js/vendor/modernizr-3.7.1.min.js')}}"></script>

        <!--jquery min js-->
        <script src="{{ asset('frontend/js/vendor/jquery-3.4.1.min.js')}}"></script>
    </head>


    <body>
        <!--header area start-->

        <!--offcanvas menu area start-->
        <div class="off_canvars_overlay"></div>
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
                                    <li>
                                        <a href="{{ $setting->twitter}}" target="_blank"><i class="ion-social-twitter"></i></a>
                                    </li>

                                    <li>
                                        <a href="{{ $setting->facebook}}" target="_blank"><i class="ion-social-facebook"></i></a>
                                    </li>
                                    <li>
                                        <a href="{{ $setting->instagram}}" target="_blank"><i class="ion-social-instagram-outline"></i></a>
                                    </li>
                                </ul>
                            </div>
                            <div class="call-support">
                                <p><a href="tel:{{ $setting->phone}}">{{ $setting->phone}}</a> Customer Support</p>
                            </div>

                            <div id="menu" class="text-left">
                                <ul class="navbar-nav">
                                    @foreach($menu as $key=>$cat_info)
                                        @if($key>2)
                                            @break
                                        @endif
                                        @if($cat_info->child_cat->count()>0)
                                            <li class="nav-item dropdown has-megamenu megamenu_list dropdownayur colur" id="123">
                                                <a class="nav-link dropdown-toggle megamenu-list dropbtna" href="#" data-bs-toggle="dropdown">{{$cat_info->title}}</a>
                                                <div class="dropdown-menu megamenu dropdown-contenta" id="123" role="menu">
                                                    @if($cat_info->header_photo)
                                                        <div class="row g-3">
                                                            <div class="col-lg-9 col-6">
                                                                @foreach($cat_info->child_cat as $key=>$sub_menu)
                                                                    @if($key>33)
                                                                        @break
                                                                    @endif
                                                                    <div class="col-lg-4 col-6">
                                                                        <div class="col-megamenu">
                                                                            <ul class="list-unstyled">
                                                                                <li><a href="{{ route('sub-category',$sub_menu->slug)}}">{{$sub_menu->title}}</a></li>
                                                                            </ul>
                                                                        </div>
                                                                    </div>
                                                                @endforeach
                                                            </div>
                                                            <div class="col-lg-3 col-6">
                                                                <img src="{{ asset('images/category/menu/'.'/'.$cat_info->header_photo )}}" alt="menu Image" />
                                                            </div>
                                                        </div>
                                                    @else
                                                        <div class="row g-3">
                                                            @foreach($cat_info->child_cat as $key=>$sub_menu)
                                                                @if($key>44)
                                                                    @break
                                                                @endif
                                                                <div class="col-lg-3 col-6">
                                                                    <div class="col-megamenu">
                                                                        <ul class="list-unstyled">
                                                                            <li><a href="{{ route('sub-category',$sub_menu->slug)}}">{{$sub_menu->title}}</a></li>
                                                                        </ul>
                                                                    </div>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    @endif
                                                </div>
                                                <!-- dropdown-mega-menu.// -->
                                            </li>
                                        @else
                                            <li class="nav-item active megamenu_list"><a class="nav-link" href="{{ route('category',$cat_info->slug)}}">{{$cat_info->title}} </a></li>
                                        @endif
                                    @endforeach

                                                    <li class="nav-item dropdown dropdownshop has-megamenu megamenu_list colur">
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
                                                                        </div>
                                                                        <!-- col-megamenu.// -->
                                                                    </div>
                                                                    <!-- end col-3 -->
                                                                    @endforeach
                                                                </div>
                                                                <!-- end col-3 -->
                                                                <div class="col-lg-3 col-6">
                                                                    <img src="{{ asset('images/settings'.'/'.$setting->brand_image )}}" alt="brand Image" />
                                                                </div>
                                                                @else
                                                                @foreach($brands as $brand)
                                                                <div class="col-lg-3 col-6">
                                                                    <div class="col-megamenu">
                                                                        <ul class="list-unstyled">
                                                                            <li><a href="{{ route('brand',$brand->slug)}}">{{$brand->title}}</a></li>
                                                                        </ul>
                                                                    </div>
                                                                    <!-- col-megamenu.// -->
                                                                </div>
                                                                <!-- end col-3 -->
                                                                @endforeach
                                                                @endif
                                                            </div>
                                                        </div>
                                                        <!-- dropdown-mega-menu.// -->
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
                                                                        </div>
                                                                        <!-- col-megamenu.// -->
                                                                    </div>
                                                                    <!-- end col-3 -->
                                                                    @endforeach
                                                                </div>
                                                                <div class="col-lg-3 col-6">
                                                                    <img src="{{ asset('images/settings'.'/'.$setting->brand_image )}}" alt="brand Image" />
                                                                </div>
                                                                @else
                                                                @foreach($diseases as $disease)
                                                                <div class="col-lg-3 col-6">
                                                                    <div class="col-megamenu">
                                                                        <ul class="list-unstyled">
                                                                            <li><a href="{{ route('health',$disease->id)}}">{{$disease->title}}</a></li>
                                                                        </ul>
                                                                    </div>
                                                                    <!-- col-megamenu.// -->
                                                                </div>
                                                                <!-- end col-3 -->
                                                                @endforeach
                                                                @endif
                                                            </div>
                                                        </div>
                                                        <!-- dropdown-mega-menu.// -->
                                                    </li>
                                                    <li class="nav-item dropdown has-megamenu megamenu_list dropdownmore colur">
                                                        <a class="nav-link dropdown-toggle more dropbtnm" href="#" data-bs-toggle="dropdown">More</a>
                                                        <div class="dropdown-menu dropdown-contentm dropdown-menu-lg-right" role="menu">
                                                            <div class="row p-2">
                                                                <ul class="list-unstyled">
                                                                    {{--
                                                                    <li><a href="{{ route('contact',1)}} ">Reading Books</a></li>
                                                                    --}}
                                                                    <li><a href="{{ route('contact',2)}}">Free Consultation</a></li>
                                                                </ul>
                                                                <ul class="list-unstyled">
                                                                    <li><a href="{{ route('contact',3)}}">Bulk Enquiry</a></li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                        <!-- dropdown-mega-menu.// -->
                                                    </li>
                                                </ul>
                            </div>

                            <div class="offcanvas_footer">
                                <span>
                                    <a href="mailto:{{ $setting->email}}"><i class="fa fa-envelope-o"></i> {{ $setting->email}}</a>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--offcanvas menu area end-->

        <header>
            <div class="main_header">
                <div class="header_top">
                    <div class="container">
                        <div class="row align-items-center">
                            <div class="col-lg-6 col-md-6"></div>
                            <div class="col-lg-6">
                                <div class="header_social text-right">
                                    <ul>
                                        <li>
                                            <a href="{{ $setting->twitter}}" target="_blank"><i class="ion-social-twitter"></i></a>
                                        </li>
                                        <li>
                                            <a href="{{ $setting->linked_in}}" target="_blank"><i class="ion-social-linkedin"></i></a>
                                        </li>

                                        <li>
                                            <a href="{{ $setting->facebook}}" target="_blank"><i class="ion-social-facebook"></i></a>
                                        </li>
                                        <li>
                                            <a href="{{ $setting->instagram}}" target="_blank"><i class="ion-social-instagram-outline"></i></a>
                                        </li>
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
                                    <a href="{{ url('/')}}"><img src="{{ asset('images/settings'.'/'.$setting->logo)}} " alt="" /></a>
                                </div>
                            </div>
                            <div class="col-lg-4 col_search">
                                <div class="search_container mobail_s_none">
                                    <form action="{{ route('search')}}" method="POST">
                                        @csrf
                                        <div class="search_box">
                                            <input placeholder="Search here..." name="search" type="text" />
                                            <button type="submit"><span class="lnr lnr-magnifier"></span></button>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <div class="col-lg-4 col-md-6 col-sm-7 col-12">
                                <div class="header_account_area">
                                    @auth @if(Auth::user()->role=='admin')
                                    <div class="header_account_list register user main_menu">
                                        <nav>
                                            <ul>
                                                <li>
                                                    <a class="">{{ Auth()->user()->name }}<i class="fa fa-angle-down"></i></a>
                                                    <ul class="sub_menu">
                                                        <li>
                                                            <a href="{{route('logout')}}"><span>Logout</span></a>
                                                        </li>
                                                    </ul>
                                                </li>
                                            </ul>
                                        </nav>
                                    </div>

                                    @else

                                    <div class="header_account_list register user main_menu">
                                        <nav>
                                            <ul>
                                                <li>
                                                    <a class="">{{ Auth()->user()->name }}<i class="fa fa-angle-down"></i></a>
                                                    <ul class="sub_menu">
                                                        <li>
                                                            <a href="{{route('user.account')}}"><span>Dashboard</span></a>
                                                        </li>
                                                        <li>
                                                            <a href="{{route('user.logout')}}"><span>Logout</span></a>
                                                        </li>
                                                    </ul>
                                                </li>
                                            </ul>
                                        </nav>
                                    </div>

                                    @endif @else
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

                                    <div class="header_account_list mini_cart_wrapper">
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

                                                @if(Helper::getAllProductFromCart()) @foreach(Helper::getAllProductFromCart() as $key=>$data)

                                                <div class="cart_item">
                                                     <div class="cart_img">
                                                         <a href="{{ route('product-detail',$data->product['slug'])}}"> <img src="{{ $data->product ? $data->product->photo_url : asset('images/default/default.png') }} " alt="" /></a>
                                                     </div>
                                                    <div class="cart_info">
                                                        <a href="{{ route('product-detail',$data->product['slug'])}}">
                                                            {{$data->product['title']}} @php $size=App\Models\SizeVariant::find($data->size_id); @endphp @if($data->size_id == NULL) {{ $data->product['size']}} @else {{ $size->weight}} @endif
                                                        </a>
                                                        <p>{{ $data->quantity}} x <span> Rs {{ $data->price}} </span></p>
                                                    </div>

                                                    <div class="cart_remove">
                                                        <a href="{{ route('cart-delete',$data->id)}}"><i class="icon-x"></i></a>
                                                    </div>
                                                </div>
                                                @endforeach @endif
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
                                <div class="main_menu menu_two menu_position">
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
                                    <nav class="navbar navbar-expand-lg navbar-dark">
                                        <div class="container-fluid">
                                            <div class="collapse navbar-collapse" id="main_nav">
                                                <ul class="navbar-nav">
                                                    @foreach($menu as $key=>$cat_info)
                                                        @if($key>2)
                                                            @break
                                                        @endif
                                                        @if($cat_info->child_cat->count()>0)
                                                            <li class="nav-item dropdown has-megamenu megamenu_list dropdownayur" id="123">
                                                                <a class="nav-link dropdown-toggle megamenu-list dropbtna" href="#" data-bs-toggle="dropdown">{{$cat_info->title}}</a>
                                                                <div class="dropdown-menu megamenu dropdown-contenta" id="123" role="menu">
                                                                    @if($cat_info->header_photo)
                                                                        <div class="row g-3">
                                                                            <div class="col-lg-9 col-6">
                                                                                @foreach($cat_info->child_cat as $key=>$sub_menu)
                                                                                    @if($key>33)
                                                                                        @break
                                                                                    @endif
                                                                                    <div class="col-lg-4 col-6">
                                                                                        <div class="col-megamenu">
                                                                                            <ul class="list-unstyled">
                                                                                                <li><a href="{{ route('sub-category',$sub_menu->slug)}}">{{$sub_menu->title}}</a></li>
                                                                                            </ul>
                                                                                        </div>
                                                                                    </div>
                                                                                @endforeach
                                                                            </div>
                                                                            <div class="col-lg-3 col-6">
                                                                                <img src="{{ asset('images/category/menu/'.'/'.$cat_info->header_photo )}}" alt="menu Image" />
                                                                            </div>
                                                                        </div>
                                                                    @else
                                                                        <div class="row g-3">
                                                                            @foreach($cat_info->child_cat as $key=>$sub_menu)
                                                                                @if($key>44)
                                                                                    @break
                                                                                @endif
                                                                                <div class="col-lg-3 col-6">
                                                                                    <div class="col-megamenu">
                                                                                        <ul class="list-unstyled">
                                                                                            <li><a href="{{ route('sub-category',$sub_menu->slug)}}">{{$sub_menu->title}}</a></li>
                                                                                        </ul>
                                                                                    </div>
                                                                                </div>
                                                                            @endforeach
                                                                        </div>
                                                                    @endif
                                                                </div>
                                                                <!-- dropdown-mega-menu.// -->
                                                            </li>
                                                        @else
                                                            <li class="nav-item active megamenu_list"><a class="nav-link" href="{{ route('category',$cat_info->slug)}}">{{$cat_info->title}} </a></li>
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
                                                                        </div>
                                                                        <!-- col-megamenu.// -->
                                                                    </div>
                                                                    <!-- end col-3 -->
                                                                    @endforeach
                                                                </div>
                                                                <!-- end col-3 -->
                                                                <div class="col-lg-3 col-6">
                                                                    <img src="{{ asset('images/settings'.'/'.$setting->brand_image )}}" alt="brand Image" />
                                                                </div>
                                                                @else
                                                                @foreach($brands as $brand)
                                                                <div class="col-lg-3 col-6">
                                                                    <div class="col-megamenu">
                                                                        <ul class="list-unstyled">
                                                                            <li><a href="{{ route('brand',$brand->slug)}}">{{$brand->title}}</a></li>
                                                                        </ul>
                                                                    </div>
                                                                    <!-- col-megamenu.// -->
                                                                </div>
                                                                <!-- end col-3 -->
                                                                @endforeach
                                                                @endif
                                                            </div>
                                                        </div>
                                                        <!-- dropdown-mega-menu.// -->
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
                                                                        </div>
                                                                        <!-- col-megamenu.// -->
                                                                    </div>
                                                                    <!-- end col-3 -->
                                                                    @endforeach
                                                                </div>
                                                                <div class="col-lg-3 col-6">
                                                                    <img src="{{ asset('images/settings'.'/'.$setting->brand_image )}}" alt="brand Image" />
                                                                </div>
                                                                @else
                                                                @foreach($diseases as $disease)
                                                                <div class="col-lg-3 col-6">
                                                                    <div class="col-megamenu">
                                                                        <ul class="list-unstyled">
                                                                            <li><a href="{{ route('health',$disease->id)}}">{{$disease->title}}</a></li>
                                                                        </ul>
                                                                    </div>
                                                                    <!-- col-megamenu.// -->
                                                                </div>
                                                                <!-- end col-3 -->
                                                                @endforeach
                                                                @endif
                                                            </div>
                                                        </div>
                                                        <!-- dropdown-mega-menu.// -->
                                                    </li>
                                                    <li class="nav-item dropdown has-megamenu megamenu_list dropdownmore">
                                                        <a class="nav-link dropdown-toggle more dropbtnm" href="#" data-bs-toggle="dropdown">More</a>
                                                        <div class="dropdown-menu dropdown-contentm dropdown-menu-lg-right" role="menu">
                                                            <div class="row p-2">
                                                                <ul class="list-unstyled">
                                                                    {{--
                                                                    <li><a href="{{ route('contact',1)}} ">Reading Books</a></li>
                                                                    --}}
                                                                    <li><a href="{{ route('contact',2)}}">Free Consultation</a></li>
                                                                </ul>
                                                                <ul class="list-unstyled">
                                                                    <li><a href="{{ route('contact',3)}}">Bulk Enquiry</a></li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                        <!-- dropdown-mega-menu.// -->
                                                    </li>
                                                </ul>
                                            </div>
                                            <!-- navbar-collapse.// -->
                                        </div>
                                        <!-- container-fluid.// -->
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

        {{--
        @if(Session::has('success'))
        <div class="row">
            <div class="col-md-12">
                <p class="success {{ Session::get('alert-sucess', 'alert-sucess') }} fade-message ">{{ Session::get('success') }}</p>
            </div>
        </div>
        @endif 
        --}}
        {{-- @if(Session::has('error'))
        <div class="row">
            <div class="col-md-12">
                <p class="alert {{ Session::get('alert-danger', 'alert-danger') }} fade-message">{{ Session::get('error') }}</p>
            </div>
        </div>
        @endif  --}}
        @section('content') @show

        <div class="footer-logos">
            <div class="container">
                <div class="row">
                    <div class="col-3">
                        <img src="{{ asset('images/bottom1.jpg') }}" />
                    </div>

                    <div class="col-3">
                        <img src="{{ asset('images/bottom2.jpg') }}" />
                    </div>

                    <div class="col-3">
                        <img src="{{ asset('images/bottom3.jpg') }}" />
                    </div>

                    <div class="col-3">
                        <img src="{{ asset('images/bottom4.jpg') }}" />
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
                                    <a href="{{ url('/')}}"><img src="{{ asset('images/settings'.'/'.$setting->bottom_logo)}}" alt="" /></a>
                                </div>

                                <p><span>Address:</span>AMF ENTERPRISES, {{ $setting->address}}</p>
                                <p><span>Email:</span> <a href="mailto:{{ $setting->email}}">{{ $setting->email}}</a></p>
                                <p><span>Call us:</span> <a href="tel:{{ $setting->phone}}">{{ $setting->phone}}</a></p>
                            </div>
                        </div>

                        <div class="col-lg-2 col-md-3 col-sm-5">
                            <div class="widgets_container widget_menu">
                                <h3>Brand</h3>
                                <div class="footer_menu">
                                    <ul>
                                        @if($brands) @foreach($brands as $key=>$data) @if($key==6) @break @endif
                                        <li><a href="{{ route('brand',$data->slug)}}">{{ $data->title}}</a></li>
                                        @endforeach @endif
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
                                        @if($information) @foreach($information as $data)
                                        <li><a href="{{ route('information',$data->slug)}}">{{ $data->title}}</a></li>
                                        @endforeach @endif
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
                                        @if($help) @foreach($help as $data)
                                        <li><a href="{{ route('information',$data->slug)}}">{{ $data->title}}</a></li>
                                        @endforeach @endif
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-8">
                            <div class="widgets_container widget_newsletter">
                                <h3>Sign up newsletter</h3>
                                {{--
                                <p class="footer_desc">Get updates by subscribe our weekly newsletter</p>
                                --}}
                                <div class="subscribe_form">
                                    <form id="subscribeForm" class="mc-form footer-newsletter">
                                        @CSRF
                                        <input id="email" name="email" type="email" autocomplete="off" placeholder="Enter you email" required />
                                        <button id="mc-submit" type="submit">Subscribe</button>
                                    </form>
                                    <!-- mailchimp-alerts Start -->
                                    <div class="mailchimp-alerts text-centre">
                                        <div class="mailchimp-submitting"></div>
                                        <!-- mailchimp-submitting end -->
                                        <div class="mailchimp-success"></div>
                                        <!-- mailchimp-success end -->
                                        <div class="mailchimp-error"></div>
                                        <!-- mailchimp-error end -->
                                    </div>
                                    <!-- mailchimp-alerts end -->
                                </div>
                            </div>
                            <div class="footer_social">
                                <ul>
                                    <li>
                                        <a href="{{ $setting->twitter}}" target="_blank"><i class="ion-social-twitter"></i></a>
                                    </li>
                                    <li>
                                        <a href="{{ $setting->linked_in}}" target="_blank"><i class="ion-social-linkedin"></i></a>
                                    </li>

                                    <li>
                                        <a href="{{ $setting->facebook}}" target="_blank"><i class="ion-social-facebook"></i></a>
                                    </li>
                                    <li>
                                        <a href="{{ $setting->instagram}}" target="_blank"><i class="ion-social-instagram-outline"></i></a>
                                    </li>
                                </ul>
                            </div>
                            <div class="footer_payment mt-4">
                                <ul>
                                    <li>
                                        <a href="#"><img src="{{ asset('frontend/img/icon/paypal1.jpg')}} " alt="" /></a>
                                    </li>
                                    <li>
                                        <a href="#"><img src="{{ asset('frontend/img/icon/paypal2.jpg')}} " alt="" /></a>
                                    </li>
                                    <li>
                                        <a href="#"><img src="{{ asset('frontend/img/icon/paypal3.jpg')}} " alt="" /></a>
                                    </li>
                                    <li>
                                        <a href="#"><img src="{{ asset('frontend/img/icon/paypal4.jpg')}} " alt="" /></a>
                                    </li>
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
                                <p>Copyright © 2021 <a href="{{ URL('/')}}">AMF ENTERPRISES,</a> . All Rights Reserved. Design by: <a href="https://babvipdevelopers.com" target="_blank">Babvip Developers</a></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
        <!--footer area end-->

        <!-- JS
============================================ -->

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

        <script src="https://checkout.razorpay.com/v1/checkout.js"></script>

        <script src="https://ajax.aspnetcdn.com/ajax/jquery.validate/1.11.1/jquery.validate.min.js"></script>
        <!-- Main JS -->
        <script src="{{ asset('frontend/js/main.js')}}"></script>

        <!-- Toastr JS -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
        <script>
            $(document).ready(function() {
                toastr.options = {
                    "closeButton": true,
                    "progressBar": true,
                    "positionClass": "toast-top-right",
                    "preventDuplicates": true,
                    "timeOut": "5000",
                    "escapeHtml": false
                };

                @if(Session::has('success'))
                    var successMessage = "<strong>{{ Session::get('success') }}</strong>";
                    toastr.success(successMessage);
                @endif

                @if(Session::has('error'))
                    var errorMessage = "<strong>{{ Session::get('error') }}</strong>";
                    toastr.error(errorMessage);
                @endif

                @if($errors->any())     
                    @foreach($errors->all() as $error)
                        toastr.error("<strong>{{ $error }}</strong>");
                    @endforeach
                @endif
            });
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
            $("document").ready(function () {
                $(".color.1").on("click", function () {
                    $(".color.1").removeClass("selected");
                    $(this).addClass("selected");

                    price = $(this).data("price");
                    sale_price = $(this).data("sale-price");
                    weight = $(this).data("weight");

                    if (sale_price && sale_price != price) {
                        discount = price - sale_price;
                        discount_per = Math.round((discount / sale_price) * 100);
                        $("#ml").text(weight);
                        $("#discount").text(discount_per);
                        $("#product_old_price").text(price);
                        $("#sale_price").text(sale_price);
                    } else {
                        $("#ml").text(weight);
                        $("#sale_price").text(price);
                    }
                    //document.getElementById("main_size_id").value = size_id;

                    /*image_id = $(this).data('attr');
				price = $(this).data('variant_price');
				sale_price = $(this).data('sale-price');
				size_id = $(this).data('size-id');
				size = $(this).data('size');
				weight = $(this).data('weight');
				
				alert(size_id);
				off_price=price-sale_price;
				id='a#thumb_'+image_id;
				$(id).trigger("click") ;
				document.getElementById("demo").innerHTML = "Rs "+price;
				document.getElementById("sale_price").innerHTML = "Rs "+sale_price;
				document.getElementById("off_price").innerHTML = "( Rs "+off_price+" off )";
				document.getElementById("ml").innerHTML = "("+size+")"; 
				document.getElementById("mg").innerHTML = "("+weight+")"; 
				document.getElementById("main_size_id").value = size_id; 
				*/
                });
            });
        </script>
        <script>
            $(function () {
                setTimeout(function () {
                    $(".fade-message").slideUp(3000).delay(2000);
                });
            });
        </script>
        <script type="text/javascript">
            $(document).ready(function() {
                $("#subscribeForm").validate({
                    rules: {
                        email: {
                            required: true,
                            email: true
                        }
                    },
                    messages: {
                        email: {
                            required: "Please enter your email address.",
                            email: "Please enter a valid email address."
                        }
                    },
                    errorPlacement: function(error, element) {
                        // Do not append error inline to avoid breaking the UI layout
                    },
                    invalidHandler: function(event, validator) {
                        var errors = validator.numberOfInvalids();
                        if (errors) {
                            var message = validator.errorList[0].message;
                            toastr.error(message);
                        }
                    },
                    submitHandler: function(form, event) {
                        event.preventDefault();
                        let email = $("#email").val();
                        $.ajax({
                            url: "{{ route('subscribe')}}",
                            type: "POST",
                            data: {
                                _token: "{{ csrf_token() }}",
                                email: email,
                            },
                            success: function (response) {
                                if (response.success) {
                                    $("#subscribeForm").trigger("reset");
                                    toastr.success(response.success);
                                } else if (response.error) {
                                    toastr.error(response.error);
                                }
                            },
                            error: function() {
                                toastr.error("Please try again!");
                            }
                        });
                    }
                });
            });
        </script>
        <script type="text/javascript">
            $(document).ready(function () {
                $("#reviewForm").on("click", function (event) {
                    event.preventDefault();
                    var rate = $("input[type = 'radio']:checked").val();

                    var name = $("#name").val();

                    var email = $("#email").val();
                    var message = $("#review-text").val();
                    var slug = $("#slug").val();
                    $.ajax({
                        url: "/product/" + slug + "/review",
                        type: "POST",
                        data: {
                            _token: "{{ csrf_token() }}",

                            rating: rate,
                            name: name,
                            email: email,
                            message: message,
                            slug: slug,
                        },
                        success: function (response) {
                            $("#form_id").trigger("reset");
                            alert("Thanks For Your Feedback!");
                            console.log(response);
                        },
                    });
                });
            });
        </script>
        <script type="text/javascript">
            $(document).ready(function () {
                var owl = $("#owl-carousel");
                owl.owlCarousel({
                    items: 6,
                    loop: true,

                    autoplay: true,
                    autoplayTimeout: 0,
                    autoplaySpeed: 3000,
                    autoplayHoverPause: true,
                });
            });
        </script>

        <script>
            $("document").ready(function () {
                $(".marquee").marquee({
                    speed: 5000,
                    gap: 50,
                    delayBeforeStart: 0,
                    direction: "right",
                    duplicated: true,
                    pauseOnHover: true,
                });
            });
        </script>
        <a href="https://api.whatsapp.com/send?phone=918791311397&text=Hello, AyurMedFit" target="_blank" class="whats-app">
            <i class="fa fa-whatsapp"></i>
        </a>
        @if(config('services.tawkto.widget_url') || (config('services.tawkto.property_id') && config('services.tawkto.widget_id')))
        <script type="text/javascript">
            var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
            (function(){
                var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
                s1.async=true;
                s1.src='{{ config('services.tawkto.widget_url') ?: 'https://embed.tawk.to/' . config('services.tawkto.property_id') . '/' . config('services.tawkto.widget_id') }}';
                s1.charset='UTF-8';
                s1.setAttribute('crossorigin','*');
                s0.parentNode.insertBefore(s1,s0);
            })();
        </script>
        @endif
    </body>
</html>
