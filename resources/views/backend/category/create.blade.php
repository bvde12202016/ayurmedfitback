@extends('backend.layouts.master')

@section('main-content')

<div class="card">
    <h5 class="card-header">Add Category</h5>
    <div class="card-body">
      <form method="post" action="{{route('admin.category.store')}}" enctype="multipart/form-data">
        {{csrf_field()}}
        <div class="form-group">
          <label for="inputTitle" class="col-form-label">Title <span class="text-danger">*</span></label>
          <input id="inputTitle" type="text" name="title" placeholder="Enter title"  value="{{old('title')}}" class="form-control">
          @error('title')
          <span class="text-danger">{{$message}}</span>
          @enderror
        </div>

        

        <div class="form-group">
          <label for="summary" class="col-form-label">Summary</label>
          <textarea class="form-control" id="summary" name="summary">{{old('summary')}}</textarea>
          @error('summary')
          <span class="text-danger">{{$message}}</span>
          @enderror
        </div>

        <div class="form-group">
          <label for="is_parent">Is Parent</label><br>
          <input type="checkbox" name='is_parent' id='is_parent' value='1' checked> Yes                        
        </div>
        {{-- {{$parent_cats}} --}}

        <div class="form-group d-none" id='parent_cat_div'>
          <label for="parent_id">Parent Category</label>
          <select name="parent_id" class="form-control">
              <option value="">--Select any category--</option>
              @foreach($parent_cats as $key=>$parent_cat)
                  <option value='{{$parent_cat->id}}'>{{$parent_cat->title}}</option>
              @endforeach
          </select>
        </div>
		
		<div class="form-group">
          <label for="show"> <input type="checkbox" name='show' id='show' value='1' > Show in Menu</label><br>
                        
        </div> 
				
        <div class="form-group">
          <label for="show_home"> <input type="checkbox" name='show_home' id='show_home' value='1' > Show in home page slider</label><br>
                            
        </div> 


        <div class="form-group">
          <label for="featured_home"> <input type="checkbox" name='featured_home' id='featured_home' value='1' > Featured on home page</label><br>
                            
        </div> 

        
        <div class="form-group">
          <label for="inputPhoto" class="col-form-label">Photo (Size : 1920X200)</label>
          <div class="input-group">
              
          <input type="file" id="thumbnail" class="form-control-file" type="text" name="photo" value="{{old('photo')}}">
        </div>
        <div id="holder" style="margin-top:15px;max-height:100px;"></div>

          @error('photo')
          <span class="text-danger">{{$message}}</span>
          @enderror
        </div>

		<div class="form-group">
          <label for="inputPhoto" class="col-form-label">Icon (Size : 150X150)</label>
          <div class="input-group">
              
          <input type="file" id="thumbnail" class="form-control-file" type="text" name="icon" value="{{old('icon')}}">
        </div>
        <div id="holder" style="margin-top:15px;max-height:100px;"></div>

          @error('icon')
          <span class="text-danger">{{$message}}</span>
          @enderror
        </div>
        <div class="form-group">
          <label for="inputPhoto" class="col-form-label"><span class="text-danger">*</span> Menu Image (Size : 225X380)</label>
          <div class="input-group">
             <input type="file" id="thumbnail1" class="form-control-file" type="text" name="header_photo" value="">
          </div>
          <div id="holder1" style="margin-top:15px;max-height:100px;"></div>
          @error('header_photo')
          <span class="text-danger">{{$message}}</span>
          @enderror
       </div>

        <div class="form-group">
          <label for="inputsort_id" class="col-form-label">Short Id (bigger number will at the top keep in between ( 1, 10000))</label>
          <input id="inputsort_id" type="number" name="sort_id" placeholder="Short id eg. 100 "  value="{{old('sort_id')}}" class="form-control">
          @error('sort_id')
          <span class="text-danger">{{$message}}</span>
          @enderror
        </div>
        
		
        <div class="form-group">
          <label for="status" class="col-form-label">Status <span class="text-danger">*</span></label>
          <select name="status" class="form-control">
              <option value="active">Active</option>
              <option value="inactive">Inactive</option>
          </select>
          @error('status')
          <span class="text-danger">{{$message}}</span>
          @enderror
        </div>
        <div class="form-group mb-3">
           <button class="btn btn-success" type="submit">Submit</button>
        </div>
      </form>
    </div>
</div>

@endsection

@push('styles')
<link rel="stylesheet" href="{{asset('backend/summernote/summernote.min.css')}}">
@endpush
@push('scripts')

<script src="{{asset('backend/summernote/summernote.min.js')}}"></script>
<script>
   

    $(document).ready(function() {
      $('#summary').summernote({
        placeholder: "Write short description.....",
          tabsize: 2,
          height: 120
      });
    });
</script>

<script>
  $('#is_parent').change(function(){
    var is_checked=$('#is_parent').prop('checked');
    // alert(is_checked);
    if(is_checked){
      $('#parent_cat_div').addClass('d-none');
      $('#parent_cat_div').val('');
    }
    else{
      $('#parent_cat_div').removeClass('d-none');
    }
  })
</script>
@endpush