@extends('frontend.layout.master')
@section('content')

<section class="information_section color_two mt-50 mb-50">
       
            <h1 style="">{{ $information->title }}</h1>
			<p class="mt-30">
			{!! htmlspecialchars_decode(urldecode(urldecode(urldecode($information->description)))) !!}
			</p>
             
           
</section>
@endsection