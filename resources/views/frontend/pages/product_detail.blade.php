@extends('frontend.layout.master')
@section('content')


<style>
		/* Rating */
		.rating_box {
		display: inline-flex;
		}

		.star-rating {
		font-size: 0;
		padding-left: 10px;
		padding-right: 10px;
		}

		.star-rating__wrap {
		display: inline-block;
		font-size: 1rem;
		}

		.star-rating__wrap:after {
		content: "";
		display: table;
		clear: both;
		}

		.star-rating__ico {
		float: right;
		padding-left: 2px;
		cursor: pointer;
		color: #80b82d;
		font-size: 16px;
		margin-top: 5px;
		}

		.star-rating__ico:last-child {
		padding-left: 0;
		}

		.star-rating__input {
		display: none;
		}

		.star-rating__ico:hover:before,
		.star-rating__ico:hover ~ .star-rating__ico:before,
		.star-rating__input:checked ~ .star-rating__ico:before {
		content: "\F005";
		}

	</style>


 <div class="breadcrumbs_area">
        <div class="container">   
            <div class="row">
                <div class="col-12">
                    <div class="breadcrumb_content">
                        <ul>
                            <li><a href="{{ url('/')}}">home</a></li>
                            <li>{{ $product->title}}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>         
    </div>
    <!--breadcrumbs area end-->
    
    <!--product details start-->
    <div class="product_details mt-70 mb-70">
        <div class="container">
            <div class="row">
                <div class="col-lg-5 col-md-5">
                    <div class="product-details-tab">
                        <div id="img-1" class="zoomWrapper single-zoom">
                            <a href="#">
                                <img id="zoom1" src="{{ asset('images/product/'.'/'.$product->id.'/'.$product->photo)}}" data-zoom-image="{{ asset('images/product/'.'/'.$product->id.'/'.$product->photo)}}" alt="big-1">
                            </a>
                        </div>
						@php
						$gallery=DB::table('gallery')->where('product_id',$product->id)->get();
						@endphp
                        <div class="single-zoom-thumb">
                            <ul class="s-tab-zoom owl-carousel single-product-active" id="gallery_01">
                                <li id="thumb_xyz" >
                                    <a href="#" id="thumb_xyz"  class="elevatezoom-gallery active" data-update="" data-image="{{ asset('images/product/'.'/'.$product->id.'/'.$product->photo)}}" data-zoom-image="{{ asset('images/product/'.'/'.$product->id.'/'.$product->photo)}}">
                                        <img id="thumb_xyz" src="{{ asset('images/product/'.'/'.$product->id.'/'.$product->photo)}}" alt="zo-th-1"/>
                                    </a>

                                </li> 
								@foreach($gallery as $image)
                                <li id="thumb_{{ $image->id}}" >
                                    <a   href="javascript:void(0)" id="thumb_{{ $image->id}}"  class="elevatezoom-gallery active" data-update="" data-image="{{ asset('images/product/gallery'.'/'.$image->image)}}" data-zoom-image="{{ asset('images/product/gallery'.'/'.$image->image)}}">
                                        <img id="thumb_{{ $image->id}}" src="{{ asset('images/product/gallery'.'/'.$image->image)}}" alt="{{ $image->alt}}"/>
                                    </a>

                                </li>
								@endforeach
                                
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7 col-md-7">
                    <div class="product_d_right">
                       <form action="{{ route('single-add-to-cart')}}" method="POST">
					   @csrf
                           
                            <h1><a href="javascript:void(0)">{{ $product->title}}  <span id="ml">({{ $product->size}})</span></a></h1>
                           
                            
                            <div class="price_box">
								@if($product->sale_price && $product->sale_price!=$product->price)
									<p><span class="product_old_price" > MRP &#x20b9;<span id="product_old_price"> {{ $product->price}}</span></span> <span class="per_discount"><span id="discount"><?php $discount = $product->price-$product->sale_price; ?><?php echo round(($discount/$product->sale_price)*100); ?></span>% Off</span></p>
								<span class="home current_price"> &#x20b9; <span id="sale_price"> {{ $product->sale_price}}</span> </span>
								@elseif($product->sale_price && $product->sale_price == $product->price)
									<span class="current_price" id="sale_price"> &#x20b9;  {{ $product->price}}</span>
								@else
									<span class="current_price" id="sale_price"> &#x20b9;  {{ $product->sale_price}}</span>	
								@endif
								<br>
								<span class="include_tax pt-2">(Inclusive of all taxes)</span>
                                
                            </div>
                            <div class="product_desc">
                                <p>{!! htmlspecialchars_decode(urldecode(urldecode(urldecode($product->summary)))) !!}</p>
                            </div>
							@php
							$sizes=DB::table('size_variant')->where('product_id',$product->id)->get();
							@endphp
							<input type="hidden" name="product_id" value="{{ $product->id}}">
							<input type="hidden" name="slug" value="{{ $product->slug}}">
							@if($sizes->count()>0)
                            <div class="product_variant color">
						<input type="hidden" name="size_id" value="null" id="main_size_id">
						
                                <h3>Available Strength : </h3>
                                
                                <ul>
									<li class="color 1 selected" data-size-id="NULL" data-attr="xyz"  data-sale-price="{{ $product->sale_price}}" data-price="{{ $product->price}}" data-weight="{{ $product->size}}">
										<a href="javascript:void(0)" >{{ $product->size}}
											<br>
											<span class="variant_price">( &#x20b9;  {{ $product->sale_price}}) </span>
										</a>
									</li>
								@foreach($sizes as $size)
                                    <li class="color 1" data-size-id="{{ $size->id}}" data-attr="{{ $size->image}}" data-sale-price="{{ $size->sale_price}}" data-price="{{ $size->price}}" data-weight="{{ $size->size}}">
										<a href="javascript:void(0)"  data-attr="{{ $size->image}}" >{{ $size->size}}
											<br>
											<span class="variant_price">
												@if($size->sale_price)
													( &#x20b9;  {{$size->sale_price}})
												@else
													( &#x20b9;  {{$size->price}})
												@endif
											</span>
										</a>
									</li>
								@endforeach
                                </ul>
                            </div>
							@endif
                            <div class="product_variant quantity">
                                <label>quantity</label>&nbsp; &nbsp;
                                
                                <select  name="qty" style="padding: 4px;outline: 0;font-size: 16px;" > 
                                    <option value="1">1</option>
                                    <option value="2">2</option>
                                    <option value="3">3</option>
                                    <option value="4">4</option>
                                    <option value="5">5</option>
                                    <option value="6">6</option>
                                    <option value="7">7</option>
                                    <option value="8">8</option>
                                    <option value="9">9</option>
                                    <option value="10">10</option>
                                </select>
                                
                               <!-- <input min="1" max="10" name="qty" value="1" type="number">-->


                                <button class="button" type="submit">add to cart</button>  
                                
                            </div>
							<img src="{{ asset('images/product_page/product-promo.png')}}">	
                            <div class=" product_d_action">
                               <ul>
                                   <li><a href="{{ route('wishlist',$product->slug)}}" title="Add to wishlist">+ Add to Wishlist</a></li>
                                  
                               </ul>
                            </div>
                            <div class="product_meta">
                                <span>Category: <a href="{{ route('category',$product->cat_info->slug)}}">{{ $product->cat_info->title}}</a></span>
                            </div>
                        </form>
						@if($diseases)
						<div class="product_meta">
						
                                <span>Diseases:  @foreach($diseases as $d) <span style="    color: #80b82d;">{{ $d->title}}</span> @endforeach </span>
                            </div>
						@endif
                    </div>
                </div>
				<!-- <div class="col-lg-3 col-md-3">
					<div class="productDetailSpecial">
						<div class="secureShieldProductDetail pb-5">
							<img src="{{ asset('images/product_page/shield.png')}}">
							<div>100% Secured &amp; Trusted</div>
						</div>
						<div class="productBoxKeyFeature pb-5">
							<div class="keyFeatureBoxWrap">
								<div class="keyFeatureBox">
									<div>
									<img src="{{ asset('images/product_page/wallet.png')}}">	
									</div>
									<span>Safe Buy</span>
								</div>
								<div class="keyFeatureBox">
									<div>
									<img src="{{ asset('images/product_page/return.png')}}">
									</div>
									<span>Live Easy</span>
								</div>
								<div class="keyFeatureBox">
									<div>
									<img src="{{ asset('images/product_page/warranty.png')}}">	
									</div>
									<span>Genuine</span>
								</div>
							</div>
						</div>
						@php
								$settings=App\Models\Settings::first();
						@endphp
						<img src="{{ asset('images/settings/').'/'.$settings->banner_1}}" class="productDetailRightAdv">
					</div>
				</div> -->
			</div>
        </div>    
    </div>
    <!--product details end-->
    
    <!--product info start-->
    <div class="product_d_info mb-65">
        <div class="container">   
            <div class="row">
                <div class="col-12">
                    <div class="product_d_inner">   
                        <div class="product_info_button">    
                            <ul class="nav" role="tablist" id="nav-tab">
                                <li >
                                    <a class="active" data-toggle="tab" href="#info" role="tab" aria-controls="info" aria-selected="false">Description</a>
                                </li>
                                <li>
                                     <a data-toggle="tab" href="#sheet" role="tab" aria-controls="sheet" aria-selected="false">Specification</a>
                                </li>
                                <li>
                                   <a data-toggle="tab" href="#reviews" role="tab" aria-controls="reviews" aria-selected="false">Reviews </a>
                                </li>
                            </ul>
                        </div>
                        <div class="tab-content">
                            <div class="tab-pane fade show active" id="info" role="tabpanel" >
                                <div class="product_info_content">
                                    <p>{!! htmlspecialchars_decode(urldecode(urldecode(urldecode($product->description)))) !!}</p>
                                </div>    
                            </div>
                            <div class="tab-pane fade" id="sheet" role="tabpanel" >
                                <div class="product_d_table">
								<p>{!! htmlspecialchars_decode(urldecode(urldecode(urldecode($product->specification)))) !!}</p>
                                  </div>
                                </div>

                            <div class="tab-pane fade" id="reviews" role="tabpanel" >
                                <div class="reviews_wrapper">
								
							
							
                                    
									@foreach($product->getReview as $review)
                                    <div class="reviews_comment_box">
                                        <!-- <div class="comment_thmb">
                                            <img src="{{ asset('assets/img/blog/comment2.jpg')}}" alt="">
                                        </div> -->
										
                                        <div class="comment_text">
                                            <div class="reviews_meta">
                                                <div class="star_rating">
                                                    <ul>
													{!! str_repeat('<li><a href="#"><i class="fa fa-star"></i></a></li>', $review->rate) !!}
												  
                                                        {!! str_repeat('<li><a href="#"><i class="fa fa-star-o"></i></a></li>', 5 - $review->rate) !!}
                                                       
                                                    </ul>   
                                                </div>
                                                <p><strong>{{ $review->name}} </strong>- {{ $review->created_at->format('M Y D d')}}</p>
                                                <span>{{ $review->review }}</span>
                                            </div>
                                        </div>
										
                                        
                                    </div>
									@endforeach
                                    <div class="comment_title">
                                        <h2>Add a review </h2>
                                        <p>Your email address will not be published.  Required fields are marked </p>
                                    </div>
									 <form id="form_id" action="#"  method="POST" >
									 <input type="hidden" name="slug" value="{{ $product->slug}}" id="slug">
                                    <div class="rating_box">
                                               <div class="star-rating">
                                                 <div class="star-rating__wrap">
                                                   <input class="star-rating__input rating" id="star-rating-1"    type="radio" name="rate" value="5" >
                                                   <label class="star-rating__ico fa fa-star-o" for="star-rating-1" title="5 out of 5 stars"></label>
                                                   <input class="star-rating__input rating" id="star-rating-2"   type="radio" name="rate" value="4" >
                                                   <label class="star-rating__ico fa fa-star-o" for="star-rating-2" title="4 out of 5 stars"></label>
                                                   <input class="star-rating__input rating" id="star-rating-3"  type="radio" name="rate" value="3" >
                                                   <label class="star-rating__ico fa fa-star-o" for="star-rating-3" title="3 out of 5 stars"></label>
                                                   <input class="star-rating__input rating" id="star-rating-4"  type="radio" name="rate" value="2" >
                                                   <label class="star-rating__ico fa fa-star-o" for="star-rating-4" title="2 out of 5 stars"></label>
                                                   <input class="star-rating__input rating" id="star-rating-5"  type="radio" name="rate" value="1" >
												  <label class="star-rating__ico fa fa-star-o" for="star-rating-5" title="1 out of 5 stars"></label>
												 
                                                 </div>
												 @error('rate')
														<span class="text-danger">{{$message}}</span>
													@enderror
                                               </div>
                                         </div>
                                    <div class="product_review_form">
                                       
										
										
										
                                            <div class="row">
                                                <div class="col-12">
                                                    <label for="review_comment">Your review </label>
                                                    <textarea name="message" id="review-text"  ></textarea>
													
                                                </div> 
                                                <div class="col-lg-6 col-md-6">
                                                    <label for="author">Name</label>
                                                    <input id="name" name="name" type="text">
													@error('name')
													<span class="text-danger">{{$message}}</span>
												  @enderror

                                                </div> 
                                                <div class="col-lg-6 col-md-6">
                                                    <label for="email">Email </label>
                                                    <input id="email" name="email"  type="text">
													@error('email')
													<span class="text-danger">{{$message}}</span>
												  @enderror
                                                </div>  
                                            </div>
                                            <button type="submit"  id="reviewForm"  >Submit</button>
                                         </form>   
                                    </div> 
                                </div>     
                            </div>
                        </div>
                    </div>     
                </div>
            </div>
        </div>    
    </div>  
    <!--product info end-->
    
    <!--product area start-->
    <section class="product_area related_products">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="section_title">
                        <h2>Related Products</h2>
                    </div>
                </div>
            </div> 
            <div class="row">
                <div class="col-12">
                    <div class="product_carousel product_column6 owl-carousel">
					@foreach($product->rel_prods as $related_product)
							@if($related_product->id==$product->id)
								@continue
							@endif
								<article class="single_product">
									<figure>
										<div class="product_thumb">
											<a class="primary_img" href="{{ route('product-detail',$related_product->slug)}}"><img src="{{ asset('images/product/'.'/'.$related_product->id.'/'.$related_product->photo)}}" alt=""></a>
											<a class="secondary_img" href="{{ route('product-detail',$related_product->slug)}}"><img src="{{ asset('images/product/'.'/'.$related_product->id.'/'.$related_product->photo)}}" alt=""></a>
											
										</div>
					
										<figcaption class="product_content">
                                            <h4 class="product_name"><a href="{{ route('product-detail',$product->slug)}}">{{ $related_product->title}}</a></h4>
                                          
                                            <div class="price_box"> 
                                            @if( $related_product->sale_price && $related_product->sale_price!=$related_product->price)
                                                <p><span class="home old_price"> <span>MRP &#x20b9; {{ $related_product->price}}</span></span> <span class="home current_price"><span><?php $discount = $product->price-$product->sale_price; ?><?php echo round(($discount/$product->sale_price)*100); ?>% Off</span></span></p>
                                                <span class="home current_price">  <span>&#x20b9; {{ $related_product->sale_price}}</span> </span>
                                                
                                            @elseif( $related_product->sale_price && $related_product->sale_price==$related_product->price)
                                                <span class="home current_price">MRP <span>&#x20b9; {{ $related_product->price}}</span></span>
                                            @else
                                                <span class="home current_price">MRP <span>&#x20b9; {{ $related_product->price}}</span></span>
                                            @endif
                                            </div>
                                        </figcaption>
									</figure>
								</article>
						@endforeach
                       </div>
                </div>
            </div>  
        </div>
    </section>
    <!--product area end-->
    
    
 
	  
	
	
@endsection

	