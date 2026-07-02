@extends('backend.layouts.master')

@section('main-content')

<div class="card">

    <h5 class="card-header">Quote </h5>
	<div class="col-md-6">
	
	</div>
    <div class="card-body">
	
	
  <table class="table table-bordered">
	  <tr>
		  <th>S.No.</th>
		  <th>Name</th>
		  <th>From</th>
		  <th>To</th>
		  <th>Email</th>
		  <th>Mobile</th>
		  <th>Action</th>
	  </tr>
	   @foreach($quotes as $key=>$quote)
	  <tr>
	 
		  <td>{{ $key+1}}</td>
		  <td>{{ $quote->name }}</td>
		 <td>{{ $quote->from }}</td>
		 <td>{{ $quote->to }}</td>
		 <td>{{ $quote->email }}</td>
		 <td>{{ $quote->mobile }}</td>
		
		  <td>
		  <form method="POST" action="{{route('admin.quote.destroy',[$quote->id])}}">
                      @csrf 
                      @method('delete')
                      <button class="btn btn-danger btn-sm dltBtn" data-id={{$quote->id}}  data-toggle="tooltip" data-placement="bottom" title="Delete">Delete</button>
          </form>
						</td>
	  </tr>
	  @endforeach
  
  
  </table>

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