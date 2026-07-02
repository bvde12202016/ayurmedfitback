@extends('backend.layouts.master')

@section('title','Order Detail')

@section('main-content')
<div class="card">
  <h5 class="card-header">Order Edit</h5>
  <div class="card-body">
    <form action="{{route('admin.order.update',$order->id)}}" method="POST">
      @csrf
      @method('PATCH')
      <div class="form-group">
        <label for="status">Status :</label>
        <select name="status" id="" class="form-control" >
          <option value="">--Select Status--</option>
		  
		  @if($order->status=='new')
				<option id="pr"  value="process" {{(($order->status=='process')? 'selected' : '')}}>process</option>
				<option value="delivered" {{(($order->status=='delivered')? 'selected' : '')}}>Delivered</option>
				<option value="cancel" {{(($order->status=='cancel')? 'selected' : '')}}>Cancel</option>
			@elseif($order->status=='process')
			<option value="delivered" {{(($order->status=='delivered')? 'selected' : '')}}>Delivered</option>
				<option value="cancel" {{(($order->status=='cancel')? 'selected' : '')}}>Cancel</option>
				@elseif($order->status=='delivered')
				<option value="delivered" {{(($order->status=='delivered')? 'selected' : '')}}>Delivered</option>
				@else
					<option value="new" {{(($order->status=='new')? 'selected' : '')}}>New</option>
				@endif
        </select>
      </div>
	  
	  <div id="ex_order">
		  <div class="form-group">
			<label for="height">height :</label>
			<input  type="text" name="height" value="{{$order->height}}" class="form-control" @if($order->status == 'process' || $order->status == 'delivered' || $order->status == 'cancel') disabled="disabled" @endif>
		  </div>
		  <div class="form-group">
			<label for="height">Width :</label>
			<input type="text" name="width" class="form-control" value="{{$order->width}}"  @if($order->status == 'process' || $order->status == 'delivered' || $order->status == 'cancel') disabled="disabled" @endif>
		  </div>
		  <div class="form-group">
			<label for="height">Length :</label>
			<input type="text" name="length" class="form-control" value="{{$order->length}}"  @if($order->status == 'process' || $order->status == 'delivered' || $order->status == 'cancel') disabled="disabled" @endif>
		  </div>
		  <div class="form-group">
			<label for="height">Weight :</label>
			<input type="text" name="weight" class="form-control" value="{{$order->length}}"  @if($order->status == 'process' || $order->status == 'delivered' || $order->status == 'cancel') disabled="disabled" @endif>
		  </div>
	  </div>
	  

		<button type="submit" class="btn btn-primary">Update</button>

    </form>
  </div>
  <form action=
</div>

@endsection


@push('styles')
<style>
    .order-info,.shipping-info{
            background: #ecf9ff;
		padding: 20px;
		min-height: 600px;
        padding:20px;
    }
    .order-info h4,.shipping-info h4{
        text-decoration: underline;
    }
</style>

@endpush
