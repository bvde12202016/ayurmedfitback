@extends('backend.layouts.master')

@section('main-content')
<style>
.attribute_form_button{
	float:right;
	padding-top:30px;
}
.attribute_form{
	padding-top:30px;
	padding-bottom:30px;
}
</style>
 <!-- DataTales Example -->
 <div class="card shadow mb-4">
     <div class="row">
         <div class="col-md-12">
            @include('backend.layouts.notification')
         </div>
     </div>
	 <div class="card-header py-3">
      <h6 class="m-0 font-weight-bold text-primary float-left">Add Attribute To Product</h6>
      
    </div>
	 <div class="attribute_form">
	 
     
    
	 <div class="container">
	 
	 <form action="{{ route('admin.product_attribute.store')}}" method="POST">
	 @csrf
	 <input type="hidden" name="product_id" value="{{ $product_id}}">
		 <div class="row">
			 <div class="col-md-8">
				 <label for="title">Title</label>
				 <input type="text" class="form-control" id="title" name="title" placeholder="Enter title">
			 </div>
			 
			 <div class="col-md-4">
				 <label for="status">Status</label>
				 <select name="status" class="form-control">
				 <option value="active">Active</option>
				 <option value="inactive">InActive</option>
				 </select>
			 </div>
		 </div>
		 <div class="row">
				<div class="col-md-12">
					 <label for="value">Value</label>
					 <textarea  type="text" class="form-control" id="value" name="value" ></textarea>
				 </div>
		 </div>
		 
		 <div class="attribute_form_button">
			<button type="submit" class="btn btn-primary"> Submit </button>
		 </div>
	 </form>
	 </div>
	 </div>
	 
	 
	 
	 
    <div class="card-header py-3">
      <h6 class="m-0 font-weight-bold text-primary float-left">Product Attribute Lists</h6>
      
    </div>
    <div class="card-body">
      <div class="table-responsive">
        @if(count($attributes)>0)
        <table class="table table-bordered" id="product-dataTable" width="100%" cellspacing="0">
          <thead>
            <tr>
              <th>S.N.</th>
              <th>Title</th>
              <th>Value</th>
              <th>Status</th>
              <th>Action</th>
            </tr>
          </thead>
          <tfoot>
            <tr>
              <th>S.N.</th>
              <th>Title</th>
              <th>Value</th>
			  <th>Status</th>
              <th>Action</th>
            </tr>
          </tfoot>
          <tbody>
           
            @foreach($attributes as $attribute)   
             
                <tr>
                    <td>{{$attribute->id}}</td>
                    <td>{{$attribute->title}}</td>
                    <td><p>{!! htmlspecialchars_decode(urldecode($attribute->value ))!!}</p></td>
                    
                    <td>{{$attribute->status}}</td>
					
                   
					<td>
                        
                    <form method="POST" action="{{route('admin.product_attribute.destroy',[$attribute->id])}}">
                      @csrf 
                      @method('delete')
                          <button class="btn btn-danger btn-sm dltBtn" data-id={{$attribute->id}} style="height:30px; width:30px;border-radius:50%" data-toggle="tooltip" data-placement="bottom" title="Delete"><i class="fas fa-trash-alt"></i></button>
                     </form>
                    </td>
                    {{-- Delete Modal --}}
                    {{-- <div class="modal fade" id="delModal{{$user->id}}" tabindex="-1" role="dialog" aria-labelledby="#delModal{{$user->id}}Label" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                          <div class="modal-content">
                            <div class="modal-header">
                              <h5 class="modal-title" id="#delModal{{$user->id}}Label">Delete user</h5>
                              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                              </button>
                            </div>
                            <div class="modal-body">
                              <form method="post" action="{{ route('categorys.destroy',$user->id) }}">
                                @csrf 
                                @method('delete')
                                <button type="submit" class="btn btn-danger" style="margin:auto; text-align:center">Parmanent delete user</button>
                              </form>
                            </div>
                          </div>
                        </div>
                    </div> --}}
                </tr>  
            @endforeach
          </tbody>
        </table>
        
        @else
          <h6 class="text-center">No Attributes found!!! Please create Attribute</h6>
        @endif
      </div>
    </div>
</div>
@endsection

@push('styles')
  <link href="{{asset('backend/vendor/datatables/dataTables.bootstrap4.min.css')}}" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.css" />
  <link rel="stylesheet" href="{{asset('backend/summernote/summernote.min.css')}}">
  <style>
      div.dataTables_wrapper div.dataTables_paginate{
          display: none;
      }
      .zoom {
        transition: transform .2s; /* Animation */
      }

      .zoom:hover {
        transform: scale(5);
      }
  </style>
@endpush

@push('scripts')

  <!-- Page level plugins -->
  <script src="{{asset('backend/vendor/datatables/jquery.dataTables.min.js')}}"></script>
  <script src="{{asset('backend/vendor/datatables/dataTables.bootstrap4.min.js')}}"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

  <!-- Page level custom scripts -->
  <script src="{{asset('backend/js/demo/datatables-demo.js')}}"></script>
  <script>
      
      $('#product-dataTable').DataTable( {
        "scrollX": false
            "columnDefs":[
                {
                    "orderable":false,
                    "targets":[10,11,12]
                }
            ]
        } );

        // Sweet alert

        function deleteData(id){
            
        }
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
  <script src="{{asset('backend/summernote/summernote.min.js')}}"></script>
<script>
    

    $(document).ready(function() {
    $('#value').summernote({
      placeholder: "Write Value.....",
        tabsize: 2,
        height: 150
    });
    });
</script>
@endpush
