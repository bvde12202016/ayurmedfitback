@extends('backend.layouts.master')

@section('main-content')

<div class="card">
    <h5 class="card-header">Welcome Edit</h5>
	
    <div class="card-body">
	
	<form method="post" action="{{ route('admin.welcome.update',$welcome->id)}}" enctype="multipart/form-data">
        @csrf 
        @method('PATCH') 
        {{-- {{dd($data)}} --}}
        
	
			<div class="form-group">
			  <label for="address" class="col-form-label">Title  <span class="text-danger">*</span></label>
			  <input type="text" class="form-control" name="title" value="{{ $welcome->title}}" >
			  @error('title')
			  <span class="text-danger">{{$message}}</span>
			  @enderror
			</div>
			<div class="form-group">
			  <label for="address" class="col-form-label">Summary  <span class="text-danger">*</span></label>
			  <textarea type="text" class="form-control" name="summary"  >{{ $welcome->summary}}</textarea>
			  @error('summary')
			  <span class="text-danger">{{$message}}</span>
			  @enderror
			</div>
			<div class="form-group">
			  <label for="address" class="col-form-label">Description  <span class="text-danger">*</span></label>
			  <textarea type="text" class="form-control" name="description"  id="description">{{ $welcome->description}}</textarea>
			  @error('description')
			  <span class="text-danger">{{$message}}</span>
			  @enderror
			</div>
			<div class="form-group">
			
			<div class="row">
			<div class="col-md-6">
			  <label for="address" class="col-form-label">Image  (Size:420X485) <span class="text-danger">*</span></label>
			  <input type="file" class="form-control-file" name="image"  >
			  
			 </div>
			 <div class="col-md-6">
			 <img src="{{ asset('images/welcome'.'/'.$welcome->image)}}" style="width:100px;">
			 </div>
			 </div> 
			  @error('image')
			  <span class="text-danger">{{$message}}</span>
			  @enderror
			</div>
			
			
			<div class="form-group">
			  <label for="address" class="col-form-label">Sub Title 1 <span class="text-danger">*</span></label>
			  <input type="text" class="form-control" name="title_1"  value="{{ $welcome->title_1}}">
			  @error('title_1')
			  <span class="text-danger">{{$message}}</span>
			  @enderror
			</div>
			<div class="form-group">
			  <label for="address" class="col-form-label">Description 1 <span class="text-danger">*</span></label>
			  <textarea type="text" class="form-control" name="description_1"  >{{ $welcome->description_1}}</textarea>
			  @error('description_1')
			  <span class="text-danger">{{$message}}</span>
			  @enderror
			</div>
			<div class="form-group">
			  <label for="address" class="col-form-label">Sub Title 2 <span class="text-danger">*</span></label>
			  <input type="text" class="form-control" name="title_2" value="{{ $welcome->title_2}}"  >
			  @error('title_2')
			  <span class="text-danger">{{$message}}</span>
			  @enderror
			</div>
			<div class="form-group">
			  <label for="address" class="col-form-label">Description 2<span class="text-danger">*</span></label>
			  <textarea type="text" class="form-control" name="description_2"  >{{ $welcome->description_2}}</textarea>
			  @error('description_2')
			  <span class="text-danger">{{$message}}</span>
			  @enderror
			</div>
			<div class="form-group">
			  <label for="address" class="col-form-label">Sub Title 3 <span class="text-danger">*</span></label>
			  <input type="text" class="form-control" name="title_3" value="{{ $welcome->title_3}}" >
			  @error('title_3')
			  <span class="text-danger">{{$message}}</span>
			  @enderror
			</div>
			<div class="form-group">
			  <label for="address" class="col-form-label">Description 3 <span class="text-danger">*</span></label>
			  <textarea type="text" class="form-control" name="description_3"  >{{ $welcome->description_3}}</textarea>
			  @error('description_3')
			  <span class="text-danger">{{$message}}</span>
			  @enderror
			</div>
			<div class="form-group">
			  <label for="address" class="col-form-label">Sub Title  4 <span class="text-danger">*</span></label>
			  <input type="text" class="form-control" name="title_4" value="{{ $welcome->title_4}}" >
			  @error('title_4')
			  <span class="text-danger">{{$message}}</span>
			  @enderror
			</div>
			<div class="form-group">
			  <label for="address" class="col-form-label">Description 4 <span class="text-danger">*</span></label>
			  <textarea type="text" class="form-control" name="description_4"  >{{ $welcome->description_4}}</textarea>
			  @error('description_4')
			  <span class="text-danger">{{$message}}</span>
			  @enderror
			</div>
			
			
			

			
			<div class="form-group mb-3">
			   <button class="btn btn-success" type="submit">Save</button>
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

<script src="{{asset('backend/summernote/summernote.min.js')}}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/js/bootstrap-select.min.js"></script>
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
<script>
    

	$(document).ready(function() {
      $('#description').summernote({
        placeholder: "Write detail description.....",
          tabsize: 2,
          height: 150
      });
    });
</script>
<script>
      $(document).ready(function(){
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
          $('.dltBtn').click(function(e){
            var form=$(this).closest('form');
              var dataID=$(this).data('id');
              // alert(dataID);
              e.preventDefault();
              swal({
                    title: "Are you sure?",
                    text: "Once deleted, you will not be able to recover this data!",
                    icon: "warning",
                    buttons: true,
                    dangerMode: true,
                })
                .then((willDelete) => {
                    if (willDelete) {
                       form.submit();
                    } else {
                        swal("Your data is safe!");
                    }
                });
          })
      })
  </script>
@endpush