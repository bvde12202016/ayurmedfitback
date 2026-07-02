@extends('backend.layouts.master')

@section('main-content')

<div class="card">
    <h5 class="card-header">Privacy Policy</h5>
	<div class="col-md-6">
	<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#myModal">
		Create New
	</button>
	</div>
    <div class="card-body">
	 
    <table class="table bordered">
		<tbody>
		<tr>
			<th>S.No.</th>
			<th>Title</th>
			<th>Sort Order</th>
			<th>Action</th>
		</tr>
		@if($privacy->count()>0)
			@foreach($privacy as $key=>$policy)
		<tr>
			<td>{{ $key+1}}</td>
			<td>{{ $policy->title}}</td>
			<td>{{ $policy->sort_order}}</td>
			<td>
			<a href="{{route('admin.privacy_policy.edit',$policy->id)}}" class="btn btn-primary btn-sm float-left mr-1"  data-toggle="tooltip" title="edit" data-placement="bottom">Edit</a>
                    <form method="POST" action="{{route('admin.privacy_policy.destroy',[$policy->id])}}">
                      @csrf 
                      @method('delete')
                          <button class="btn btn-danger btn-sm dltBtn" data-id={{$policy->id}}  data-toggle="tooltip" data-placement="bottom" title="Delete">Delete</button>
                        </form>
						</td>
		</tr>
		@endforeach
		@endif
		</tbody>
    </table>
    </div>
</div>
	
	
	
	
	
<div class="modal" id="myModal">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
      <div class="modal-content">
      
        <!-- Modal Header -->
        <div class="modal-header">
          <h1 class="modal-title">Create new Privacy Policy</h1>
          <button type="button" class="close" data-dismiss="modal">×</button>
        </div>
        
        <!-- Modal body -->
        <div class="modal-body">
		
		<form method="post" action="{{ route('admin.privacy_policy.store')}}" enctype="multipart/form-data">
        @csrf 
        {{-- @method('PATCH') --}}
        {{-- {{dd($data)}} --}}
        

			<div class="form-group">
			  <label for="address" class="col-form-label">Title <span class="text-danger">*</span></label>
			  <input type="text" class="form-control" name="title"  >
			  @error('title')
			  <span class="text-danger">{{$message}}</span>
			  @enderror
			</div>
			<div class="form-group">
			  <label for="address" class="col-form-label">Description <span class="text-danger">*</span></label>
			  <textarea type="text"  class="form-control" name="description" id="description" ></textarea>
			  @error('description')
			  <span class="text-danger">{{$message}}</span>
			  @enderror
			</div>

			<div class="form-group">
			  <label for="address" class="col-form-label">Sort Order <span class="text-danger">*</span></label>
			  <input type="number" class="form-control" name="sort_order"  >
			  @error('sort_order')
			  <span class="text-danger">{{$message}}</span>
			  @enderror
			</div>

			
			<div class="form-group mb-3">
			   <button class="btn btn-success" type="submit">Save</button>
			</div>
      </form>
	  
          </div>
        
        
        
      </div>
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