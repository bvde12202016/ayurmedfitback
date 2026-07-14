<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title> Movers and Packers</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta name="description" content="">
    <meta name="keywords" content="Packaging & Storage services, Ground Transport, Warehousing, Movers, and Packers Service, office movers">
    <meta name="author" content="">
    <meta name="MobileOptimized" content="320">
    <!--srart theme style -->
    <link href="{{ asset('css/bootstrap.css')}}" rel="stylesheet" type="text/css">
    <link href="{{ asset('css/bootstrap-datepicker.min.css')}}" rel="stylesheet" type="text/css">
    <link href="{{ asset('css/animate.css')}}" rel="stylesheet" type="text/css">
	<link href="https://fonts.googleapis.com/css?family=Muli" rel="stylesheet">
    <link href="{{ asset('css/font-awesome.css')}}" rel="stylesheet" type="text/css">
    <link href="{{ asset('css/fonts.css')}}" rel="stylesheet" type="text/css">
	<link href="{{ asset('js/plugins/owl/owl.carousel.css')}}" rel="stylesheet" type="text/css">
    <link href="{{ asset('js/plugins/magnific_popup/magnific-popup.css')}}" rel="stylesheet" type="text/css">
    <link href="{{ asset('css/style.css')}}" rel="stylesheet" type="text/css">
    <!-- end theme style -->
    <!-- favicon links -->
</head>
<body>
<div class="mv_model_btn mv_model_quote">
<a href="javascript:;" class="call_back" data-toggle="modal" data-target="#quote">Get A Quote</a>
</div>

@php 
$settings=DB::table('settings')->first();
@endphp
<!-- Modal -->
<div class="mp_model mp_model_two">
	<div class="modal right fade" id="quote" role="dialog">
		<div class="modal-dialog">
		  <div class="modal-content">
			<div class="modal-header">
			  <button type="button" class="close" data-dismiss="modal">&times;</button>
			  <h4 class="modal-title">Get a free moving quote</h4>
			</div>
			<div class="mp_login">
			<form action="{{ route('quote')}}" method="POST">
			@csrf
				<div class="form-group">
					<label><i class="fa fa-map-marker" aria-hidden="true"></i>From</label>
					<input type="text" name="from" class="form-control" placeholder="Enter a City or Location">
				</div>	
				<div class="form-group">
					<label><i class="fa fa-map-marker" aria-hidden="true"></i>To</label>
					<input type="text" name="to" class="form-control" placeholder="Enter a City or Location">
				</div>
				<div class="form-group">
					<label><i class="fa fa-user" aria-hidden="true"></i>Name</label>
					<input type="text" name="name" class="form-control" placeholder="Enter Your Name">
				</div>
				<div class="form-group">
					<label><i class="fa fa-mobile" aria-hidden="true"></i>Mobile</label>
					<input type="text" name="mobile" class="form-control" placeholder="Enter Your Number">
				</div>
				<div class="form-group">
					<label><i class="fa fa-envelope" aria-hidden="true"></i>Email</label>
					<input type="text" name="email" class="form-control" placeholder="Enter Your Email">
				</div>
				<div class="form-group">
					<label></label>
					<button type="submit" class="mv_btn">Submit</button>
				</div>
				</form>
			</div>
		  </div>
		</div>
	</div>
</div>
<!-- Modal -->


<div id="mv_preloader_wrapper">
	<div id="mv_preloader_box">
		<div class="sk-cube-grid">
			<div class="sk-cube sk-cube1"></div>
			<div class="sk-cube sk-cube2"></div>
			<div class="sk-cube sk-cube3"></div>
			<div class="sk-cube sk-cube4"></div>
			<div class="sk-cube sk-cube5"></div>
			<div class="sk-cube sk-cube6"></div>
			<div class="sk-cube sk-cube7"></div>
			<div class="sk-cube sk-cube8"></div>
			<div class="sk-cube sk-cube9"></div>
		</div>
	</div>
