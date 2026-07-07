@extends('frontend.layout.master')
@section('content')

    
@if(isset($category) && $category->photo)
    <!--breadcrumbs area start-->
    <div class="breadcrumbs_area" style="
	background: url(../images/category/{{$category->id}}/{{$category->photo}}) no-repeat 0 0;
    background-size: contain;
    height: 200px;
    display: flex;
    align-items: center;" 
	>
        <div class="container">   
            <div class="row">
                <div class="col-12">
                    <div class="breadcrumb_content">
                        <h3>{{ $category->title ?? 'Shop'}}</h3>
                        <ul>
                            <li><a href="index.html">home</a></li>
                            <li>{{ $category->title ?? 'Shop'}}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>         
    </div>
@endif


@if(isset($category) && $category->banner_image)
    <!--breadcrumbs area start-->
    <div class="breadcrumbs_area" style="
	background: url(../images/brand/{{$category->id}}/{{$category->banner_image}}) no-repeat 0 0;
    background-size: contain;
    height: 200px;
    display: flex;
    align-items: center;" 
	>
        <div class="container">   
            <div class="row">
                <div class="col-12">
                    <div class="breadcrumb_content">
                        <h3>{{ $category->title ?? 'Shop'}}</h3>
                        <ul>
                            <li><a href="{{ url('/')}}">home</a></li>
                            <li>{{ $category->title ?? 'Shop'}}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>         
    </div>
