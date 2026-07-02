@extends('frontend.layout.master')
@section('content')
<div class="breadcrumbs_area">
   <div class="container">
      <div class="row">
         <div class="col-12">
            <div class="breadcrumb_content">
               <h1>{{ $category->title }}</h1>
               <ul>
                  <li><a href="{{ url('/') }}">home</a></li>
                  <li>{{ $category->title }}</li>
               </ul>
            </div>
         </div>
      </div>
   </div>
</div>
<div class="shop_area shop_reverse mt-70 mb-70">
   <div class="container">
      <div class="row">
         <div class="col-lg-3 col-md-12">
            <!--sidebar widget start-->
            <aside class="sidebar_widget">
               <div class="widget_inner">
                  @if(count($child_cat)>0)
                  <div class="widget_list  widget_manus ">
                     <h3>{{ $category->title }}</h3>
                     <ul class="subcategories">
                        @foreach($child_cat as $sub_category)
                        <li><a href="{{  route('sub-category',$sub_category->slug) }}">{{ $sub_category->title }}</a></li>
                        @endforeach
                     </ul>
                  </div>
                  @endif
                  <div class=" widget_list widget_manus">
                     <h3>Brand</h3>
                     <ul class="brand_subcategories">
                       @foreach($brand as $s_brand)
							<li><a href="{{ route('brand',$s_brand->slug)}}">{{$s_brand->title}}</a></li>
                        @endforeach
                     </ul>
                  </div>
                  @if($diseases ?? '')
                  <div class="widget_list widget_manus">
                     <h3>Disease</h3>
                     <ul class="subcategories">
                        @foreach($diseases ?? '' as $disease)
                        <li><label onClick='window.location="{{ URL::current().'?sort='.$data['sort_order'].'&sort_brand='.$data['sort_brand'].'&sort_price='.$data['sort_price'].'&sort_cat='.'&sort_disease='.$disease->id }}"' ><input type="checkbox" class="price_limit" name="price_limit" {{ $data['sort_disease']==$disease->id ? 'checked' : ''}} > {{ $disease->title}}</label></li>
                        @endforeach
                     </ul>
                  </div>
                  @endif
                  <div class=" widget_list widget_manus">
                     <h3>Price</h3>
                     <ul >
                        <li><label onClick='window.location="{{ URL::current().'?sort='.$data['sort_order'].'&sort_cat='.$data['sort_cat'].'&sort_brand='.$data['sort_brand'].'&sort_price=1' }}"' ><input type="checkbox" class="price_limit" name="price_limit" {{ $data['sort_price']==1 ? 'checked' : ''}} > Below Rs 199</label></li>
                        <li><label onClick='window.location="{{ URL::current().'?sort='.$data['sort_order'].'&sort_cat='.$data['sort_cat'].'&sort_brand='.$data['sort_brand'].'&sort_price=2' }}"'><input type="checkbox" class="price_limit" name="price_limit" {{ $data['sort_price']==2 ? 'checked' : ''}} > Rs 199 - Rs 999</label></li>
                        <li><label onClick='window.location="{{ URL::current().'?sort='.$data['sort_order'].'&sort_cat='.$data['sort_cat'].'&sort_brand='.$data['sort_brand'].'&sort_price=3' }}"'><input type="checkbox" class="price_limit" name="price_limit" {{ $data['sort_price']==3 ? 'checked' : ''}} > Rs 999 - Rs 2499</label></li>
                        <li><label onClick='window.location="{{ URL::current().'?sort='.$data['sort_order'].'&sort_cat='.$data['sort_cat'].'&sort_brand='.$data['sort_brand'].'&sort_price=4' }}"'><input type="checkbox" class="price_limit" name="price_limit" {{ $data['sort_price']==4 ? 'checked' : ''}} > Rs 2500 - Rs 4999</label></li>
                        <li><label onClick='window.location="{{ URL::current().'?sort='.$data['sort_order'].'&sort_cat='.$data['sort_cat'].'&sort_brand='.$data['sort_brand'].'&sort_price=5' }}"'><input type="checkbox" class="price_limit" name="price_limit" {{ $data['sort_price']==5 ? 'checked' : ''}} > Above Rs 5000</label></li>
                     </ul>
                  </div>
                  <div class="widget_list banner_widget">
                     <div class="banner_thumb">
                         <label class="reset" onClick='window.location="{{ URL::current()}}"'> Reset</label>
                     </div>
                  </div>
               </div>
            </aside>
            <!--sidebar widget end-->
         </div>
         <div class="col-lg-9 col-md-12">
            <!--shop wrapper start-->
            <!--shop toolbar start-->
            <div class="shop_toolbar_wrapper row">
               <div class="shop_toolbar_btn col-lg-4">
                  <button data-role="grid_3" type="button" class=" btn-grid-3" data-toggle="tooltip" title="3"></button>
                  <button data-role="grid_4" type="button" class=" btn-grid-4" data-toggle="tooltip" title="4"></button>
                  <button data-role="grid_list" type="button" class="active btn-list" data-toggle="tooltip" title="List"></button>
               </div>
               <div class="page_amount col-lg-4">
               @if($category->products)
                  <p>Total Results: <?php echo count($category->products); ?></p>
                  @else
                  <p>Total Results: No Products</p>
                  @endif
               </div>
               <div class="niceselect_option col-lg-4">
			   
                 <!-- <form class="select_option" action="#">
                     <select name="orderby" id="short">
                        <option selected="" value="1">Sort by average rating</option>
                        <option value="2">Sort by popularity</option>
                        <option value="4">Sort by price: low to high</option>
                        <option value="5">Sort by price: high to low</option>
                     </select>
                  </form>-->
               </div>
            </div>
            <!--shop toolbar end-->
            <div class="row shop_wrapper grid_4">
               @if($category->products)
               @foreach($category->products as $product)
               @if($product !=NULL)
               <div class="col-md-4 col-6 col-sm-6 col-lg-3 ">
                  <div class="single_product">
                     <div class="product_thumb">
                        <a class="primary_img" href="{{ route('product-detail',$product->slug)}}"><img src="{{ asset('images/product'.'/'.$product->id.'/'.$product->photo)}}" alt=""></a>
                        <a class="secondary_img" href="{{ route('product-detail',$product->slug)}}"><img src="{{ asset('images/product'.'/'.$product->id.'/'.$product->photo)}}" alt=""></a>
                     </div>
                     <div class="product_content grid_content">
                        <h4 class="product_name"><a href="{{ route('product-detail',$product->slug)}}">{{$product->title}}</a></h4>
                        <div class="price_box"> 
							@if( $product->sale_price && $product->sale_price!=$product->price)
								<p><span class="home old_price"> <span>MRP &#x20b9; {{ $product->price}}</span></span> <span class="home current_price"><span><?php $discount = $product->price-$product->sale_price; ?><?php echo round(($discount/$product->sale_price)*100); ?>% Off</span></span></p>
								<span class="home current_price">  <span>&#x20b9; {{ $product->sale_price}}</span> </span>
								
							@elseif( $product->sale_price && $product->sale_price==$product->price)
                                <span class="home current_price">MRP <span>&#x20b9; {{ $product->price}}</span></span>
							@else
								<span class="home current_price">MRP <span>&#x20b9; {{ $product->price}}</span></span>
							@endif
                        </div>
                        <!--<a class="addtocart-thumb" href="cart.html" title="Add to cart">Add to Cart</a>-->
                     </div>
                     <div class="product_content list_content">
                        <h4 class="product_name"><a href="{{ route('product-detail',$product->slug)}}">{{$product->title}}</a></h4>
                        <div class="price_box"> 
							@if( $product->sale_price && $product->sale_price!=$product->price)
								<p><span class="home old_price"> <span>MRP &#x20b9; {{ $product->price}}</span></span> <span class="home current_price"><span><?php $discount = $product->price-$product->sale_price; ?><?php echo round(($discount/$product->sale_price)*100); ?>% Off</span></span></p>
								<span class="home current_price">  <span>&#x20b9; {{ $product->sale_price}}</span> </span>
								
							@elseif( $product->sale_price && $product->sale_price==$product->price)
                                <span class="home current_price">MRP <span>&#x20b9; {{ $product->price}}</span></span>
							@else
								<span class="home current_price">MRP <span>&#x20b9; {{ $product->price}}</span></span>
							@endif
                        </div>
                        <div class="product_desc">
                           <p>{!! urldecode(urldecode(urldecode(htmlspecialchars_decode($product->summary))))!!}</p>
                        </div>
                        <!--<div class="action_links list_action_right">
                           <ul>
                               <li class="add_to_cart"><a href="cart.html" title="Add to cart">Add to Cart</a></li>
                            
                                <li class="wishlist"><a href="wishlist.html" data-tippy="Add to Wishlist" data-tippy-placement="top" data-tippy-arrow="true" data-tippy-inertia="true"><span class="lnr lnr-heart"></span></a></li> 
                            
                           </ul>
                           </div>-->
                     </div>
                  </div>
               </div>
               @endif
               @endforeach
               @endif
            </div>
            <!--    <div class="shop_toolbar t_bottom">
               <div class="pagination">
                   <ul>
                       <li class="current">1</li>
                       <li><a href="#">2</a></li>
                       <li><a href="#">3</a></li>
                       <li class="next"><a href="#">next</a></li>
                       <li><a href="#">&gt;&gt;</a></li>
                   </ul>
               </div>
               </div>-->
            <!--shop toolbar end-->
            <!--shop wrapper end-->
         </div>
      </div>
   </div>
</div>
@endsection