@extends('backend.layouts.master')

@section('main-content')

<div class="card">

    <h5 class="card-header">Dedicated Team </h5>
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
			<th>Position</th>
			<th>Image</th>
			<th>Action</th>
		</tr>
		@if($team->count()>0)
			@foreach($team as $key=>$employee)
		<tr>
			<td>{{ $key+1}}</td>
			<td>{{ $employee->name}}</td>
			<td>{{ $employee->position}}</td>
			<td><img src="{{ asset('images/dedicated').'/'.$employee->image}}" style="width:100px;"></td>
			<td>
			<a href="{{route('admin.dedicated_team.edit',$employee->id)}}" class="btn btn-primary btn-sm float-left mr-1"  data-toggle="tooltip" title="edit" data-placement="bottom">Edit</a>
                    <form method="POST" action="{{route('admin.dedicated_team.destroy',[$employee->id])}}">
                      @csrf 
                      @method('delete')
                          <button class="btn btn-danger btn-sm dltBtn" data-id={{$employee->id}}  data-toggle="tooltip" data-placement="bottom" title="Delete">Delete</button>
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
          <h1 class="modal-title">Create new Client Reviews</h1>
          <button type="button" class="close" data-dismiss="modal">×</button>
        </div>
        
        <!-- Modal body -->
        <div class="modal-body">
		
		<form method="post" action="{{ route('admin.dedicated_team.store')}}" enctype="multipart/form-data">
        @csrf 
        {{-- @method('PATCH') --}}
        {{-- {{dd($data)}} --}}
        

			<div class="form-group">
			  <label for="address" class="col-form-label">Name <span class="text-danger">*</span></label>
			  <input type="text" class="form-control" name="name"  >
			  @error('name')
			  <span class="text-danger">{{$message}}</span>
			  @enderror
			</div>
			<div class="form-group">
			  <label for="address" class="col-form-label">Position <span class="text-danger">*</span></label>
			  <input type="text" class="form-control" name="position"  >
			  @error('position')
			  <span class="text-danger">{{$message}}</span>
			  @enderror
			</div>
			<div class="form-group">
			  <label for="address" class="col-form-label">Image (width:263px)<span class="text-danger">*</span></label>
			  <input type="file" class="form-control-file" name="image"  >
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