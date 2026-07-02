@extends('backend.layouts.master')
@section('main-content')
<style>
   body {font-family: Arial;}
   /* Style the tab */
   .tab {
   overflow: hidden;
   border: 1px solid #ccc;
   background-color: #f1f1f1;
   }
   /* Style the buttons inside the tab */
   .tab button {
   background-color: inherit;
   float: left;
   border: none;
   outline: none;
   cursor: pointer;
   padding: 14px 16px;
   transition: 0.3s;
   font-size: 17px;
   }
   /* Change background color of buttons on hover */
   .tab button:hover {
   background-color: #ddd;
   }
   /* Create an active/current tablink class */
   .tab button.active {
   background-color: #ccc;
   }
   /* Style the tab content */
   .tabcontent {
   display: none;
   padding: 6px 12px;
   border: 1px solid #ccc;
   border-top: none;
   }
   

span a {
    float: right;
	    color: #fff;
    background-color: #900202e0;
    padding: 10px;
    border-radius: 68%;
    position: relative;
    margin-top: 0px;
	    text-decoration: none;
    /* margin-left: 5000px; */
}
span a:hover {
   float: right;
   color: #fff;
    background-color: #900202e0;
    padding: 10px;
    border-radius: 68%;
    position: relative;
    margin-top: 0px;
	    text-decoration: none;
    /* margin-left: 5000px; */
}
</style>
<!-- DataTales Example -->
<div class="card shadow mb-4">
   <div class="tab">
      <button class="tablinks" onclick="opentab(event, 'store')" id="defaultOpen">Store</button>
      <button class="tablinks" onclick="opentab(event, 'images')">Images</button>
      <button class="tablinks" onclick="opentab(event, 'home')">Under Slider Images</button>
      <button class="tablinks" onclick="opentab(event, 'above')">Above Blog Posts</button>
      <button class="tablinks" onclick="opentab(event, 'below')">Below Blog Posts</button>
	  <button class="tablinks" onclick="opentab(event, 'google')">Google Api Key</button>
	  <button class="tablinks" onclick="opentab(event, 'razorpay')">Razor Pay Api Key</button>
	  <button class="tablinks" onclick="opentab(event, 'menu_images')">Menu Images</button>
	  
   </div>
   <div id="store" class="tabcontent">
      <form method="post" action="{{route('admin.settings.update')}}" enctype="multipart/form-data">
         @csrf 
         {{-- @method('PATCH') --}}
         {{-- {{dd($data)}} --}}
         <div class="form-group">
            <label for="short_des" class="col-form-label"><span class="text-danger">*</span> Title</label>
            <input type="text" class="form-control" id="quote" name="title" @if(isset($data->title)) value="{{$data->title}}" @endif>
            @error('short_des')
            <span class="text-danger">{{$message}}</span>
            @enderror
         </div>
         <div class="form-group">
            <label for="short_des" class="col-form-label"><span class="text-danger">*</span> Marquee</label>
            <input type="text" class="form-control" id="quote" name="marquee" @if(isset($data->marquee)) value="{{$data->marquee}}" @endif>
            @error('short_des')
            <span class="text-danger">{{$message}}</span>
            @enderror
         </div>
         <div class="form-group">
            <label for="address" class="col-form-label"><span class="text-danger">*</span> Address</label>
            <input type="text" class="form-control" name="address" required @if(isset($data->address)) value="{{$data->address}}" @endif>
            @error('address')
            <span class="text-danger">{{$message}}</span>
            @enderror
         </div>
         <div class="form-group">
            <label for="email" class="col-form-label"><span class="text-danger">*</span> Email</label>
            <input type="email" class="form-control" name="email" required @if(isset($data->email)) value="{{$data->email}}" @endif>
            @error('email')
            <span class="text-danger">{{$message}}</span>
            @enderror
         </div>
         <div class="form-group">
            <label for="phone" class="col-form-label"><span class="text-danger">*</span> Phone Number</label>
            <input type="text" class="form-control" name="phone" required @if(isset($data->phone)) value="{{$data->phone}}" @endif>
            @error('phone')
            <span class="text-danger">{{$message}}</span>
            @enderror
         </div>
		 <div class="form-group">
            <label for="phone" class="col-form-label"><span class="text-danger">*</span> Twitter</label>
            <input type="text" class="form-control" name="twitter" required @if(isset($data->twitter)) value="{{$data->twitter}}" @endif>
            @error('twitter')
            <span class="text-danger">{{$message}}</span>
            @enderror
         </div>
		 <div class="form-group">
            <label for="phone" class="col-form-label"><span class="text-danger">*</span> Linked In</label>
            <input type="text" class="form-control" name="linked_in" required @if(isset($data->linked_in)) value="{{$data->linked_in}}" @endif>
            @error('linked_in')
            <span class="text-danger">{{$message}}</span>
            @enderror
         </div>
		 <div class="form-group">
            <label for="phone" class="col-form-label"><span class="text-danger">*</span> Facebook</label>
            <input type="text" class="form-control" name="facebook" required @if(isset($data->facebook)) value="{{$data->facebook}}" @endif>
            @error('facebook')
            <span class="text-danger">{{$message}}</span>
            @enderror
         </div>
		 <div class="form-group">
            <label for="phone" class="col-form-label"><span class="text-danger">*</span> Instagram</label>
            <input type="text" class="form-control" name="instagram" required @if(isset($data->instagram)) value="{{$data->instagram}}" @endif>
            @error('instagram')
            <span class="text-danger">{{$message}}</span>
            @enderror
         </div>
         <div class="form-group mb-3">
            <button class="btn btn-success" type="submit">Update</button>
         </div>
      </form>
   </div>
   <div id="images" class="tabcontent">
      <form method="post" action="{{route('admin.settings.update')}}" enctype="multipart/form-data">
         @csrf 
         {{-- @method('PATCH') --}}
         {{-- {{dd($data)}} --}}
         <div class="form-group">
            <label for="inputPhoto" class="col-form-label"><span class="text-danger">*</span> Logo</label>
            <div class="input-group">
               <input type="file" id="thumbnail1" class="form-control-file" type="text" name="logo" value="">
            </div>
            @if($data->logo)
            <div class="image"> <img style="width:200px" src="{{ asset('images/settings'.'/'.$data->logo )}}">
		
				</div>
            @endif
            <div id="holder1" style="margin-top:15px;max-height:100px;"></div>
            @error('logo')
            <span class="text-danger">{{$message}}</span>
            @enderror
         </div>
		 <div class="form-group">
            <label for="inputPhoto" class="col-form-label"><span class="text-danger">*</span> Footer Logo</label>
            <div class="input-group">
               <input type="file" id="thumbnail1" class="form-control-file" type="text" name="bottom_logo" value="">
            </div>
            @if($data->bottom_logo)
            <div class="image"> <img style="width:200px" src="{{ asset('images/settings'.'/'.$data->bottom_logo )}}">
		
			</div>
            @endif
            <div id="holder1" style="margin-top:15px;max-height:100px;"></div>
            @error('bottom_logo')
            <span class="text-danger">{{$message}}</span>
            @enderror
         </div>
         <div class="form-group">
            <label for="inputPhoto" class="col-form-label"><span class="text-danger">*</span> Photo</label>
            <div class="input-group">
               <input type="file" id="thumbnail" class="form-control-file" type="text" name="photo" value="">
            </div>
            @if($data->photo)
            <div class="image" style="width:200px"> <img style="width:200px" src="{{ asset('images/settings'.'/'.$data->photo )}}">
		<span>
				<a href="{{ route('admin.settings.photo')}}">X</a>
				</span>
				</div>
            @endif
            <div id="holder" style="margin-top:15px;max-height:100px;"></div>
            @error('photo')
            <span class="text-danger">{{$message}}</span>
            @enderror
         </div>
         <div class="form-group mb-3">
            <button class="btn btn-success" type="submit">Update</button>
         </div>
      </form>
   </div>
   <div id="menu_images" class="tabcontent">
      <form method="post" action="{{route('admin.settings.update')}}" enctype="multipart/form-data">
         @csrf 
         {{-- @method('PATCH') --}}
         {{-- {{dd($data)}} --}}
         <div class="form-group">
            <label for="inputPhoto" class="col-form-label"><span class="text-danger">*</span> Image For Shop By Brands</label>
            <div class="input-group">
               <input type="file" id="thumbnail1" class="form-control-file" type="text" name="brand_image" value="">
            </div>
            @if($data->brand_image)
            <div class="image"> <img src="{{ asset('images/settings'.'/'.$data->brand_image )}}">
		
				</div>
            @endif
            <div id="holder1" style="margin-top:15px;max-height:100px;"></div>
            @error('brand_image')
            <span class="text-danger">{{$message}}</span>
            @enderror
         </div>
		 <div class="form-group">
            <label for="inputPhoto" class="col-form-label"><span class="text-danger">*</span>Image for Shop by Health</label>
            <div class="input-group">
               <input type="file" id="thumbnail1" class="form-control-file" type="text" name="health_image" value="">
            </div>
            @if($data->health_image)
            <div class="image"> <img style="width:200px" src="{{ asset('images/settings'.'/'.$data->health_image )}}">
		
			</div>
            @endif
            <div id="holder1" style="margin-top:15px;max-height:100px;"></div>
            @error('health_image')
            <span class="text-danger">{{$message}}</span>
            @enderror
         </div>
         
         <div class="form-group mb-3">
            <button class="btn btn-success" type="submit">Update</button>
         </div>
      </form>
   </div>
   <div id="above" class="tabcontent">
      <form method="post" action="{{route('admin.settings.update')}}" enctype="multipart/form-data">
         @csrf 
         {{-- @method('PATCH') --}}
         {{-- {{dd($data)}} --}}
         <div class="row">
            <div class="col-md-6">
               <div class="form-group">
                  <label for="inputPhoto" class="col-form-label"><span class="text-danger">*</span> Banner (Size: 1920X500)</label>
                  <div class="input-group">
                     <input type="file" id="thumbnail1" class="form-control-file" type="text" name="banner_1" value="">
                  </div>
                  <div id="holder1" style="margin-top:15px;max-height:100px;"></div>
                  @error('banner_1')
                  <span class="text-danger">{{$message}}</span>
                  @enderror
               </div>
            </div>
			<div class="col-md-6">
               @if($data->banner_1)
               <div class="image" style="width:200px"> <img style="width:200px" src="{{ asset('images/settings'.'/'.$data->banner_1 )}}">
		   <span>
				<a href="{{ route('admin.settings.banner1')}}">X</a>
				</span>
				</div>
               @endif
            </div>
         </div>
		 
		<div class="form-group">
            <label for="phone" class="col-form-label"><span class="text-danger">*</span> Title</label>
            <input type="text" class="form-control" name="banner_title"  @if(isset($data->banner_title)) value="{{$data->banner_title}}" @endif>
            @error('banner_title')
            <span class="text-danger">{{$message}}</span>
            @enderror
        </div>
		<div class="form-group">
            <label for="phone" class="col-form-label"><span class="text-danger">*</span> Highlight</label>
            <input type="text" class="form-control" name="banner_highlight"  @if(isset($data->banner_highlight)) value="{{$data->banner_highlight}}" @endif>
            @error('banner_highlight')
            <span class="text-danger">{{$message}}</span>
            @enderror
        </div>
		<div class="form-group">
            <label for="phone" class="col-form-label"><span class="text-danger">*</span> Link</label>
            <input type="text" class="form-control" name="banner_link"  @if(isset($data->banner_link)) value="{{$data->banner_link}}" @endif>
            @error('banner_link')
            <span class="text-danger">{{$message}}</span>
            @enderror
        </div>
		 
		 
            
         <div class="form-group mb-3">
            <button class="btn btn-success" type="submit">Update</button>
         </div>
      </form>
   </div>
   <div id="below" class="tabcontent">
      <form method="post" action="{{route('admin.settings.update')}}" enctype="multipart/form-data">
         @csrf 
         {{-- @method('PATCH') --}}
         {{-- {{dd($data)}} --}}
         <div class="row">
            <div class="col-md-6">
               <div class="form-group">
                  <label for="inputPhoto" class="col-form-label"><span class="text-danger">*</span> Banner 1 (Size: 600X300)</label>
                  <div class="input-group">
                     <input type="file" id="thumbnail1" class="form-control-file" type="text" name="banner_2" value="">
                  </div>
                  <div id="holder1" style="margin-top:15px;max-height:100px;"></div>
                  @error('banner_2')
                  <span class="text-danger">{{$message}}</span>
                  @enderror
               </div>
            </div>
            <div class="col-md-6">
               @if($data->banner_2)
               <div class="image" style="width:200px"> <img style="width:200px" src="{{ asset('images/settings'.'/'.$data->banner_2 )}}">
				<span>
				<a class="cancelbtn" href="{{ route('admin.settings.banner2')}}">X</a>
				</span>
				</div>
               @endif
            </div>
         </div>
		 <div class="row">
            <div class="col-md-6">
               <div class="form-group">
                  <label for="inputPhoto" class="col-form-label"><span class="text-danger">*</span> Banner 2 (size :600X300) </label>
                  <div class="input-group">
                     <input type="file" id="thumbnail" class="form-control-file" type="text" name="photo_4" value="">
                  </div>
                  <div id="holder" style="margin-top:15px;max-height:100px;"></div>
                  @error('photo_4')
                  <span class="text-danger">{{$message}}</span>
                  @enderror
               </div>
            </div>
            <div class="col-md-6">
               @if($data->photo_4)
               <div class="image" style=""> 
						<img style="width:200px" src="{{ asset('images/settings'.'/'.$data->photo_4 )}}">
							<span><a href="{{ route('admin.settings.photo4')}}">X</a></span>
						</div>
               @endif
            </div>
         </div>
         <div class="form-group mb-3">
            <button class="btn btn-success" type="submit">Update</button>
         </div>
      </form>
   </div>
   <div id="google" class="tabcontent">
      <form method="post" action="{{route('admin.settings.update')}}" enctype="multipart/form-data">
         @csrf 
         {{-- @method('PATCH') --}}
         {{-- {{dd($data)}} --}}
         
		 
		 
		 <div class="form-group">
            <label for="phone" class="col-form-label"><span class="text-danger">*</span>Google Client Id</label>
            <input type="text" class="form-control" name="google_client_id" required @if(isset($data->google_client_id)) value="{{$data->google_client_id}}" @endif>
            @error('google_client_id')
            <span class="text-danger">{{$message}}</span>
            @enderror
         </div>
		 <div class="form-group">
            <label for="phone" class="col-form-label"><span class="text-danger">*</span>Google Client Secret</label>
            <input type="text" class="form-control" name="google_client_secret" required @if(isset($data->google_client_secret)) value="{{$data->google_client_secret}}" @endif>
            @error('google_client_secret')
            <span class="text-danger">{{$message}}</span>
            @enderror
         </div>
		 <div class="form-group">
            <label for="phone" class="col-form-label"><span class="text-danger">*</span>Google Redirect</label>
            <input type="text" class="form-control" name="google_redirect" required @if(isset($data->google_redirect)) value="{{$data->google_redirect}}" @endif>
            @error('google_redirect')
            <span class="text-danger">{{$message}}</span>
            @enderror
         </div>
		 
		 
         <div class="form-group mb-3">
            <button class="btn btn-success" type="submit">Update</button>
         </div>
      </form>
   </div>
   <div id="razorpay" class="tabcontent">
      <form method="post" action="{{route('admin.settings.update')}}" enctype="multipart/form-data">
         @csrf 
         {{-- @method('PATCH') --}}
         {{-- {{dd($data)}} --}}
         
		 
		 
		 <div class="form-group">
            <label for="phone" class="col-form-label"><span class="text-danger">*</span> Razor Pay Secret Key</label>
            <input type="text" class="form-control" name="razorpay_secret_key" required @if(isset($data->razorpay_secret_key)) value="{{$data->razorpay_secret_key}}" @endif>
            @error('razorpay_secret_key')
            <span class="text-danger">{{$message}}</span>
            @enderror
         </div>
		 <div class="form-group">
            <label for="phone" class="col-form-label"><span class="text-danger">*</span> Razor Pay  Key Id</label>
            <input type="text" class="form-control" name="razorpay_client_key" required @if(isset($data->razorpay_client_key)) value="{{$data->razorpay_client_key}}" @endif>
            @error('razorpay_client_key')
            <span class="text-danger">{{$message}}</span>
            @enderror
         </div>
		 
		 
         <div class="form-group mb-3">
            <button class="btn btn-success" type="submit">Update</button>
         </div>
      </form>
   </div>
   
   <div id="home" class="tabcontent">
      <form method="post" action="{{route('admin.settings.update')}}" enctype="multipart/form-data">
         @csrf 
         <div class="row">
            <div class="col-md-6">
               <div class="form-group">
                  <label for="inputPhoto" class="col-form-label"><span class="text-danger">*</span> Photo 1(size :350X200)</label>
                  <div class="input-group">
                     <input type="file" id="thumbnail1" class="form-control-file" type="text" name="photo_1" value="">
                  </div>
                  <div id="holder1" style="margin-top:15px;max-height:100px;"></div>
                  @error('photo_1')
                  <span class="text-danger">{{$message}}</span>
                  @enderror
               </div>
            </div>
            <div class="col-md-6">
               @if($data->photo_1)
               <div class="image" style="width:200px"> <img style="width:200px" src="{{ asset('images/settings'.'/'.$data->photo_1 )}}">
		   <span>
				<a href="{{ route('admin.settings.photo1')}}">X</a></span>
				</div>
               @endif
            </div>
         </div>
         <div class="row">
            <div class="col-md-6">
               <div class="form-group">
                  <label for="inputPhoto" class="col-form-label"><span class="text-danger">*</span> Photo2 (size :350X200)</label>
                  <div class="input-group">
                     <input type="file" id="thumbnail" class="form-control-file" type="text" name="photo_2" value="">
                  </div>
                  <div id="holder" style="margin-top:15px;max-height:100px;"></div>
                  @error('photo_2')
                  <span class="text-danger">{{$message}}</span>
                  @enderror
               </div>
            </div>
            <div class="col-md-6">
               @if($data->photo_2)
				<div class="image" style="width:200px"> 
					<img style="width:200px" src="{{ asset('images/settings'.'/'.$data->photo_2 )}}"><span>
				<a href="{{ route('admin.settings.photo2')}}">X</a></span>
				</div>
				
               @endif
            </div>
			
         </div>
         <div class="row">
            <div class="col-md-6">
               <div class="form-group">
                  <label for="inputPhoto" class="col-form-label"><span class="text-danger">*</span> Photo 3(size :350X200)</label>
                  <div class="input-group">
                     <input type="file" id="thumbnail" class="form-control-file" type="text" name="photo_3" value="">
                  </div>
                  <div id="holder" style="margin-top:15px;max-height:100px;"></div>
                  @error('photo_3')
                  <span class="text-danger">{{$message}}</span>
                  @enderror
               </div>
            </div>
            <div class="col-md-6">
               @if($data->photo_3)
               <div class="image" style="width:200px"> 
		   <img style="width:200px" src="{{ asset('images/settings'.'/'.$data->photo_3 )}}">
		   <span><a href="{{ route('admin.settings.photo3')}}">X</a></span>
		   </div>
               @endif
            </div>
         </div>
         
         <div class="form-group mb-3">
            <button class="btn btn-success" type="submit">Update</button>
         </div>
      </form>
   </div>
</div>

</div>
@push('scripts')
<script>
   document.getElementById("defaultOpen").click();
   function opentab(evt, tabname) {
     var i, tabcontent, tablinks;
     tabcontent = document.getElementsByClassName("tabcontent");
     for (i = 0; i < tabcontent.length; i++) {
       tabcontent[i].style.display = "none";
     }
     tablinks = document.getElementsByClassName("tablinks");
     for (i = 0; i < tablinks.length; i++) {
       tablinks[i].className = tablinks[i].className.replace(" active", "");
     }
     document.getElementById(tabname).style.display = "block";
     evt.currentTarget.className += " active";
   }
</script>
@endpush
@endsection