@endif
    <!--breadcrumbs area end-->
    
    <!--shop  area start-->
    <div class="shop_area shop_fullwidth mt-70 mb-70">
        <div class="container">
            <div class="row">
				<div class="col-3">
					<div class="filter">
					
					
					@if($child_cat ?? '')
						<div class="category_filter mt-50">
						<h3>Category</h3>
						
							<ul>
							@foreach($child_cat ?? '' as $cat)
								<li><label onClick='window.location="{{ URL::current().'?sort='.$data['sort_order'].'&sort_brand='.$data['sort_brand'].'&sort_price='.$data['sort_price'].'&sort_cat='.$cat->id }}"' ><input type="checkbox" class="price_limit" name="price_limit" {{ $data['sort_cat']==$cat->id ? 'checked' : ''}} > {{ $cat->title}}</label></li>
							@endforeach
								
							</ul>
						</div>
					@endif
					@if($diseases ?? '')
						<div class="category_filter mt-50">
						<h3>Disease</h3>
						
							<ul class="subcategories">
							@foreach($diseases ?? '' as $disease)
								<li><label onClick='window.location="{{ URL::current().'?sort='.$data['sort_order'].'&sort_brand='.$data['sort_brand'].'&sort_price='.$data['sort_price'].'&sort_cat='.'&sort_disease='.$disease->id }}"' ><input type="checkbox" class="price_limit" name="price_limit" {{ $data['sort_disease']==$disease->id ? 'checked' : ''}} > {{ $disease->title}}</label></li>
							@endforeach
								
							</ul>
						</div>
					@endif
						<div class="price_filter mt-50">
						<h3>Price</h3>
							<ul>
								<li><label onClick='window.location="{{ URL::current().'?sort='.$data['sort_order'].'&sort_cat='.$data['sort_cat'].'&sort_brand='.$data['sort_brand'].'&sort_price=1' }}"' ><input type="checkbox" class="price_limit" name="price_limit" {{ $data['sort_price']==1 ? 'checked' : ''}} > Below Rs 199</label></li>
								<li><label onClick='window.location="{{ URL::current().'?sort='.$data['sort_order'].'&sort_cat='.$data['sort_cat'].'&sort_brand='.$data['sort_brand'].'&sort_price=2' }}"'><input type="checkbox" class="price_limit" name="price_limit" {{ $data['sort_price']==2 ? 'checked' : ''}} > Rs 199 - Rs 999</label></li>
								<li><label onClick='window.location="{{ URL::current().'?sort='.$data['sort_order'].'&sort_cat='.$data['sort_cat'].'&sort_brand='.$data['sort_brand'].'&sort_price=3' }}"'><input type="checkbox" class="price_limit" name="price_limit" {{ $data['sort_price']==3 ? 'checked' : ''}} > Rs 999 - Rs 2499</label></li>
								<li><label onClick='window.location="{{ URL::current().'?sort='.$data['sort_order'].'&sort_cat='.$data['sort_cat'].'&sort_brand='.$data['sort_brand'].'&sort_price=4' }}"'><input type="checkbox" class="price_limit" name="price_limit" {{ $data['sort_price']==4 ? 'checked' : ''}} > Rs 2500 - Rs 4999</label></li>
								<li><label onClick='window.location="{{ URL::current().'?sort='.$data['sort_order'].'&sort_cat='.$data['sort_cat'].'&sort_brand='.$data['sort_brand'].'&sort_price=5' }}"'><input type="checkbox" class="price_limit" name="price_limit" {{ $data['sort_price']==5 ? 'checked' : ''}} > Above Rs 5000</label></li>
							</ul>
								
						</div>
						<div class="brand_filter mt-50">
						<h3>Brand</h3>
							<ul>
							@foreach($brand as $bran)
							<li><label onClick='window.location="{{ URL::current().'?sort='.$data['sort_order'].'&sort_brand='.$bran->id.'&sort_price='.$data['sort_price'].'&sort_cat='.$data['sort_cat'] }}"' ><input type="checkbox" class="price_limit" name="price_limit" {{ $data['sort_brand']==$bran->id ? 'checked' : ''}} > {{ $bran->title}}</label></li>
							@endforeach
								
							</ul>
						</div>
					</div>
				</div>
                <div class="col-9">
                    <!--shop wrapper start-->
                    <!--shop toolbar start-->
                    <div class="shop_toolbar_wrapper">
                        
                       <div class="row">
                            <div class="col-2">
                            Sort By:
                        </div> 
						<div class="col-3">
                           <a href="{{ URL::current().'?sort=price_asc'.'&sort_cat='.$data['sort_cat'].'&sort_brand='.$data['sort_brand'].'&sort_price='.$data['sort_price'] }}"  @if($data['sort_order']=='price_asc')  style="color:#80b82d; " @endif > Price: Low to High</a>
                        </div> 
						<div class="col-3">
                            <a href="{{ URL::current().'?sort=price_desc'.'&sort_cat='.$data['sort_cat'].'&sort_brand='.$data['sort_brand'].'&sort_price='.$data['sort_price'] }}" @if($data['sort_order']=='price_desc')  style="color:#80b82d; " @endif >  Price: High to Low</a>
                        </div> 
                        </div> 
						<!--<div class="page_amount">
                            <p>Showing 1–9 of 21 results</p>
                        </div> -->
                        
                    </div>
                     <!--shop toolbar end-->
                     <div class="row shop_wrapper">
					
						@if(isset($category) && $category->products)
							@foreach($category->products as $product)
								<div class="col-lg-3 col-md-4 col-sm-6 col-12 "> 
									<div class="single_product">
										<div class="product_thumb">
											<a class="primary_img" href="{{ route('product-detail',$product->slug)}}"><img src="{{ asset('images/product'.'/'.$product->id.'/'.$product->photo)}}" alt=""></a>
											<a class="secondary_img" href="{{ route('product-detail',$product->slug)}}"><img src="{{ asset('images/product'.'/'.$product->id.'/'.$product->photo)}}" alt=""></a>
										</div>
										<div class="product_content grid_content">
											<h4 class="product_name"><a href="product-details.html">{{$product->title}}</a></h4>
											<div class="price_box"> 
												<span class="current_price">{{ number_format($product->sale_price,2)}}</span>
												<span class="old_price">{{ number_format($product->price,2)}}</span>
											</div>
										</div>
										<div class="product_content list_content">
											<h4 class="product_name"><a href="product-details.html">{{$product->title}}</a></h4>
											<div class="price_box"> 
												<span class="current_price">Rs {{ number_format($product->sale_price,2)}}</span>
												<span class="old_price">Rs {{ number_format($product->price,2)}}</span>
											</div>
											<div class="product_desc">
												<p>{!! urldecode(urldecode(urldecode(htmlspecialchars_decode($product->summary))))!!}</p>
											</div>
										</div>
									</div>
								</div>
							@endforeach
						@elseif(isset($products))
							@foreach($products as $product)
								<div class="col-lg-3 col-md-4 col-sm-6 col-12 "> 
									<div class="single_product">
										<div class="product_thumb">
											<a class="primary_img" href="{{ route('product-detail',$product->slug)}}"><img src="{{ asset('images/product'.'/'.$product->id.'/'.$product->photo)}}" alt=""></a>
											<a class="secondary_img" href="{{ route('product-detail',$product->slug)}}"><img src="{{ asset('images/product'.'/'.$product->id.'/'.$product->photo)}}" alt=""></a>
										</div>
										<div class="product_content grid_content">
											<h4 class="product_name"><a href="product-details.html">{{$product->title}}</a></h4>
											<div class="price_box"> 
												<span class="current_price">{{ number_format($product->sale_price,2)}}</span>
												<span class="old_price">{{ number_format($product->price,2)}}</span>
											</div>
										</div>
										<div class="product_content list_content">
											<h4 class="product_name"><a href="product-details.html">{{$product->title}}</a></h4>
											<div class="price_box"> 
												<span class="current_price">Rs {{ number_format($product->sale_price,2)}}</span>
												<span class="old_price">Rs {{ number_format($product->price,2)}}</span>
											</div>
											<div class="product_desc">
												<p>{!! urldecode(urldecode(urldecode(htmlspecialchars_decode($product->summary))))!!}</p>
											</div>
										</div>
									</div>
								</div>
							@endforeach
						@endif
					
                     </div>
                   

                    
                    <!--shop toolbar end-->
                    <!--shop wrapper end-->
                </div>
            </div>
        </div>
    </div>
    <!--shop  area end-->
    
  @endsection