<style>
    /* Premium Sidebar Custom Styling */
    #accordionSidebar {
        background-color: #111827 !important; /* Modern deep slate grey-black */
        background-image: none !important;
        box-shadow: 4px 0 10px rgba(0, 0, 0, 0.15) !important;
    }
    
    #accordionSidebar .sidebar-brand {
        background-color: #0c0f16 !important;
        padding: 1.5rem 1rem !important;
        height: auto !important;
        border-bottom: 1px solid rgba(31, 41, 55, 0.5) !important;
    }
    
    #accordionSidebar .sidebar-brand img {
        max-height: 45px !important;
        object-fit: contain;
    }
    
    #accordionSidebar .sidebar-heading {
        color: rgba(156, 163, 175, 0.5) !important; /* Soft gray for headers */
        font-size: 0.75rem !important;
        font-weight: 700 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.08em !important;
        margin-top: 1.25rem !important;
        margin-bottom: 0.25rem !important;
        padding: 0 1.25rem !important;
    }
    
    #accordionSidebar .nav-item {
        margin: 0.15rem 0.75rem !important; /* Soft gaps between items */
    }
    
    #accordionSidebar .nav-item .nav-link {
        color: rgba(156, 163, 175, 0.85) !important; /* Clean readable grey */
        font-size: 0.85rem !important;
        font-weight: 500 !important;
        padding: 0.65rem 1rem !important;
        border-radius: 0.375rem !important; /* Soft rounded corners */
        transition: all 0.2s ease-in-out !important;
        display: flex !important;
        align-items: center !important;
    }
    
    #accordionSidebar .nav-item .nav-link i {
        color: rgba(156, 163, 175, 0.6) !important;
        margin-right: 0.75rem !important;
        font-size: 1rem !important;
        width: 1.25rem !important;
        text-align: center !important;
        transition: all 0.2s ease-in-out !important;
    }
    
    #accordionSidebar .nav-item .nav-link:hover {
        color: #ffffff !important;
        background-color: rgba(31, 41, 55, 1) !important; /* Tailwind gray-800 */
    }
    
    #accordionSidebar .nav-item .nav-link:hover i {
        color: #10B981 !important; /* Emerald green highlight */
    }
    
    #accordionSidebar .nav-item.active .nav-link {
        color: #ffffff !important;
        background-color: rgba(31, 41, 55, 1) !important;
        border-left: 3px solid #10B981 !important;
        font-weight: 600 !important;
    }
    
    #accordionSidebar .nav-item.active .nav-link i {
        color: #10B981 !important; /* Emerald green highlight for active icon */
    }
    
    #accordionSidebar .sidebar-divider {
        border-top: 1px solid rgba(31, 41, 55, 0.4) !important;
        margin: 0.75rem 0 !important;
    }
</style>

