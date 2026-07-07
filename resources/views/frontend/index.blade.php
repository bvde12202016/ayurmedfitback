@extends('frontend.layout.master')
@section('content')
<style>

</style>
<!--slider area start-->
    <section class="slider_section color_two ">
        <div class="slider_area owl-carousel">
		@foreach($banners as $banner)
            <div class="single_slider  align-items-center">
            <div class="single_slider  align-items-center"><img src="{{ asset('images/banner'.'/'.$banner->id.'/'.$banner->photo)}}" alt=""></div>
                <div class="container">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="slider_content">
							@if($banner->title)
							{{-- <h1>{{ $banner->title}}</h1> --}}
						@endif
						@if($banner->description)
                                <h1>
								{!! htmlspecialchars_decode(urldecode($banner->description)) !!}
							    </p> 
								@endif
								@if($banner->link)
                                <a href="{{ $banner->link}}" target="_blank">Read more </a>
							@endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
			@endforeach
        </div>
    </section>
    <!--slider area end-->
    

    @if(!empty(Helper::get_setting('promotion_text')))	
	<div class="marquee-section">
     
	<div class="container-fluid">
        <div class="row">
        <div data-speed="100" data-direction="left" class='marquee'>
            {{Helper::get_setting('promotion_text')}}

        </div>
        </div>
    </div>
    @endif    

</div>

