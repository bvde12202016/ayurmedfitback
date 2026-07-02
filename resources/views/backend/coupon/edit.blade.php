@extends('backend.layouts.master')

@section('main-content')

<div class="card">
    <h5 class="card-header">Edit Coupon</h5>
    <div class="card-body">
      <form method="post" action="{{route('admin.coupon.update',$coupon->id)}}" enctype="multipart/form-data">
        @csrf 
        @method('PATCH')
        <div class="form-group">
          <label for="inputTitle" class="col-form-label">Coupon Code</label>
          <div class="form-control">
			<p>{{$coupon->code}}</p>
		  </div>
          </div>
  
          <div class="form-group">
              <label for="type" class="col-form-label">Type</label>
              <div class="form-control">
				@if($coupon->type==1)
					<p>Fixed</p>
				@else
					<p>Percent</p>
				@endif
              </div>
          </div>
		  @if($coupon->target_type!=0 || $coupon->target_type!=null)
		  <div class="form-group">
              <label for="type" class="col-form-label">Target Type</label>
              <div class="form-control">
				@if($coupon->target_type==1)
					<p>Brand</p>
				@elseif($coupon->target_type==2)
					<p>Disease</p>
				@elseif($coupon->target_type==3)
					<p>Category</p>
				@else	
					<p>All</p>
				@endif
              </div>
          </div>
			@endif

			@if($coupon->target_type_id!=null && $coupon->target_type!=0 || $coupon->target_type!=null)
		  <div class="form-group">
              <label for="type" class="col-form-label">Target Type id</label>
              <div class="form-control">
				@foreach($datas as $data)
					@if($data !=null)
					<span style="background-color: gainsboro;padding: 2px 10px;border-radius: 2px;margin-right: 2px;">{{ $data->title }}</span>
					@endif
				@endforeach
              </div>
          </div>
			@endif
          <div class="form-group">
              <label for="inputTitle" class="col-form-label">Value </label>
              <div class="form-control">
				<p>{{$coupon->value}}</p>
			  </div>
              
          </div>
		  @if($coupon->min_cart_value!=null)
		  <div class="form-group">
              <label for="inputTitle" class="col-form-label">Min Cart Value </label>
              <div class="form-control">
				<p>{{$coupon->min_cart_value}}</p>
			  </div>
              
          </div>
          @endif
        <div class="form-group">
          <label for="status" class="col-form-label">Status</label>
          <select name="status" class="form-control">
            <option value="active" {{(($coupon->status=='active') ? 'selected' : '')}}>Active</option>
            <option value="inactive" {{(($coupon->status=='inactive') ? 'selected' : '')}}>Inactive</option>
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