@extends('backend.layouts.master')

@section('title','Order Detail')

@section('main-content')
<div class="card">
<h5 class="card-header">Order      
<a href="{{route('admin.order.edit',$order->id)}}" class="btn btn-primary btn-sm float-right mr-1" style="margin:0px 5px;" data-toggle="tooltip" title="edit" data-placement="bottom">Update Status</a> 
<a href="{{route('admin.order.pdf',$order->id)}}" class=" btn btn-sm btn-primary shadow-sm float-right"><i class="fas fa-download fa-sm text-white-50"></i> Generate PDF</a>
  </h5>
  <div class="card-body">
    @if($order)
    

    <section class="confirmation_part section_padding">
      <div class="order_boxes">
        <div class="row">
          <div class="col-lg-6 col-lx-4">
            <div class="order-info">
              <h4 class="text-center pb-4">ORDER INFORMATION</h4>
              <table class="table">
                    <tr class="">
                        <td>Order Number</td>
                        <td> : {{$order->order_number}}</td>
                    </tr>
                    <tr>
                        <td>Order Date</td>
                        <td> : {{$order->created_at->format('D d M, Y')}} at {{$order->created_at->format('g : i a')}} </td>
                    </tr>
                    <tr>
                        <td>Quantity</td>
                        <td> : {{$order->quantity}}</td>
                    </tr>
                    <tr>
                        <td>Order Status</td>
                        <td> : {{$order->status}}</td>
                    </tr>
                    <tr>
                      @php
                          $shipping_state=DB::table('shippings')->where('id',$order->state)->pluck('type');
                          
                      @endphp
					  
					  
                    </tr>
                    <tr>
                      <td>Coupon</td>
                      <td> : Rs {{number_format($order->discounted_amount,2)}}</td>
                    </tr>
                    <tr>
                        <td>Total Amount</td>
                        <td> : Rs {{number_format($order->total_amount,2)}}</td>
                    </tr>
                    <tr>
                        <td>Payment Method</td>
                        <td> : @if($order->payment_method=='cod') Cash on Delivery @else  Razorpay @endif</td>
                    </tr>
                    <tr>
                        <td>Payment Status</td>
                        <td> : {{$order->payment_status}}</td>
                    </tr>
              </table>
            </div>
          </div>

          <div class="col-lg-6 col-lx-4">
            <div class="shipping-info">
              <h4 class="text-center pb-4">SHIPPING INFORMATION</h4>
              <table class="table">
                    <tr class="">
                        <td>Full Name</td>
                        <td> : {{$order->first_name}} {{$order->last_name}}</td>
                    </tr>
                    <tr>
                        <td>Email</td>
                        <td> : {{$order->email}}</td>
                    </tr>
                    <tr>
                        <td>Phone No.</td>
                        <td> : {{$order->phone}}</td>
                    </tr>
                    <tr>
                        <td>Address</td>
                        <td> : {{$order->address1}}, {{$order->address2}}</td>
                    </tr>
                    <tr>
                        <td>City</td>
                        <td> : {{$order->city}} </td>
                    </tr>
                    <tr>
                        <td>State</td>
                        <td> : {{$shipping_state[0] ?? ''}}</td>
                    </tr>
					<tr>
                        <td>Country</td>
                        <td> : {{$order->country}}</td>
                    </tr>
                    <tr>
                        <td>Post Code</td>
                        <td> : {{$order->post_code}}</td>
                    </tr>
					
					
              </table>
            </div>
          </div>
        </div>
      </div>
    </section>
    @endif

  </div>
</div>

@php
$saaub_total =0;
@endphp
<div class="card" style="padding:10px;">

  <table class="cart_table"  border="1" width="100%">
      
    <tr><th>S. NO</th><th>HSN</th><th> Product Name (size)</th><th>MRP</th><th>Dis.</th><th>AMT.</th><th>QNTY</th><th>GST</th><th>GST(Rs)</th><th>Total Amt.</th></tr>
    @php ($i = 1)@endphp
     @foreach($order->products as $products)
      @php
$saaub_total += ($products->tax*$products->quantity);
@endphp
        <tr>
        <td>{{ $i++ }}</td>
        <td>{{ $products->hsn_code }}</td>
        <td>{{  $products->product_title }}-{{  $products->size_title }}</td>
        <td>Rs {{ number_format($products->product_price,2) }}</td>
        <td>Rs {{ number_format($products->product_price-$products->price,2)  }}</td>
        <td>Rs {{  number_format($products->price,2) }}</td>
		<td>{{ $products->quantity }}</td>
        <td>{{ $products->gst_per }}%</td>
        <td>Rs {{  number_format($products->tax*$products->quantity,2) }}</td>
        <td>Rs {{  number_format(($products->amount*$products->quantity)+($products->tax*$products->quantity),2) }}</td>
      @endforeach
      <tfoot>
      <tr>
      <th colspan="8"></th>
      <th>Taxable Amount</th>
      <th>Rs {{ number_format($order->sub_total,2)}}</th>
      

        </tr>
		<tr>
      <th colspan="8"></th>
      <th>Discount</th>
      <th>Rs -{{ number_format($order->discounted_amount,2)}}</th>
      

        </tr>

        <tr>
		<th colspan="8"></th>
      <th>Shipping Amount</th>
      <th>Rs {{ number_format($order->shipping_amount,2)}}</th>
      

        </tr>
	@if($order->shipping_id==1)
    <tr>
		<th colspan="8"></th>
		<th>CGST</th>
		<th>Rs {{ number_format($saaub_total/2,2) }}</th>
    </tr>
	<tr>
        <th colspan="8"></th>
		<th>SGST</th>
		<th>Rs {{ number_format($saaub_total/2,2) }}</th>
    </tr>
	<tr>
        <th colspan="8"></th>
		<th>IGST</th>
		<th>---</th>
    </tr>
@else
	<tr>
		<th colspan="8"></th>
		<th>CGST</th>
		<th>---</th>
    </tr>
	<tr>
        <th colspan="8"></th>
		<th>SGST</th>
		<th>---</th>
    </tr>
	<tr>
        <th colspan="8"></th>
		<th>IGST</th>
		<th>Rs {{ number_format($saaub_total,2) }}</th>
    </tr>
@endif
        <tr>
      <th colspan="8"></th>
      <th>Round off</th>
      <th>Rs {{ number_format($order->total,2)}}</th>
      

        </tr>
        <tr>
      <th colspan="8"></th>
      <th>Total</th>
      <th>Rs {{ number_format(($order->total_amount+$saaub_total+$order->shipping_amount),2)}}</th>
      

        </tr>
    

       
      </tfoot>
  </table>
</div>


@endsection



@push('styles')
<style>
    .order-info,.shipping-info{
        background: #ecf9ff;
		padding: 20px;
		min-height: 600px;
    }
    .order-info h4,.shipping-info h4{
        text-decoration: underline;
    }
  
  .cart_table td,.cart_table th{

    padding: 5px;


  }
</style>
@endpush