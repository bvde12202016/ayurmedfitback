@extends('backend.layouts.master')

@section('main-content')

<div class="card">
    <h5 class="card-header">Client Review Edit</h5>
	
    <div class="card-body">
	
	<form method="post" action="{{ route('admin.client_review.update',$review->id)}}" enctype="multipart/form-data">
        @csrf 
         @method('PUT') 
        {{-- {{dd($data)}} --}}
        

			<div class="form-group">
			  <label for="address" class="col-form-label">Name <span class="text-danger">*</span></label>
			  <input type="text" class="form-control" name="name" value="{{ $review->name}}" >
			  @error('name')
			  <span class="text-danger">{{$message}}</span>
			  @enderror
			</div>
			
			<div class="form-group">
			  <label for="address" class="col-form-label"> Position <span class="text-danger">*</span></label>
			  <input type="text" class="form-control" name="position" value="{{ $review->position}}" >
			  @error('position')
			  <span class="text-danger">{{$message}}</span>
			  @enderror
			</div>
			
			<div class="form-group">
			  <label for="address" class="col-form-label">Description <span class="text-danger">*</span></label>
			  <textarea type="text"  class="form-control" name="description" >{{ $review->description }}</textarea>
			  @error('description')
			  <span class="text-danger">{{$message}}</span>
			  @enderror
			</div>

			<div class="form-group">
			  <label for="address" class="col-form-label">Image (Size:200X244)<span class="text-danger">*</span></label>
			  <input type="file" class="form-control-file" name="image" >
			  @error('image')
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