</div>
<div class="mv_mainwrapper">
	<div class="mv_topheader">
		<div class="container">
			<div class="row">
				<div class="col-lg-3 col-md-3 col-sm-4 col-xs-12">
					<div class="mv_logo">
						<a href="#"><img src="images/logo-house.png" class="img-responsive" alt="movers-and-packers-logo"></a>
						<button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1" aria-expanded="false">
							<span class="sr-only">Toggle navigation</span>
							<span class="icon-bar"></span>
							<span class="icon-bar"></span>
							<span class="icon-bar"></span>
						</button>
					</div>
				</div>
				<div class="col-lg-9 col-md-9 col-sm-8 col-xs-12">
					<div class="mv_menu">
						<div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
							<ul class="nav navbar-nav">
								<li><a id="1" @if(URL::current()==route('home')) class="active" @endif href="{{ route('home')}}" >Home </a></li>
								<li><a id="2" @if(URL::current()==route('about-us')) class="active" @endif href= "{{ route('about-us')}}">About</a></li>
								<li><a id="3"  @if(URL::current()==route('privacy')) class="active" @endif href= "{{ route('privacy')}}">Privacy</a></li>
								<li><a id="4" @if(URL::current()==route('contact')) class="active" @endif href= "{{ route('contact')}}">Contact</a></li>
							</ul>
							<!--<div class="mv_search_wrapper">
								<div class="mv_search_icon"><span></span></div>
								<div class="mv_search_form">
									<form>
										<input type="text" class="form-control mv_search" placeholder="Search..">
									</form>
								</div>
							</div>-->
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	
	
	@section('content')
	@show
	
	<div class="mv_footer_wrapper">
		<div class="container">
			<div class="row">
			@if($settings)
				<div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
					<div class="mv_footerdiv1">
						<div class="mv_footer_logo">
							<a href="#"><img src="images/logo-house.png" class="img-responsive" alt="movers-footer-logo"></a>
						</div>
						<p>Even the all-powerful Pointing has no control about the blind tex it is almost unorthographic life One day however.</p>
						<div class="mv_footer_social_link">
							<ul>
								<li><a href="{{ $settings->fb_link}}" target="_blank"><i class="fa fa-facebook icon"></i></a></li>
								<li><a href="{{ $settings->twitter_link}}" target="_blank"><i class="fa fa-twitter icon"></i></a></li>
								<li><a href="{{ $settings->linked_in_link}}" target="_blank"><i class="fa fa-linkedin icon"></i></a></li>
								<li><a href="{{ $settings->instagram_link}}" target="_blank"><i class="fa fa-instagram icon"></i></a></li>
							</ul>
						</div>
					</div>
				</div>
				<div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
					<div class="mv_footerdiv">
						
					</div>
				</div>
				<div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
					<div class="mv_footerdiv">
						
					</div>
				</div>
				
				<div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
					<div class="mv_footerdiv">
						<h3>contact Us</h3>
						<ul>
							<li><p><i class="fa fa-map-o"></i> {{ $settings->address}}</p></li>
							<li><a href="mailto:info@mover.com"><i class="fa fa-envelope"></i> {{ $settings->email}}</a></li>
							<li><a href="tel:{{ $settings->phone_no}}"><i class="fa fa-volume-control-phone"></i> {{ $settings->phone_no}}</a></li>
						</ul>
					</div>
				</div>
				@endif
			</div>
			<div class="row">
				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
					<div class="mv_copyright">
						<p>&copy; 2019 <a href="#">Move & Co</a> All rights reserved. </p>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<!--script start-->
<script src="{{ asset('js/jquery.min.js')}}"></script>
<script src="{{ asset('js/bootstrap.min.js')}}"></script>
<script src="{{ asset('js/bootstrap-datepicker.min.js')}}"></script>
<script src="{{ asset('js/plugins/owl/owl.carousel.js')}}"></script>
<script src="{{ asset('js/plugins/magnific_popup/jquery.magnific-popup.min.js')}}"></script>
<script src="{{ asset('js/countto/jquery.appear.js')}}"></script>
<script src="{{ asset('js/countto/jquery.countTo.js')}}"></script>
<script src="{{ asset('js/custom.js')}}"></script>