<ul class="navbar-nav sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{route('admin.index')}}">
      <div class="sidebar-brand-text"><img class="img-profile" src="{{asset('images/logo-aa.png')}}"></div>
    </a>

    <!-- Nav Item - Dashboard -->
    <li class="nav-item {{ request()->routeIs('admin.index') ? 'active' : '' }}">
      <a class="nav-link" href="{{route('admin.index')}}">
        <i class="fas fa-fw fa-tachometer-alt"></i>
        <span>Dashboard</span>
      </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
        Banner
    </div>

    <!-- Nav Item - Banners -->
    <li class="nav-item {{ request()->is('admin/banner*') ? 'active' : '' }}">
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

    <!-- Products -->
    <li class="nav-item {{ request()->is('admin/product*') && !request()->routeIs('admin.product.upload_products') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.product.index')}}">
          <i class="fas fa-box-open"></i>
          <span>Products</span>
        </a>
    </li>
	
    <!-- Brands -->
    <li class="nav-item {{ request()->is('admin/brand*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.brand.index')}}">
          <i class="fas fa-tag"></i>
          <span>Brands</span>
        </a>
    </li>

    <!-- Categories -->
    <li class="nav-item {{ request()->is('admin/category*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.category.index')}}">
          <i class="fas fa-th-list"></i>
          <span>Category</span>
        </a>
    </li>
	
    <!-- Disease -->
    <li class="nav-item {{ request()->is('admin/disease*') ? 'active' : '' }}">
        <a class="nav-link" href="{{route('admin.disease.index')}}">
          <i class="fas fa-heartbeat"></i>
          <span>Disease</span>
        </a>
    </li>
    
    <!-- Divider -->
    <hr class="sidebar-divider">
    
    <!-- Heading -->
    <div class="sidebar-heading">
        Order
    </div>
		
    <!-- Orders -->
    <li class="nav-item {{ request()->is('admin/order*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.order.index')}}">
            <i class="fas fa-shopping-cart"></i>
            <span>Orders</span>
        </a>
    </li>
    
    <!-- State Shipping Charges -->
    <li class="nav-item {{ request()->is('admin/shipping*') ? 'active' : '' }}">
        <a class="nav-link" href="{{route('admin.shipping.index')}}">
          <i class="fas fa-map-marked-alt"></i>
          <span>State Shipping Charges</span>
        </a>
    </li>
   
    <!-- Pin Code Charges -->
    <li class="nav-item {{ request()->is('admin/pincode*') ? 'active' : '' }}">
        <a class="nav-link" href="{{route('admin.pincode.index')}}">
          <i class="fas fa-map-pin"></i>
          <span>Pin Code Charges</span>
        </a>
    </li>
   
    <!-- Divider -->
    <hr class="sidebar-divider">
    
    <!-- Heading -->
    <div class="sidebar-heading">
        Information
    </div>
   
    <!-- Reviews -->
    <li class="nav-item {{ request()->is('admin/review*') ? 'active' : '' }}">
        <a class="nav-link" href="{{route('admin.review.index')}}">
            <i class="fas fa-star"></i>
            <span>Reviews</span>
        </a>
    </li>
    
    <!-- Information -->
    <li class="nav-item {{ request()->is('admin/information*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.information.index')}}">
            <i class="fas fa-info-circle"></i>
            <span>Information</span>
        </a>
    </li>
    
    <!-- Messages: Contact Us -->
    <li class="nav-item {{ request()->is('admin/messages/4') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.message',4)}}">
            <i class="fas fa-envelope"></i>
            <span>Contact Us Messages</span>
        </a>
    </li>
	
    {{-- Reading Books Messages --}}
    {{-- <li class="nav-item {{ request()->is('admin/messages/1') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.message',1)}}">
            <i class="fas fa-book-reader"></i>
            <span>Reading Books Messages</span>
        </a>
    </li> --}}
	
    <!-- Messages: Free Consultation -->
    <li class="nav-item {{ request()->is('admin/messages/2') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.message',2)}}">
            <i class="fas fa-user-md"></i>
            <span>Free Consultation Messages</span>
        </a>
    </li>
    
    <!-- Messages: Bulk Enquiry -->
    <li class="nav-item {{ request()->is('admin/messages/3') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.message',3)}}">
            <i class="fas fa-mail-bulk"></i>
            <span>Bulk Enquiry Messages</span>
        </a>
    </li>
	
    <!-- Subscriptions -->
    <li class="nav-item {{ request()->routeIs('admin.subscribe') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.subscribe')}}">
            <i class="fas fa-bell"></i>
            <span>Subscriptions</span>
        </a>
    </li>
	
    <!-- Sponsored Review -->
    <li class="nav-item {{ request()->is('admin/sponsored_review*') ? 'active' : '' }}">
        <a class="nav-link" href="{{route('admin.sponsored_review.index')}}">
            <i class="fas fa-award"></i>
            <span>Sponsored Review</span>
        </a>
    </li>
    
    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
      Post
    </div>

    <!-- Posts -->
    <li class="nav-item {{ request()->is('admin/post*') && !request()->is('admin/post-category*') && !request()->is('admin/post-tag*') ? 'active' : '' }}">
        <a class="nav-link" href="{{route('admin.post.index')}}">
            <i class="fas fa-newspaper"></i>
            <span>Posts</span>
        </a>
    </li>
    
    <!-- Post Category -->
    <li class="nav-item {{ request()->is('admin/post-category*') ? 'active' : '' }}">
        <a class="nav-link" href="{{route('admin.post-category.index')}}">
             <i class="fas fa-folder-open"></i>
             <span>Post Category</span>
        </a>
    </li>
    
    <!-- Post Tags -->
    <li class="nav-item {{ request()->is('admin/post-tag*') ? 'active' : '' }}">
        <a class="nav-link" href="{{route('admin.post-tag.index')}}">
            <i class="fas fa-tags"></i>
            <span>Post Tags</span>
        </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">
    
    <!-- Heading -->
    <div class="sidebar-heading">
        General Settings
    </div>
    
    <!-- Coupon -->
    <li class="nav-item {{ request()->is('admin/coupon*') ? 'active' : '' }}">
      <a class="nav-link" href="{{ route('admin.coupon.index')}}">
          <i class="fas fa-ticket-alt"></i>
          <span>Coupon</span>
      </a>
    </li>
    
    <!-- Upload CSV -->
    <li class="nav-item {{ request()->routeIs('admin.product.upload_products') ? 'active' : '' }}">
      <a class="nav-link" href="{{ route('admin.product.upload_products')}}">
          <i class="fas fa-file-csv"></i>
          <span>Upload CSV</span>
      </a>
    </li>
    
    <!-- Users -->
    <li class="nav-item {{ request()->is('admin/users*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.users.index')}}">
            <i class="fas fa-users-cog"></i>
            <span>Users</span>
        </a>
    </li>
    
    <!-- Settings -->
    <li class="nav-item {{ request()->routeIs('admin.settings') ? 'active' : '' }}">
        <a class="nav-link" href="{{route('admin.settings')}}">
            <i class="fas fa-sliders-h"></i>
            <span>Settings</span>
        </a>
    </li>

</ul>