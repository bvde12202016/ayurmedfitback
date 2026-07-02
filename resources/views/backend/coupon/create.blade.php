@extends('backend.layouts.master')

@section('main-content')
<style>
#target-type-details{
	display:none;
}
#target-type-id-show{
	display:none;
}
</style>
<div class="card">
    <h5 class="card-header">Add Coupon</h5>
    <div class="card-body">
      <form method="post" action="{{route('admin.coupon.store')}}" enctype="multipart/form-data">
        {{csrf_field()}}
        <div class="form-group">
        <label for="inputTitle" class="col-form-label">Coupon Code <span class="text-danger">*</span></label>
        <input id="inputTitle" type="text" name="code" placeholder="Enter Coupon Code"  value="{{old('code')}}" class="form-control">
        @error('code')
        <span class="text-danger">{{$message}}</span>
        @enderror
        </div>

        <div class="form-group">
            <label for="type" class="col-form-label">Type <span class="text-danger">*</span></label>
            <select name="type" id="type" class="form-control">
                <option value="1">Fixed</option>
                <option value="2">Percent</option>
            </select>
            @error('type')
            <span class="text-danger">{{$message}}</span>
            @enderror
        </div>
		<div id="target-type-details">
		<div class="form-group">
            <label for="type" class="col-form-label">Target Type</label>
            <select name="target_type" id="target-type" class="form-control">
                <option selected value="null">All</option>
                <option value="1">Brand</option>
                <option value="2">Disease</option>
                <option value="3">Category</option>
            </select>
            @error('type')
            <span class="text-danger">{{$message}}</span>
            @enderror
        </div>
		<div class="form-group" id="target-type-id-show">
            <label for="target_type_id" class="col-form-label">Target Type </label>
           <!-- <select name="target_type_id[]" id="target-type-id"  class="js-example-basic-multiple"  multiple="multiple">-->
            <select name="target_type_id[]" id="target-type-id" class="form-control">
            </select>
            @error('type')
            <span class="text-danger">{{$message}}</span>
            @enderror
        </div>
		</div>
        <div class="form-group">
            <label for="inputTitle" class="col-form-label">Value <span class="text-danger">*</span></label>
            <input id="inputTitle" type="number" name="value" placeholder="Enter Coupon value"  value="{{old('value')}}" class="form-control">
            @error('value')
            <span class="text-danger">{{$message}}</span>
            @enderror
        </div>
        <div class="form-group">
            <label for="inputTitle" class="col-form-label">Min Value Of Order</label>
            <input id="inputTitle" type="number" name="min_cart_value" placeholder="Enter Min Cart value"  value="{{old('min_cart_value')}}" class="form-control">
            @error('min_cart_value')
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
          <button type="reset" class="btn btn-warning">Reset</button>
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
<script src="/vendor/laravel-filemanager/js/stand-alone-button.js"></script>
<script src="{{asset('backend/summernote/summernote.min.js')}}"></script>
<script>
    $('#type').on('click',function(){
		var type=$('#type').val();
		if(type==2){
			$('#target-type-details').show();
		}else{
			$('#target-type-details').hide();
		}
	});
</script>
<script>
    $('#target-type').on('click',function(){
		var type_id=$('#target-type').val();
		if(type_id==1 || type_id==2 || type_id==3){
			$('#target-type-id-show').show();
			
				$.ajax({
				url: 'gettraget/'+type_id,
				type: 'get',
				dataType: 'json',
				success: function(response){
					$('#target-type-id').empty();
					var len = 0;
					if(response['data'] != null){
					len = response['data'].length;
					}
					if(len > 0){
					for(var i=0; i<len; i++){
		
						var id = response['data'][i].id;
						var title = response['data'][i].title;
		
						var option = "<option value='"+id+"'>"+title+"</option>"; 
		
						$("#target-type-id").append(option); 
					}
					}
		
				}
				});
			
		}else{
			$('#target-type-id').empty(); 
			$('#target-type-id-show').hide();
		}
	});
</script>
@endpush