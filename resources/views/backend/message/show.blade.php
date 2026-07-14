@extends('backend.layouts.master')
@section('main-content')
<div class="card">
  <h5 class="card-header">Message</h5>
  <div class="card-body">
    @if($message)
        @if($message->photo)
        <img src="{{$message->photo}}" class="rounded-circle " style="margin-left:44%;">
        @else 
        <img src="{{asset('backend/img/avatar.png')}}" class="rounded-circle " style="margin-left:44%;">
        @endif
        <div class="py-4">From: <br>
           Name :{{$message->name}}<br>
           Email :{{$message->email}}<br>
           Phone :{{$message->phone}}
        </div>
		@if($message->prescription)
			@php
				$isPublicFile = file_exists(public_path('images/prescription/'.$message->id.'/'.$message->prescription));
				$filePath = $isPublicFile ? asset('images/prescription/'.$message->id.'/'.$message->prescription) : asset('storage/prescription/'.$message->id.'/'.$message->prescription);
			@endphp
			<a href="{{ $filePath }}" download class="btn btn-primary btn-sm"><i class="fa fa-download"></i> Download Prescription</a>
		@endif
        <hr/>
  <h5 class="text-center" style="text-decoration:underline"><strong>Subject :</strong> {{$message->subject}}</h5>
        <p class="py-5">{{$message->message}}</p>

    @endif

  </div>
</div>
@endsection