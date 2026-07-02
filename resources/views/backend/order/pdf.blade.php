<style>
table, th, td {
  border: 1px solid black;
  border-collapse: collapse;
}
.center td{
	text-align:center;
	padding:5px;
}
.padd{
	padding:5px;
}
.img{
text-align:center;
	padding:5px;
}
</style>
<?php 
$number = $order->total_amount;
   $no = floor($number);
   $point = round($number - $no, 2) * 100;
   $hundred = null;
   $digits_1 = strlen($no);
   $i = 0;
   $str = array();
   $words = array('0' => '', '1' => 'one', '2' => 'two',
    '3' => 'three', '4' => 'four', '5' => 'five', '6' => 'six',
    '7' => 'seven', '8' => 'eight', '9' => 'nine',
    '10' => 'ten', '11' => 'eleven', '12' => 'twelve',
    '13' => 'thirteen', '14' => 'fourteen',
    '15' => 'fifteen', '16' => 'sixteen', '17' => 'seventeen',
    '18' => 'eighteen', '19' =>'nineteen', '20' => 'twenty',
    '30' => 'thirty', '40' => 'forty', '50' => 'fifty',
    '60' => 'sixty', '70' => 'seventy',
    '80' => 'eighty', '90' => 'ninety');
   $digits = array('', 'hundred', 'thousand', 'lakh', 'crore');
   while ($i < $digits_1) {
     $divider = ($i == 2) ? 10 : 100;
     $number = floor($no % $divider);
     $no = floor($no / $divider);
     $i += ($divider == 10) ? 1 : 2;
     if ($number) {
        $plural = (($counter = count($str)) && $number > 9) ? 's' : null;
        $hundred = ($counter == 1 && $str[0]) ? ' and ' : null;
        $str [] = ($number < 21) ? $words[$number] .
            " " . $digits[$counter] . $plural . " " . $hundred
            :
            $words[floor($number / 10) * 10]
            . " " . $words[$number % 10] . " "
            . $digits[$counter] . $plural . " " . $hundred;
     } else $str[] = null;
  }
  $str = array_reverse($str);
  $result = implode('', $str);
  $points = ($point) ?
    "." . $words[$point / 10] . " " . 
          $words[$point = $point % 10] : '';
 
?>
<table>
<tbody>
@php
    $shipping_state=DB::table('shippings')->where('id',$order->state)->pluck('type');
	$shipping = str_replace(array(':','"','[',']', '-', '/', '*'), '', $shipping_state);
  $saaub_total = 0;
    @endphp
<tr>
<td colspan="3" class="img">
<img src="{{ asset('images/logo-bill.png')}}">
</td>
<td colspan="3" class="padd">
<p><strong>AMF ENTERPRISES</strong></p>
<p><strong>Cambrij school wali gali, new madho nagar Saharanpur</strong></p>
<p><strong>Uttar Pradesh-247001 (09)</strong></p>
<p><strong>Mobile No.: 8791311397</strong></p>
<p><strong>E-mail: support@ayurmedfit.com</strong></p>
<p><strong>GSTIN:09AIAPG8471D1ZD</strong></p>
</td>
<td colspan="6" class="padd"><br />
<p><strong>NAME: {{$order->first_name}} {{$order->last_name}}</strong></p>
<p><strong>ADDRESS: {{ $order->address1 }}, {{$order->address2}}</strong></p>
<p><strong>STATE: {{$shipping}}</strong></p>
<p><strong>PIN CODE: {{$order->post_code}}</strong></p>
<p><strong>MOBILE NUMBER: {{$order->phone}}</strong></p>
</td>
</tr>
<tr class="center">
<td colspan="4">
<p><strong>ORDER/INVOICE NO: {{$order->order_number}}</strong></p>
</td>
<td colspan="1">
<p>
<strong> GST INVOICE </strong></p>
</td>
<td colspan="7">
<p><strong>INVOICE DATE: {{$order->created_at->format('D d M, Y')}} at {{$order->created_at->format('g : i a')}}</strong></p>
</td>
</tr>
<tr class="center">
<td>
<p><strong>S.NO</strong></p>
</td>
<td>
<p><strong>HSN</strong></p>
</td>
<td>
<p><strong>ITEM NAME</strong></p>
</td>
<td>
<p><strong>SIZE</strong></p>
</td>
<td>
<p><strong>QNTY</strong></p>
</td>
<td>
<p><strong>MRP</strong></p>
</td>
<td>
<p><strong>DIS.</strong></p>
</td>
<td>
<p><strong>AMT.</strong></p>
</td>
<td>
<p><strong>GST</strong></p>
</td>
<td>
<p><strong>GST(RS)</strong></p>
</td>
<td>
<p><strong>Taxable AMT.</strong></p>
</td>
<td>
<p><strong>TOTAL AMT.</strong></p>
</td>
</tr>
@foreach($order->products as $key=>$cart_product)
@php
$saaub_total += ($cart_product->tax*$cart_product->quantity);
@endphp
<tr class="center">

