@extends('backend.layouts.master')

@section('main-content')

<div class="card">
	
<h5 class="card-header">Edit Information Page</h5>

    <div class="card-body">
      <form method="post" action="{{route('admin.information.update',$information->id)}}" enctype="multipart/form-data">
        @csrf 
        @method('PATCH')
        <div class="form-group">
          <label for="inputTitle" class="col-form-label">Title <span class="text-danger">*</span></label>
          <input id="inputTitle" type="text" name="title" placeholder="Enter title"  value="{{$information->title}}" class="form-control">
          @error('title')
          <span class="text-danger">{{$message}}</span>
          @enderror
        </div>


        <div class="form-group">
          <label for="description" class="col-form-label">Description</label>
          <textarea class="form-control" id="description" name="description">{{ urldecode(urldecode(urldecode($information->description)))}}</textarea>
          @error('description')
          <span class="text-danger">{{$message}}</span>
          @enderror
        </div>

		<div class="form-group">
		
          <label for="help">Show in Extras Column</label><br>
          <input type="checkbox" name='help' id='help' value='1'  {{ ($information->help==1)? 'checked' :'' }}> Yes 		  
        </div>
		<div class="form-group">
          <label for="company">Show in Information Column</label><br>
          <input type="checkbox" name='company' id='company' value='1' {{(($information->company==1)? 'checked':'')}}> Yes                        
        </div>
		<div class="form-group mb-3">
           <button class="btn btn-success" type="submit">Update</button>
        </div>
      </form>
    </div>
</div>

 <!-- container / end -->


@endsection

@push('styles')
<link rel="stylesheet" href="{{asset('backend/summernote/summernote.min.css')}}">


@endpush
@push('scripts')


	<script src="{{asset('backend/summernote/summernote.min.js')}}"></script>

<script>
  
    $(document).ready(function() {
      $('#description').summernote({
        placeholder: "Write detail Description.....",
          tabsize: 2,
          height: 150
      });
    });
</script>

@endpush