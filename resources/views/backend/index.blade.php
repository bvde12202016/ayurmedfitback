@extends('backend.layouts.master')

@section('main-content')
<style>
.blog_dashboard{
	padding:10px;
}
</style>
<div class="container-fluid">
   
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
      <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
    </div>

    <!-- Content Row -->
    <div class="row">

      <!-- Category -->
	  
      <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
          <div class="card-body">
            <div class="row no-gutters align-items-center">
              <div class="col mr-2">
			  <a href="{{ route('admin.category.index')}}">
                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Category</div>
                <div class="h5 mb-0 font-weight-bold text-gray-800">{{\App\Models\Category::countActiveCategory()}}</div>
              </a>
			  </div>
              <div class="col-auto">
                <i class="fas fa-sitemap fa-2x text-gray-300"></i>
              </div>
            </div>
          </div>
        </div>
      </div>
		
      <!-- Products -->
      <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
          <div class="card-body">
            <div class="row no-gutters align-items-center">
              <div class="col mr-2">
			  <a href="{{ route('admin.product.index')}}">
                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Products</div>
                <div class="h5 mb-0 font-weight-bold text-gray-800">{{\App\Models\Product::countActiveProduct()}}</div>
              </a>
			  </div>
              <div class="col-auto">
                <i class="fas fa-cubes fa-2x text-gray-300"></i>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Order -->
      <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
          <div class="card-body">
            <div class="row no-gutters align-items-center">
              <div class="col mr-2">
			   <a href="{{ route('admin.order.index')}}">
                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Order</div>
                <div class="row no-gutters align-items-center">
                  <div class="col-auto">
                    <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800">{{\App\Models\Order::countActiveOrder()}}</div>
                  </div>
                  
                </div>
				</a>
              </div>
              <div class="col-auto">
                <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!--Posts-->
      <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
          <div class="card-body">
            <div class="row no-gutters align-items-center">
              <div class="col mr-2">
			  <a href="{{route('admin.post.index')}}">
                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Post</div>
                <div class="h5 mb-0 font-weight-bold text-gray-800">{{\App\Models\Post::countActivePost()}}</div>
              </a>
			  </div>
              <div class="col-auto">
                <i class="fas fa-folder fa-2x text-gray-300"></i>
              </div>
            </div>
          </div>
        </div>
      </div>
	  
	  
    </div>
	<div class="row">
	 <!-- Category -->
      <div class="col-xl-8 col-md-8 mb-8">
        <div class="card border-left-primary shadow h-100 py-2">
          <div class="card-body">
            <div class="row no-gutters align-items-center">
              <div class="col mr-2">
                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Latest Orders</div>
               
              </div>
              <div class="col-auto">
                <i class="fas fa-sitemap fa-2x text-gray-300"></i>
              </div>
            </div>
          </div>
		  @php
		 $orders= DB::table('orders')->orderBy('created_at','DESC')->limit(8)->get();
		 @endphp
		  <table class="table">
		  <tr>
		  <th> Order No.</th>
		  <th> Name</th>
		  <th> View</th>
		  </tr>
		  @foreach($orders as $key=>$order)
		  <tr>
		  
		  <th> {{ $order->order_number }}</th>
		  <th> {{ $order->first_name }} {{ $order->last_name }}</th>
		  <th> <a href="{{url('admin/order',$order->id)}}" class="btn btn-primary btn-sm float-left mr-1" style="height:30px; width:30px;border-radius:50%" data-toggle="tooltip" title="edit" data-placement="bottom"><i class="fas fa-eye"></i></a></th>
		  </tr>
		  @endforeach
		  </table>
		  
        </div>
      </div>

      <!-- Products -->
      <div class="col-xl-4 col-md-4 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
          <div class="card-body">
            <div class="row no-gutters align-items-center">
              <div class="col mr-2">
                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Latest Posts</div>
               
              </div>
              <div class="col-auto">
                <i class="fas fa-cubes fa-2x text-gray-300"></i>
              </div>
            </div>
          </div>
		  @php
		 $blogs= DB::table('posts')->orderBy('created_at','DESC')->limit(4)->get();
		 @endphp
		  @foreach($blogs as $blog)
		  <div class="blog_dashboard">
		  <a href="{{ route('admin.post.edit',$blog->id)}}"><h4>{{ $blog->title}}</h4></a>
		  <p><span>Created At:  {{ $blog->created_at}}</span> </p>
		  <p>{!! urldecode($blog->summary )!!}</p>
		  </div>
		  @endforeach
        </div>
      </div>
	</div>
   
@endsection