<td>
<p><strong>{{ $key+1 }}</strong></p>
</td>
<td>
<p><strong>{{ $cart_product->hsn_code }}</strong></p>
</td>
<td>
<p><strong>{{  $cart_product->product_title }}</strong></p>
</td>
<td>
<p><strong>{{  $cart_product->size_title }}</strong></p>
</td>
<td>
<p><strong>{{ $cart_product->quantity }}</strong></p>
</td>
<td>
<p><strong>{{ number_format($cart_product->product_price,2) }}</strong></p>
</td>
<td>
<p><strong>{{ number_format($cart_product->product_price-$cart_product->price,2)  }}</strong></p>
</td>
<td>
<p><strong>{{  number_format($cart_product->price,2) }}</strong></p>
</td>
<td>
<p><strong>{{ $cart_product->gst_per }}%</strong></p>
</td>
<td>
<p><strong>{{  number_format($cart_product->tax,2) }}</strong></p>
</td>
<td>
<p><strong>{{  number_format($cart_product->amount*$cart_product->quantity,2)-$cart_product->tax }}</strong></p>
</td>
<td>
<p><strong>{{  number_format(($cart_product->amount*$cart_product->quantity)+($cart_product->tax*$cart_product->quantity),2) }}</strong></p>
</td>
</tr>


@endforeach
<?php $shiping_gst = round($order->shipping_amount/(100+$order->max_gst)*$order->max_gst,0); ?>
<tr class="center">
<td colspan="7">
<p style="text-align:right;"><strong>Shipping Charges</strong></p>
</td>

<td>
	<strong>{{ $order->shipping_amount }}</strong>
</td>
<td>
	<strong>{{ $order->max_gst }}</strong>
</td>
<td>
	<strong>{{ $shiping_gst }}</strong>
</td>
<td>
	<strong>{{ $order->shipping_amount-$shiping_gst }}</strong>
</td>
<td>
	<strong>{{ $order->shipping_amount }}</strong>
</td>
</tr>
<tr>
<td colspan="6"><br />
<p> &nbsp;<strong>GST AMOUNT RS. ({{ $saaub_total }})</strong></p>
<p> &nbsp;<strong>TAX BEFORE GST AFTER DISCOUNT RS. ({{ $order->sub_total-$order->total_tax }})</strong></p>
</td>
<td colspan="6" style="padding:5px 10px;">
<p><strong>TAXABLE AMOUNT</strong> <span style="float:right;"><strong>Rs {{ $order->sub_total-$order->total_tax }}</strong></span></p>
<p><strong>SHIPPING COST </strong><span style="float:right;"><strong>Rs {{ $order->shipping_amount }}</strong></span></p>


@if($order->shipping_id == 1)
<p><strong>CGST</strong><span style="float:right;"><strong>Rs {{ $saaub_total/2 }}</strong></span></p>
<p><strong>SGST</strong><span style="float:right;"><strong>Rs {{ $saaub_total/2 }}</strong></span></p>
<p><strong>IGST</strong><span style="float:right;"><strong>Rs 0</strong></span></p>
@else
<p><strong>CGST</strong><span style="float:right;"><strong>Rs 0</strong></span></p>
<p><strong>SGST</strong><span style="float:right;"><strong>Rs 0</strong></span></p>
<p><strong>IGST</strong><span style="float:right;"><strong>Rs {{ $saaub_total }}</strong></span></p>
@endif
<p><strong>COUPON</strong><span style="float:right;"><strong>Rs {{ $order->discounted_amount }}</strong></span></p>
<p><strong>TOTAL AMOUNT</strong><span style="float:right;"><strong>Rs {{ $order->total_amount+$saaub_total+$order->shipping_amount }}</strong></span></p>
</td>
</tr>
<tr>
<td colspan="12">
<p>&nbsp;&nbsp; <strong style="text-transform: uppercase;">AMOUNT IN WORDS: <?php  echo $result . "Rupees  " ?></strong></p>
</td>
</tr>
<tr>
<td colspan="12">
<p style="text-align:center;"><strong>THANKS FOR SHOPPING WITH US</strong></p>
<p style="text-align:center;"><strong>STAY HOME&hellip; STAY SAFE&hellip;&nbsp;</strong></p>
<p style="text-align:center;"><strong>*THIS IS COMPUTER GENERATED BILL. SO, NO SIGNATURE IS REQUIRED</strong></p>
</td>
</tr>
</tbody>
</table>