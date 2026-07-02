@extends('backend.layouts.master')
@section('title','OXY MOVERS')
@section('main-content')
<div class="container-fluid">
   

    <!-- Content Row -->
<div class="row">



	<div class="tab">
	  <button class="tablinks active" onclick="openCity(event, 'home')">Home</button>
	  <button class="tablinks" onclick="openCity(event, 'settings')">Settings</button>
	  <button class="tablinks" onclick="openCity(event, 'contact')">Contact Us</button>
	</div>

	<div id="home" class="tabcontent" style="display: block;">
	  <h3>Home</h3>
	  <p>London is the capital city of England.</p>
	</div>

	<div id="settings" class="tabcontent">
	  <div class="card">
    <h5 class="card-header">Settings</h5>
    <div class="card-body">
    <form method="post" action="" enctype="multipart/form-data">
        @csrf 
        {{-- @method('PATCH') --}}
        {{-- {{dd($data)}} --}}
        

        <div class="form-group">
          <label for="inputPhoto" class="col-form-label">Logo <span class="text-danger">*</span></label>
          <div class="input-group">
              
          <input type="file" id="thumbnail1" class="form-control-file" type="text" name="logo" >
        </div>
        <div id="holder1" style="margin-top:15px;max-height:100px;"></div>

          @error('logo')
          <span class="text-danger">{{$message}}</span>
          @enderror
        </div>

        

        <div class="form-group">
          <label for="address" class="col-form-label">Address <span class="text-danger">*</span></label>
          <input type="text" class="form-control" name="address" required >
          @error('address')
          <span class="text-danger">{{$message}}</span>
          @enderror
        </div>
        <div class="form-group">
          <label for="email" class="col-form-label">Email <span class="text-danger">*</span></label>
          <input type="email" class="form-control" name="email" required >
          @error('email')
          <span class="text-danger">{{$message}}</span>
          @enderror
        </div>
        <div class="form-group">
          <label for="phone" class="col-form-label">Phone Number <span class="text-danger">*</span></label>
          <input type="text" class="form-control" name="phone_no" required >
          @error('phone_no')
          <span class="text-danger">{{$message}}</span>
          @enderror
        </div>
		
		
		<div class="form-group">
          <label for="phone" class="col-form-label">Facebook Link<span class="text-danger">*</span></label>
          <input type="text" class="form-control" name="fb_link" required >
          @error('fb_link')
          <span class="text-danger">{{$message}}</span>
          @enderror
        </div>
		
		<div class="form-group">
          <label for="phone" class="col-form-label">Twitter Link<span class="text-danger">*</span></label>
          <input type="text" class="form-control" name="twitter_link" required >
          @error('twitter_link')
          <span class="text-danger">{{$message}}</span>
          @enderror
        </div>
		
		<div class="form-group">
          <label for="phone" class="col-form-label">Linked In Link<span class="text-danger">*</span></label>
          <input type="text" class="form-control" name="linked_in_link" required >
          @error('linked_in_link')
          <span class="text-danger">{{$message}}</span>
          @enderror
        </div>
		
		<div class="form-group">
          <label for="phone" class="col-form-label">Instagram Link<span class="text-danger">*</span></label>
          <input type="text" class="form-control" name="instagram_link" required >
          @error('instagram_link')
          <span class="text-danger">{{$message}}</span>
          @enderror
        </div>
		
		<div class="form-group">
          <label for="phone" class="col-form-label">Contact Person Name 1<span class="text-danger">*</span></label>
          <input type="text" class="form-control" name="contact-person-1" required >
          @error('contact-person-1')
          <span class="text-danger">{{$message}}</span>
          @enderror
        </div>
		
		<div class="form-group">
          <label for="phone" class="col-form-label">Contact Person Name 2</label>
          <input type="text" class="form-control" name="contact-person-2" required >
          @error('contact-person-2')
          <span class="text-danger">{{$message}}</span>
          @enderror
        </div>
		
		<div class="form-group">
          <label for="phone" class="col-form-label">Contact Person Name 3</label>
          <input type="text" class="form-control" name="contact-person-3" required >
          @error('contact-person-3')
          <span class="text-danger">{{$message}}</span>
          @enderror
        </div>
		
		<div class="form-group">
          <label for="phone" class="col-form-label">About Heading</label>
          <input type="text" class="form-control" name="about-heading"  >
          @error('about-heading')
          <span class="text-danger">{{$message}}</span>
          @enderror
        </div>
		
		
		
        <div class="form-group">
          <label for="description" class="col-form-label">About Description </label>
          <textarea class="form-control" id="description" name="description"></textarea>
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
	</div>

	<div id="contact" class="tabcontent">
	  <h3>Contact Us</h3>
	  <p>Tokyo is the capital of Japan.</p>
	</div>
      
</div>
   
@endsection

<script>
function openCity(evt, cityName) {
  var i, tabcontent, tablinks;
  tabcontent = document.getElementsByClassName("tabcontent");
  for (i = 0; i < tabcontent.length; i++) {
    tabcontent[i].style.display = "none";
  }
  tablinks = document.getElementsByClassName("tablinks");
  for (i = 0; i < tablinks.length; i++) {
    tablinks[i].className = tablinks[i].className.replace(" active", "");
  }
  document.getElementById(cityName).style.display = "block";
  evt.currentTarget.className += " active";
}
</script>