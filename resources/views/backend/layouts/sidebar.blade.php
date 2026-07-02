<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{route('admin.index')}}">
      <div class="sidebar-brand-icon rotate-n-15">
      
      </div>
      <div class="sidebar-brand-text mx-3"><img class="img-profile" src="{{asset('images/logo-aa.png')}}"></div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item active">
      <a class="nav-link" href="{{route('admin.index')}}">
        <i class="fas fa-fw fa-tachometer-alt"></i>
        <span>Dashboard</span></a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
        Banner
    </div>

    <!-- Nav Item - Pages Collapse Menu -->
    <!-- Nav Item - Charts -->
   
	<li class="nav-item">
        <a class="nav-link" href="{{route('admin.banner.index')}}">
         <i class="fas fa-image"></i>
        <span>Banners</span>
        </a>
    </li>
    <!-- Divider -->
    <hr class="sidebar-divider">
        <!-- Heading -->
        <div class="sidebar-heading">
            Shop
        </div>

   
    {{-- Products --}}
	<li class="nav-item">
        <a class="nav-link" href="{{ route('admin.product.index')}}">
          <i class="fas fa-cubes"></i>
          <span>Products</span>
        </a>
    </li>
	
	{{-- Brands --}}
	<li class="nav-item">
        <a class="nav-link" href="{{ route('admin.brand.index')}}">
          <i class="fas fa-cubes"></i>
          <span>Brands</span>
        </a>
    </li>
    

     <!-- Categories -->
	 <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.category.index')}}">
          <i class="fas fa-sitemap"></i>
          <span>Category</span>
        </a>
    </li>
	
	 <li class="nav-item">
        <a class="nav-link" href="{{route('admin.disease.index')}}">
          <i class="fas fa-sitemap"></i>
          <span>Disease</span>
        </a>
    </li>
    <hr class="sidebar-divider">
        <!-- Heading -->
        <div class="sidebar-heading">
            Order
        </div>
		
		 <!--Orders -->
    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.order.index')}}">
            <i class="fas fa-shopping-bag"></i>
            <span>Orders</span>
        </a>
    </li>
	{{-- Shipping --}}
	 <li class="nav-item">
        <a class="nav-link" href="{{route('admin.shipping.index')}}">
          <i class="fas fa-truck"></i>
          <span>State Shipping Charges</span>
        </a>
    </li>
   
		{{-- Pin Code --}}
	 <li class="nav-item">
        <a class="nav-link" href="{{route('admin.pincode.index')}}">
          <i class="fas fa-truck"></i>
          <span>Pin Code Charges</span>
        </a>
    </li>
   
 <hr class="sidebar-divider">
        <!-- Heading -->
        <div class="sidebar-heading">
            Information
        </div>
   
	<!-- Reviews -->
    <li class="nav-item">
        <a class="nav-link" href="{{route('admin.review.index')}}">
            <i class="fas fa-comments"></i>
            <span>Reviews</span></a>
    </li>
	<!--Information -->
    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.information.index')}}">
            <i class="fas fa-info"></i>
            <span>Information</span>
        </a>
    </li>
	<!--Messages -->
    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.message',4)}}">
            <i class="fab fa-facebook-messenger"></i>
            <span>Contact Us Messages</span>
        </a>
    </li>
	{{-- <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.message',1)}}">
            <i class="fab fa-facebook-messenger"></i>
            <span>Reading Books Messages</span>
        </a>
    </li> --}}
	<li class="nav-item">
        <a class="nav-link" href="{{ route('admin.message',2)}}">
            <i class="fab fa-facebook-messenger"></i>
            <span>Free Consultation Messages</span>
        </a>
    </li><li class="nav-item">
        <a class="nav-link" href="{{ route('admin.message',3)}}">
            <i class="fab fa-facebook-messenger"></i>
            <span>Bulk Enquiry Messages</span>
        </a>
    </li>
	<!--Subscription -->
    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.subscribe')}}">
            <i class="fab fa-facebook-messenger"></i>
            <span>Subscriptions</span>
        </a>
    </li>
	
    <li class="nav-item">
        <a class="nav-link" href="{{route('admin.sponsored_review.index')}}">
            <i class="fas fa-comments"></i>
            <span>Sponsored Review</span></a>
    </li>
    
    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
      Post
    </div>

    <!-- Posts -->
	 <li class="nav-item">
        <a class="nav-link" href="{{route('admin.post.index')}}">
            <i class="fas fa-fw fa-folder"></i>
			<span>Posts</span></a>
    </li>
    

     <!-- Category -->
	  <li class="nav-item">
        <a class="nav-link" href="{{route('admin.post-category.index')}}">
             <i class="fas fa-sitemap fa-folder"></i>
			<span>Post Category</span></a>
    </li>
    

      <!-- Tags -->
		<li class="nav-item">
			<a class="nav-link" href="{{route('admin.post-tag.index')}}">
            <i class="fas fa-tags fa-folder"></i>
            <span>Post Tags</span></a>
		</li>


    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">
     <!-- Heading -->
    <div class="sidebar-heading">
        General Settings
    </div>
    <li class="nav-item">
      <a class="nav-link" href="{{ route('admin.coupon.index')}}">
          <i class="fas fa-table"></i>
          <span>Coupon</span></a>
    </li>
    <li class="nav-item">
      <a class="nav-link" href="{{ route('admin.product.upload_products')}}">
          <i class="fas fa-table"></i>
          <span>Upload CSV</span></a>
    </li>
     <!-- Users -->
     <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.users.index')}}">
            <i class="fas fa-users"></i>
            <span>Users</span></a>
    </li>
	 <!-- General settings -->
     <li class="nav-item">
        <a class="nav-link" href="{{route('admin.settings')}}">
            <i class="fas fa-cog"></i>
            <span>Settings</span></a>
    </li>
    

</ul>