<script src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google.maps_api_key') }}&amp;callback=initMap" async defer></script>
    <!--<script>
        function initMap() {
            var map;
            var bounds = new google.maps.LatLngBounds();
            var markers = [
                ['London Eye, London', 22.298341, 70.797055],
                ['Palace of Westminster, London', 22.296410, 70.794561]
            ];
            var mapOptions = {
                mapTypeId: 'roadmap',
                scrollwheel: false,
                zoom: 8
            };
            var map = new google.maps.Map(document.getElementById('real_map'), mapOptions);
            map.setTilt(45);

            // Info Window Content
            var infoWindowContent = [
                ['<div class="map_info_wrapper">' +
                    '<div class="map_img_wrapper">' +
                    '<img  src="" alt="">' +
                    '<div class="tag_sale">sale</div>' +
                    '<div class="tag_price">$24000</div>' +
                    '</div>' +
                    '<div class="map_detail">' +
                    '<div class="map_content">' +
                    '<h5><a href="#">Apartments for sale</a></h5>' +
                    '<p>Curabitur tortor. Pellentesque nibhat at aenem quamn scelerisque semico saroudr dolora ecens mattis.</p>' +
                    '</div>' +
                    '<ul>' +
                    '<li><i class="flaticon-drawing18"></i>750 SQFT</li>' +
                    '<li><i class="flaticon-bathtub3"></i>2 bath</li>' +
                    '<li><i class="flaticon-bed40"></i>2 beds</li>' +
                    '</ul>' +
                    '</div>' +
                    '</div>'
                ],
                ['<div class="map_info_wrapper">' +
                    '<div class="map_img_wrapper">' +
                    '<img  src="" alt="">' +
                    '<div class="tag_sale">sale</div>' +
                    '<div class="tag_price">$24000</div>' +
                    '</div>' +
                    '<div class="map_detail">' +
                    '<div class="map_content">' +
                    '<h5><a href="#">Apartments for sale</a></h5>' +
                    '<p>Curabitur tortor. Pellentesque nibhat at aenem quamn scelerisque semico saroudr dolora ecens mattis.</p>' +
                    '</div>' +
                    '<ul>' +
                    '<li><i class="flaticon-drawing18"></i>750 SQFT</li>' +
                    '<li><i class="flaticon-bathtub3"></i>2 bath</li>' +
                    '<li><i class="flaticon-bed40"></i>2 beds</li>' +
                    '</ul>' +
                    '</div>' +
                    '</div>'
                ]
            ];

            // Display multiple markers on a map
            var infoWindow = new google.maps.InfoWindow(),
                marker, i;
            // Loop through our array of markers & place each one on the map  
            for (i = 0; i < markers.length; i++) {
                var position = new google.maps.LatLng(markers[i][1], markers[i][2]);
                bounds.extend(position);
                marker = new google.maps.Marker({
                    position: position,
                    map: map,
                    icon: 'images/favicon.png',
                    title: markers[i][0]
                });
                // Allow each marker to have an info window    
                google.maps.event.addListener(marker, 'click', (function(marker, i) {
                    return function() {
                        infoWindow.setContent(infoWindowContent[i][0]);
                        infoWindow.open(map, marker);
                    }
                })(marker, i));
                // Automatically center the map fitting all markers on the screen
                map.fitBounds(bounds);
            }

        }
    </script>-->
    <script>
		$(window).scroll(function() {    
		var scroll = $(window).scrollTop();
			if (scroll >= 100) {
				$(".mv_topheader").addClass("darkHeader");
			}
			else {
				$(".mv_topheader").removeClass("darkHeader");
			}
		});
    </script>
	
	
	 

<!--script end-->
</body>

<!-- Mirrored from templatebundle.net/templates/mover-and-packers-html-template/ by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 15 Mar 2021 07:56:32 GMT -->
</html>