@php
		$setting=DB::table('settings')->first();
	@endphp 
	@if($setting->photo_1)
    <div class="banner_area banner_gallery2">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-4">
                    <div class="single_banner">
                        <div class="banner_thumb">
                            
                            <a href="#"><img src="{{ asset('images/settings'.'/'.$setting->photo_1)}} " alt=""></a> 
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-4">
                    <div class="single_banner">
                        <div class="banner_thumb">
                            <a href="shop.html"><img src="{{ asset('images/settings'.'/'.$setting->photo_2)}} " alt=""></a> 
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-4">
                    <div class="single_banner">
                        <div class="banner_thumb mb-20">
                            <a href="shop.html"><img src="{{ asset('images/settings'.'/'.$setting->photo_3)}} " alt=""></a> 
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
	@endif
    <!--banner area end-->

    

    @php
		$categorys=DB::table('categories')->where('show_home',1)->get();
		
	@endphp 

  <div class="product_area color_two">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="section_title">
                      
                       <h2>Top Categories</h2>
                    </div>
                </div>
            </div> 
             <div class="product_container">  
               <div class="row">
                   <div class="col-12">
                        <div class="product_carousel product_column6 owl-carousel" id="owl-carousel">
						 @foreach($categorys as $category)
                            <article class="single_product ">
                                <figure>
                                    <div class="product_thumb">
                                        @if($category->icon)
                                        <a class="primary_img" href="{{ route('category',$category->slug)}}"><img src="{{ asset('images/category'.'/'.$category->icon)}}" ></a>
                                        @else
                                        <a class="primary_img" href="#"><img src="{{ asset('images/default/default.png')}}" ></a>
                                        @endif
                                        
                                        
                                    </div>
                                    <figcaption class="product_content">
                                        <h4 class="product_name">
                                            <a href="{{ route('category',$category->slug)}}">{{ $category->title}}</a>
                                        </h4>
                                     </figcaption>
                                </figure>
                            </article>
							
							@endforeach
                         </div>
                    </div>
                </div>        
            </div>  
        </div> 
    </div>
 
     @if($diseases && count($diseases))
  <div class="product_area color_two">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="section_title">
                      
                       <h2>Diseases</h2>
                    </div>
                </div>
            </div> 
             <div class="product_container">  
               <div class="row">
                   <div class="col-12">
                        <div class="product_carousel product_column6 owl-carousel" id="owl-carousel">
						 @foreach($diseases as $disease)
                         @if(!empty($disease))
                            <article class="single_product ">
                                <figure>
                                    <div class="product_thumb">
                                        <a class="primary_img" href="#"><img src="{{ asset('images/disease'.'/'.$disease->id.'/'.$disease->image)}}" ></a>
                                        
                                        
                                    </div>
                                    <figcaption class="product_content">
                                        <h4 class="product_name">
                                            <a href="#">{{ $disease->title}}</a>
                                        </h4>
                                     </figcaption>
                                </figure>
                            </article>
							@endif
							@endforeach
                         </div>
                    </div>
                </div>        
            </div>  
        </div> 
    </div>
    @endif
    
   
   
   <!--banner area start-->
	
   
   @php
		$categories=DB::table('categories')->where('featured_home',1)->get();
		
	@endphp 
   
     <!--product area start-->
	 @foreach($categories as $category)
	 @php
		// $category = new Category();
		$products=DB::table('products')->where('cat_id',$category->id)->get();
	@endphp
    <!--product banner area satrt-->
	@if($products->count()>0)
    <div class="product_banner_area color_two mb-30">
        <div class="container">
            
            <div class="product_banner_container">
                <div class="row">
				<div class="product-home-title">
                     <h2 ><a href="{{ route('category',$category->slug)}}">{{ $category->title }}</a> </h2>
						@if( $category->is_parent==1)
								<a href="{{ route('category',$category->slug)}}" class="view_all_btn">View All</a>
								@else
									<a href="{{ route('sub-category',$category->slug)}}" class="view_all_btn">View All</a>
								@endif
					</div>
					<!--<div class="col-lg-3 col-md-5">
                        <div class="banner_thumb">
                            <a href="{{ route('category',$category->slug)}}"><img src="{{ asset('images/category'.'/'.$category->icon)}}" alt=""></a> 
                        </div>
						<figcaption class="product_content">
                                <h4 class="product_name"><a href="product-details.html">{{ $category->title}}</a></h4>
								@if( $category->is_parent==1)
								<a href="{{ route('category',$category->slug)}}" class="view_all_btn">View All</a>
								@else
									<a href="{{ route('sub-category',$category->slug)}}" class="view_all_btn">View All</a>
								@endif
                        </figcaption>
                    </div>-->
                    <div class="col-lg-12 col-md-12">
					 <div class="product_carousel product_column6 owl-carousel" id="owl-carousel">
						@foreach($products as $product)
                            <article class="single_product">
                                <figure>
                                    <div class="product_thumb">
                                        <a class="primary_img" href="{{ route('product-detail',$product->slug)}}"><img src="{{ asset('images/product'.'/'.$product->id.'/'.$product->photo)}}" alt=""></a>
                                        <a class="secondary_img" href="{{ route('product-detail',$product->slug)}}"><img src="{{ asset('images/product'.'/'.$product->id.'/'.$product->photo)}}" alt=""></a>
                                        
                                    </div>
                                    <figcaption class="product_content">
                                        <h4 class="product_name"><a href="{{ route('product-detail',$product->slug)}}">{{ $product->title}}</a></h4>
                                      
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
                                    </figcaption>
                                </figure>
                            </article>
							
							@endforeach
                         </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
	@endif
    <!--product banner area end-->
	@endforeach
	<!--product area end-->
    
    <!--banner fullwidth area satrt-->
	 @if($setting->banner_1)
    <div class="banner_fullwidth color_two" style="position:relative;padding:0px;padding-top:0 !important;">
        <img src="images/settings/{{$setting->banner_1}}"  width="100%"/>
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="banner_full_content banner_absolute_text">
					@if($setting->banner_title)
                        <p>{{ $setting->banner_title}}</p>
					@endif
					@if($setting->banner_highlight)
                        <h2><span>{{ $setting->banner_highlight}}</span></h2>
					@endif
					@if($setting->banner_link)
                        <a href="{{ $setting->banner_link}}" target="_blank">discover now</a>
					@endif
                    </div>
                </div>
            </div>
        </div>
    </div>
	@endif
    <!--banner fullwidth area end-->
    
    <!--blog area start-->
	@if(count($posts)>0)
    <section class="blog_section blog_section2 color_two">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="section_title">
                      
                       <h2>Our Blog Posts</h2>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="blog_carousel blog_column3 owl-carousel">
				@foreach($posts as $blog)
                    <div class="col-lg-3">
                        <article class="single_blog">
                            <figure>
                                <div class="blog_thumb">
                                    <a href="{{ route('blog-detail',$blog->slug)}}"><img src="{{ asset('images/post'.'/'.$blog->id.'/'.$blog->photo)}} " alt=""></a>
                                </div>
                                <figcaption class="blog_content">
                                   <div class="articles_date">
                                         <p>{{ $blog->created_at->format('d/m/Y')}} | <a href="{{ route('blog-detail',$blog->slug)}}">{{ $blog->title}}</a> </p>
                                    </div>
                                    <h4 class="post_title"><a href="{{ route('blog-detail',$blog->slug)}}">{!! \Illuminate\Support\Str::limit(htmlspecialchars_decode(urldecode(urldecode(urldecode($blog->summary)))), 60, $end='...') !!}
									</a></h4>
                                    <footer class="blog_footer">
                                        <a href="{{ route('blog-detail',$blog->slug)}}">Show more</a>
                                    </footer>
                                </figcaption>
                            </figure>
                        </article>
                    </div>
					@endforeach
                  </div>
            </div>
        </div>
    </section>
    @endif
	<!--blog area end-->
    @if($setting->banner_2)
    <!--banner area start-->
    <div class="banner_area">
        <div class="container">
            <div class="row">
                <div class="col-6">
                    <div class="single_banner">
                        <div class="banner_thumb">
                            <a href="#"><img src="{{ asset('images/settings'.'/'.$setting->banner_2)}}  " alt=""></a> 
                        </div>
                    </div>
                </div>
				<div class="col-6">
                    <div class="single_banner">
                        <div class="banner_thumb">
                            <a href="#"><img src="{{ asset('images/settings'.'/'.$setting->photo_4)}}" alt=""></a> 
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
	@endif
    <!--banner area end-->

    <!--brand area start-->
	@if(Helper::get_setting('brands_slider')==1)
    <div class="brand_area">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="brand_container owl-carousel 1" id="owl-carousel">
					@foreach($brands as $brand)
                        <div class="single_brand">
                            <a href="{{ route('brand',$brand->slug)}}">

                            @if(!empty($brand->image))
                                <img src="{{ asset('images/brand'.'/'.$brand->id.'/'.$brand->image)}} " >
                            @else
                            <img src="{{ asset('images/brand/no-image.jpg')}} " >
                            @endif
                            </a>
                        </div>
					@endforeach
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
	@endif
    <!--brand area end-->

    
		
   <!-- modal area start-->
    <!-- <div class="modal " id="modal_box" tabindex="-1" role="dialog"  aria-hidden="true">
	
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true"><i class="icon-x"></i></span>
                  </button>
                <div class="modal_body">
				
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-5 col-md-5 col-sm-12">
                                <div class="modal_tab">  
                                    <div class="tab-content product-details-large">
                                        <div class="tab-pane fade show active" id="tab1" role="tabpanel" >
                                            <div class="modal_tab_img">
                                                <a href="#" id="image_1"><img src="" alt=""></a>    
                                            </div>
                                        </div>
               1                         <div class="tab-pane fade" id="tab2" role="tabpanel">
                                            <div class="modal_tab_img">
                                                <a href="#"><img src="{{ asset('frontend/img/product/productbig2.jpg')}}" alt=""></a>    
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="tab3" role="tabpanel">
                                            <div class="modal_tab_img">
                                                <a href="#"><img src="{{ asset('frontend/img/product/productbig3.jpg')}} " alt=""></a>    
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="tab4" role="tabpanel">
                                            <div class="modal_tab_img">
                                                <a href="#"><img src="{{ asset('frontend/img/product/productbig4.jpg')}} " alt=""></a>    
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal_tab_button">    
                                        <ul class="nav product_navactive owl-carousel" role="tablist">
                                            <li >
                                                <a class="nav-link active" data-toggle="tab" href="#tab1" role="tab" aria-controls="tab1" aria-selected="false"><img src="{{ asset('frontend/img/product/product1.jpg')}}" alt=""></a>
                                            </li>
                                            <li>
                                                 <a class="nav-link" data-toggle="tab" href="#tab2" role="tab" aria-controls="tab2" aria-selected="false"><img src="{{ asset('frontend/img/product/product6.jpg')}}" alt=""></a>
                                            </li>
                                            <li>
                                               <a class="nav-link button_three" data-toggle="tab" href="#tab3" role="tab" aria-controls="tab3" aria-selected="false"><img src="{{ asset('frontend/img/product/product2.jpg')}}" alt=""></a>
                                            </li>
                                            <li>
                                               <a class="nav-link" data-toggle="tab" href="#tab4" role="tab" aria-controls="tab4" aria-selected="false"><img src="{{ asset('frontend/img/product/product7.jpg')}}" alt=""></a>
                                            </li>

                                        </ul>
                                    </div>    
                                </div>  
                            </div> 
                            <div class="col-lg-7 col-md-7 col-sm-12">
                                <div class="modal_right">
                                    <div class="modal_title mb-10">
                                        <h2 id="t1">TITLE</h2> 
                                    </div>
                                    <div class="modal_price mb-10">
                                        <span class="new_price" id="p1">PRICE</span>    
                                        <span class="old_price" id="p2">OLD PRICE</span>    
                                    </div>
                                    <div class="modal_description mb-15">
                                        <p id="s1">SUMMARY</p>    
                                    </div> 
                                    <div class="variants_selects">
                                       
                                        <div class="modal_add_to_cart">
                                            <form action="{{ route('single-add-to-cart')}}" method="POST">
											@csrf
                                                <input name="qty" min="1" max="100" step="2" value="1" type="number">
                                                <input name="slug" id="slug" type="hidden" value="">
                                                <button type="submit">add to cart</button>
                                            </form>
                                        </div>   
                                    </div>
                                    <!--
									<div class="modal_social">
                                        <h2>Share this product</h2>
                                        <ul>
                                            <li class="facebook"><a href="#"><i class="fa fa-facebook"></i></a></li>
                                            <li class="twitter"><a href="#"><i class="fa fa-twitter"></i></a></li>
                                            <li class="pinterest"><a href="#"><i class="fa fa-pinterest"></i></a></li>
                                            <li class="google-plus"><a href="#"><i class="fa fa-google-plus"></i></a></li>
                                            <li class="linkedin"><a href="#"><i class="fa fa-linkedin"></i></a></li>
                                        </ul>    
                                    </div>      
                                </div>    
                            </div>    
                        </div>     
                    </div>
                </div>    
            </div>
        </div>
    </div> -->
   <!-- modal area end-->
      
 @endsection
 