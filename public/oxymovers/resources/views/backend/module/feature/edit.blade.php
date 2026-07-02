@extends('backend.layouts.master')

@section('main-content')

<div class="card">
    <h5 class="card-header">Feature Edit</h5>
	
    <div class="card-body">
	
	<form method="post" action="{{ route('admin.feature.update',$feature->id)}}" enctype="multipart/form-data">
        @csrf 
        @method('PATCH') 
        {{-- {{dd($data)}} --}}
        

			<div class="form-group">
			  <label for="address" class="col-form-label">Heading 1 <span class="text-danger">*</span></label>
			  <input type="text" class="form-control" name="heading_1"  value="{{ $feature->heading_1}}">
			  @error('heading_1')
			  <span class="text-danger">{{$message}}</span>
			  @enderror
			</div>
			<div class="form-group">
			  <label for="address" class="col-form-label">Description 1 <span class="text-danger">*</span></label>
			  <textarea type="text" class="form-control" name="description_1"  >{{ $feature->description_1}}</textarea>
			  @error('description_1')
			  <span class="text-danger">{{$message}}</span>
			  @enderror
			</div>
			<div class="form-group">
			  <label for="address" class="col-form-label">Heading 2 <span class="text-danger">*</span></label>
			  <input type="text" class="form-control" name="heading_2"  value="{{ $feature->heading_2}}">
			  @error('heading_2')
			  <span class="text-danger">{{$message}}</span>
			  @enderror
			</div>
			<div class="form-group">
			  <label for="address" class="col-form-label">Description 2<span class="text-danger">*</span></label>
			  <textarea type="text" class="form-control" name="description_2"  >{{ $feature->description_2}}</textarea>
			  @error('description_2')
			  <span class="text-danger">{{$message}}</span>
			  @enderror
			</div>
			<div class="form-group">
			  <label for="address" class="col-form-label">Heading 3 <span class="text-danger">*</span></label>
			  <input type="text" class="form-control" name="heading_3" value="{{ $feature->heading_3}}" >
			  @error('heading_3')
			  <span class="text-danger">{{$message}}</span>
			  @enderror
			</div>
			<div class="form-group">
			  <label for="address" class="col-form-label">Description 3 <span class="text-danger">*</span></label>
			  <textarea type="text" class="form-control" name="description_3"  >{{ $feature->description_3}}</textarea>
			  @error('description_3')
			  <span class="text-danger">{{$message}}</span>
			  @enderror
			</div>
			<div class="form-group">
			  <label for="address" class="col-form-label">Heading 4 <span class="text-danger">*</span></label>
			  <input type="text" class="form-control" name="heading_4"  value="{{ $feature->heading_4}}">
			  @error('heading_4')
			  <span class="text-danger">{{$message}}</span>
			  @enderror
			</div>
			<div class="form-group">
			  <label for="address" class="col-form-label">Description 4 <span class="text-danger">*</span></label>
			  <textarea type="text" class="form-control" name="description_4"  >{{ $feature->description_4}}</textarea>
			  @error('description_4')
			  <span class="text-danger">{{$message}}</span>
			  @enderror
			</div>
			<div class="form-group">
			  <label for="address" class="col-form-label">Heading 5 <span class="text-danger">*</span></label>
			  <input type="text" class="form-control" name="heading_5" value="{{ $feature->heading_5}}" >
			  @error('heading_5')
			  <span class="text-danger">{{$message}}</span>
			  @enderror
			</div>
			<div class="form-group">
			  <label for="address" class="col-form-label">Description 5 <span class="text-danger">*</span></label>
			  <textarea type="text" class="form-control" name="description_5"  >{{ $feature->description_5}}</textarea>
			  @error('description_5')
			  <span class="text-danger">{{$message}}</span>
			  @enderror
			</div>
			<div class="form-group">
			  <label for="address" class="col-form-label">Heading 6 <span class="text-danger">*</span></label>
			  <input type="text" class="form-control" name="heading_6"  value="{{ $feature->heading_6}}">
			  @error('heading_6')
			  <span class="text-danger">{{$message}}</span>
			  @enderror
			</div>
			<div class="form-group">
			  <label for="address" class="col-form-label">Description 6 <span class="text-danger">*</span></label>
			  <textarea type="text" class="form-control" name="description_6"  >{{ $feature->description_6}}</textarea>
			  @error('description_6')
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