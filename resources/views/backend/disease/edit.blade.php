@extends('backend.layouts.master')

@section('main-content')

<div class="card">
    <h5 class="card-header">Edit disease</h5>
    <div class="card-body">
      <form method="post" action="{{route('admin.disease.update',$disease->id)}}" enctype="multipart/form-data">
        @csrf 
        @method('PATCH')
        <div class="form-group">
          <label for="inputTitle" class="col-form-label">Title <span class="text-danger">*</span></label>
          <input id="inputTitle" type="text" name="title" placeholder="Enter disease Code"  value="{{$disease->title}}" class="form-control">
          @error('title')
          <span class="text-danger">{{$message}}</span>
          @enderror
          </div>
          <div class="form-group">
            <label for="inputPhoto" class="col-form-label">Photo(Size :150X150) <span class="text-danger">*</span></label>
            <div class="input-group">
                
            <input type="file" id="thumbnail" class="form-control-file" type="text" name="image" value="{{old('photo')}}">
          </div>
          <div id="holder" style="margin-top:15px;max-height:100px;"></div>
            @error('image')
            <span class="text-danger">{{$message}}</span>
            @enderror
          </div>
          <div class="form-group">
		
            <label for="help">Show in Home</label><br>
            <input type="checkbox" name='show_home' id='help' value='1'  {{ ($disease->show_home==1)? 'checked' :'' }}> Yes 		  
          </div>
      
          
        <div class="form-group">
          <label for="status" class="col-form-label">Status <span class="text-danger">*</span></label>
          <select name="status" class="form-control">
            <option value="1" {{(($disease->status=='1') ? 'selected' : '')}}>Active</option>
            <option value="0" {{(($disease->status=='0') ? 'selected' : '')}}>Inactive</option>
          </select>
          @error('status')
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
@endpush
@push('scripts')
<script src="/vendor/laravel-filemanager/js/stand-alone-button.js"></script>
<script src="{{asset('backend/summernote/summernote.min.js')}}"></script>
<script>
    $('#lfm').filemanager('image');

    $(document).ready(function() {
    $('#description').summernote({
      placeholder: "Write short description.....",
        tabsize: 2,
        height: 150
    });
    });
</script>
@endpush