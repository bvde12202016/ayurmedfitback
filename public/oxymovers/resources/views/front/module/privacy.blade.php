@extends('front.layout.master')
@section('content')
<div class="text">
	<div class="container-fluid">
		<div class="row">
            <div class="mv_page_heading hf">
				<h3>Privacy & Policy</h3>
				<p class="m_b_5">Separated they live in Bookmarksgrove right at the coast of the Semantics, a large language ocean.</p>
			</div>
		</div>
    </div>
	 <div class="privacy">
                  <div class="container">
                   <div class="row">
                       <div class="col">
					   @foreach($policy as $privacy)
                           <br>
                           <div class="strip">
                            <p>{{ $privacy->title}}</p>
                            </div><br>
                           <p>
                            {!! urldecode(urldecode(urldecode(htmlspecialchars_decode($privacy->description)))) !!}</p>
							
						@endforeach
                           




                       </div>
                   </div>
                  </div>  </div>
				  @endsection