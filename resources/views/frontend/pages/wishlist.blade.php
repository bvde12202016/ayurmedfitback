@extends('frontend.layout.master')
@section('content')


 <!--breadcrumbs area start-->
    <div class="breadcrumbs_area">
        <div class="container">   
            <div class="row">
                <div class="col-12">
                    <div class="breadcrumb_content">
                       <h3>Wishlist</h3>
                        <ul>
                            <li><a href="index.html">home</a></li>
                            <li>Wishlist</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>         
    </div>
    <!--breadcrumbs area end-->
    
    
    <!--wishlist area start -->
    <div class="wishlist_area mt-70">
        <div class="container">   
            <form action="#"> 
                <div class="row">
                    <div class="col-12">
                        <div class="table_desc wishlist">
                            <div class="cart_page">
                                <table>
                                    <thead>
                                        <tr>
                                           
                                            <th class="product_thumb">Image</th>
                                            <th class="product_name">Product</th>
                                            <th class="product-price">Price</th>
                                            <th class="product_quantity">Stock Status</th>
                                            <th class="product_total">Add To Cart</th>
											 <th class="product_remove">Delete</th>
                                        </tr>
                                    </thead>
                                    <tbody>
									@if($wishlist->count()>0)
										@foreach($wishlist as $list)
									
									@if($list['product'] != NULL)
                                        <tr>
                                           
                                            <td class="product_thumb"><a href="{{ route('product-detail',$list['product']->slug)}}"><img src="{{ $list['product'] ? $list['product']->photo_url : asset('images/default/default.png') }}" alt=""></a></td>
                                            <td class="product_name"><a href="{{ route('product-detail',$list['product']->slug)}}">{{ $list['product']->title}}</a></td>
												@if($list['product']->sale_price !=0 && $list['product']->sale_price !=NULL)
												<td class="product-price">Rs {{ $list['product']->sale_price}}</td>
											@else
												<td class="product-price">Rs {{ $list['product']->price}}</td>
											@endif
										
											@if($list['product']->stock >1)
												<td class="product_quantity"><span class="badge badge-info">In Stock</span></td>
											@else
												<td class="product_quantity"><span class="badge badge-primary">Out Of Stock</span></td>
											@endif
                                            <td class="product_total"><a href="{{ route('add-to-cart',$list['product']->slug)}}">Add To Cart</a></td>
											<td class="product_remove"><a href="{{ route('wishlist-delete',$list->id)}}">X</a></td>

                                        </tr>
									@endif
										@endforeach
									@else
									<tr> <td colspan="6"><strong>No product Available in Your Wishlist!!</strong></td></tr>										
									@endif

                                        

                                    </tbody>
                                </table>   
                            </div>  

                        </div>
                     </div>
                 </div>

            </form> 
            

        </div>
    </div>
    <!--wishlist area end -->
    
   @endsection