@extends('backend.layouts.master')

@section('main-content')

<div class="card">
    <h5 class="card-header">Settings</h5>
    <div class="card-body">
    <form method="post" action="{{ route('admin.settings.update',$setting->id)}}" enctype="multipart/form-data">
        @csrf 
       @method('PATCH') 
        {{-- {{dd($data)}} --}}
        

        <div class="form-group">
          <label for="address" class="col-form-label">Company Name <span class="text-danger">*</span></label>
          <input type="text" class="form-control" name="title" value="{{ $setting->title}}" required >
          @error('title')
          <span class="text-danger">{{$message}}</span>
          @enderror
        </div>
		<div class="form-group">
          <label for="inputPhoto" class="col-form-label">Logo <span class="text-danger">*</span></label>
          <div class="input-group">
              
          <input type="file" id="thumbnail1" class="form-control-file" type="text" name="logo"  >
        </div>
        <div id="holder1" style="margin-top:15px;max-height:100px;"></div>

          @error('logo')
          <span class="text-danger">{{$message}}</span>
          @enderror
        </div>

        

        <div class="form-group">
          <label for="address" class="col-form-label">Address <span class="text-danger">*</span></label>
          <input type="text" class="form-control" name="address" value="{{ $setting->address}}" required >
          @error('address')
          <span class="text-danger">{{$message}}</span>
          @enderror
        </div>
        <div class="form-group">
          <label for="email" class="col-form-label">Email <span class="text-danger">*</span></label>
          <input type="email" class="form-control" name="email" value="{{ $setting->email}}" required >
          @error('email')
          <span class="text-danger">{{$message}}</span>
          @enderror
        </div>
        <div class="form-group">
          <label for="phone" class="col-form-label">Phone Number <span class="text-danger">*</span></label>
          <input type="text" class="form-control" name="phone_no" value="{{ $setting->phone_no}}" required >
          @error('phone_no')
          <span class="text-danger">{{$message}}</span>
          @enderror
        </div>
		
		
		<div class="form-group">
          <label for="phone" class="col-form-label">Facebook Link<span class="text-danger">*</span></label>
          <input type="text" class="form-control" name="fb_link" value="{{ $setting->fb_link}}" >
          @error('fb_link')
          <span class="text-danger">{{$message}}</span>
          @enderror
        </div>
		
		<div class="form-group">
          <label for="phone" class="col-form-label">Twitter Link<span class="text-danger">*</span></label>
          <input type="text" class="form-control" name="twitter_link" value="{{ $setting->twitter_link}}"  >
          @error('twitter_link')
          <span class="text-danger">{{$message}}</span>
          @enderror
        </div>
		
		<div class="form-group">
          <label for="phone" class="col-form-label">Linked In Link<span class="text-danger">*</span></label>
          <input type="text" class="form-control" name="linked_in_link" value="{{ $setting->linked_in_link}}"  >
          @error('linked_in_link')
          <span class="text-danger">{{$message}}</span>
          @enderror
        </div>
		
		<div class="form-group">
          <label for="phone" class="col-form-label">Instagram Link<span class="text-danger">*</span></label>
          <input type="text" class="form-control" name="instagram_link" value="{{ $setting->instagram_link}}"  >
          @error('instagram_link')
          <span class="text-danger">{{$message}}</span>
          @enderror
        </div>
		
		<div class="form-group">
          <label for="phone" class="col-form-label">Contact Person Name 1<span class="text-danger">*</span></label>
          <input type="text" class="form-control" name="contact_person_1" value="{{ $setting->contact_person_2}}"  >
          @error('contact_person_1')
          <span class="text-danger">{{$message}}</span>
          @enderror
        </div>
		
		<div class="form-group">
          <label for="phone" class="col-form-label">Contact Person Name 2</label>
          <input type="text" class="form-control" name="contact_person_2" value="{{ $setting->contact_person_2}}"  >
          @error('contact_person_2')
          <span class="text-danger">{{$message}}</span>
          @enderror
        </div>
		
		<div class="form-group">
          <label for="phone" class="col-form-label">Contact Person Name 3</label>
          <input type="text" class="form-control" name="contact_person_3" value="{{ $setting->contact_person_3}}"  >
          @error('contact_person_3')
          <span class="text-danger">{{$message}}</span>
          @enderror
        </div>
		
		
		
        <div class="form-group">
          <label for="description" class="col-form-label">About Description </label>
          <textarea class="form-control" id="description" name="description">{{ urldecode(urldecode(urldecode($setting->description)))}}</textarea>
          @error('description')
          <span class="text-danger">{{$message}}</span>
          @enderror
        </div>
		
        <div class="form-group mb-3">
           <button class="btn btn-success" type="submit">Update</button>
        </div>
      </form>
    </div>
</div>
	
@endsection

@push('styles')
<link rel="stylesheet" href="{{asset('backend/summernote/summernote.min.css')}}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/css/bootstrap-select.css" />

@endpush
@push('scripts')
<script src="/vendor/laravel-filemanager/js/stand-alone-button.js"></script>
<script src="{{asset('backend/summernote/summernote.min.js')}}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/js/bootstrap-select.min.js"></script>

<script>
    

	$(document).ready(function() {
      $('#description').summernote({
        placeholder: "Write detail description.....",
          tabsize: 2,
          height: 150
      });
    });
</script>
@endpush