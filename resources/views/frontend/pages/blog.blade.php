@extends('frontend.layout.master')
@section('content')
 <!--breadcrumbs area start-->
    <div class="breadcrumbs_area">
        <div class="container">   
            <div class="row">
                <div class="col-12">
                    <div class="breadcrumb_content">
                        <h3>Blog</h3>
                        <ul>
                            <li><a href="index.html">home</a></li>
                            <li>blog</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>         
    </div>
    <!--breadcrumbs area end-->
    
    <!--blog area start-->
    <div class="blog_page_section mt-70 mb-70">
        <div class="container">
            <div class="row">
                <div class="col-lg-9 col-md-12">
                    <div class="blog_wrapper">
                        <div class="row">
						@foreach($posts as $post)
                            <div class="col-lg-4 col-md-4 col-sm-6">
                                <article class="single_blog">
                                    <figure>
                                        <div class="blog_thumb">
                                            <a href="{{ route('blog-detail',$post->id)}}"><img src="{{ asset('images/post'.'/'.$post->id.'/'.$post->photo)}}" alt=""></a>
                                        </div>
                                        <figcaption class="blog_content">
                                            <h4 class="post_title"><a href="{{ route('blog-detail',$post->id)}}">{{ $post->title}}</a></h4>
                                            <div class="articles_date">
                                                 <p>{{ $post->created_at->format('D d Y')}}| </p>
                                            </div>
                                        </figcaption>
                                    </figure>
                                </article>
                            </div>
							@endforeach
                           </div>
                    </div>
                </div>  
                <div class="col-lg-3 col-md-12">
                    <div class="blog_sidebar_widget">
                        
                        
                        <div class="widget_list widget_post">
                            <div class="widget_title">
                                <h3>Recent Posts</h3>
                            </div>
							@foreach($recent_posts as $recent_post)
                            <div class="post_wrapper">
                                <div class="post_thumb">
                                    <a href="blog-details.html"><img src="assets/img/blog/blogs1.jpg" alt=""></a>
                                </div>
                                <div class="post_info">
                                    <h4><a href="{{ route('blog-detail',$recent_post->id)}}">{{ $recent_post->title}}</a></h4>
                                    <span>{{ $recent_post->created_at->format('M d,Y')}} </span>
                                </div>
                            </div>
							@endforeach
                          </div>
                        <div class="widget_list widget_categories">
                            <div class="widget_title">
                                <h3>Categories</h3>
                            </div>
                            <ul>
							@foreach($post_categories as $post_category)
                                <li><a href="{{ route('post-category',$post_category->id)}}">{{ $post_category->title}}</a></li>
							@endforeach
                                
                            </ul>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--blog area end-->
    
    <!--blog pagination area start-->
    <!-- <div class="blog_pagination">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="pagination">
                        <ul>
                            <li class="current">1</li>
                            <li><a href="#">2</a></li>
                            <li><a href="#">3</a></li>
                            <li class="next"><a href="#">next</a></li>
                            <li><a href="#">>></a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div> -->
    <!--blog pagination area end-->
  @endsection