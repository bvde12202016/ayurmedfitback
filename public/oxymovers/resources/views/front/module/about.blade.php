@extends('front.layout.master')
@section('content')
<div class="text">
	<div class="container-fluid">
		<div class="row">
            <div class="mv_page_heading hf">
				<h3>About Us</h3>
				<p class="m_b_5">Separated they live in Bookmarksgrove right at the coast of the Semantics, a large language ocean.</p>
			</div>
		</div>
    
      
	</div>
</div>
       <div class="mv_lightgray_wrapper" data-scroll-index='1'>
		<div class="container">
			<div class="row">
				<div class="col-lg-8 col-md-8 col-sm-12 col-xs-12 col-lg-offset-2 col-md-offset-2">
					
				</div>
			</div>
			<div class="row">
				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
					<div class="mv_aboutus1">
						@if($setting)
						<p>{!! urldecode(urldecode(urldecode(htmlspecialchars_decode($setting->description)))) !!}</p>
					@endif
					</div>
				</div>
			</div>
		</div>
	</div>
	
	
		@endsection