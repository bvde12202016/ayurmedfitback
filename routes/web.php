<?php

use Illuminate\Support\Facades\Route;
use Laravel\Socialite\Facades\Socialite;


Route::get('user/login',[App\Http\Controllers\Front\FrontendController::class,'login'])->name('login.form');
Route::post('user/login',[App\Http\Controllers\Front\FrontendController::class,'loginSubmit'])->name('login.submit');
Route::get('login/{provider}',[App\Http\Controllers\Auth\LoginController::class,'redirect'])->name('login.redirect');
Route::get('login/{provider}/callback',[App\Http\Controllers\Auth\LoginController::class,'Callback'])->name('login.callback');
Route::get('/googlelogin', function () {return Socialite::driver('google') ->with(
	['client_id' => '202320062437-07llahj9dftfd8mkvivceptgnddsh2o3.apps.googleusercontent.com'],
	['client_secret' => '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'],
	['redirect' => 'https://ayurmedfit.com/login/google/callback'])->redirect();})->name('user.login');
Route::get('/auth/callback',[App\Http\Controllers\Front\UserController::class,'auth_callback']);
Route::get('login',[App\Http\Controllers\Auth\LoginController::class,'showLoginForm'])->name('login');
Route::post('login',[App\Http\Controllers\Auth\LoginController::class,'login'])->name('login');

Route::get('user/logout',[App\Http\Controllers\Front\FrontendController::class,'logout'])->name('user.logout');
Route::get('logout',[App\Http\Controllers\Auth\LoginController::class,'logout'])->name('logout');
Route::post('logout',[App\Http\Controllers\Auth\LoginController::class,'logout'])->name('logout');

Route::get('user/register',[App\Http\Controllers\Front\FrontendController::class,'register'])->name('register');
Route::post('user/register',[App\Http\Controllers\Front\FrontendController::class,'registerSubmit'])->name('register.submit');
Route::get('extern/move',[App\User::class,'move'])->name('move');
Route::post('password-reset',[App\Http\Controllers\Front\FrontendController::class,'showResetForm'])->name('password.reset');

Route::get('/add-to-cart/{slug}',[App\Http\Controllers\Front\CartController::class,'addToCart'])->name('add-to-cart')->middleware('user');
Route::post('/add-to-cart',[App\Http\Controllers\Front\CartController::class,'singleAddToCart'])->name('single-add-to-cart')->middleware('user');
Route::get('cart-delete/{id}',[App\Http\Controllers\Front\CartController::class,'cartDelete'])->name('cart-delete');
Route::post('cart-update',[App\Http\Controllers\Front\CartController::class,'cartUpdate'])->name('cart.update');

Route::post('user/address/save',[App\Http\Controllers\Front\HomeController::class,'saveAddress'])->name('user.address.save')->middleware('user');

//Route::post('confirm-razorpay',[App\Http\Controllers\Front\OrderController::class,'checkAmount']);
//Route::match(['get','post'],'place-order',[App\Http\Controllers\Front\OrderController::class,'storeOrder']);
//Route::get('/cart',function(){return view('frontend.pages.cart');})->name('cart');
//Route::post('/shipping-cost',[App\Http\Controllers\Front\OrderController::class,'shippingCost']);

Route::post('/shipping-cost',[App\Http\Controllers\Front\CartController::class,'shippingCost']);
Route::match(['get','post'],'checkout',[App\Http\Controllers\Front\CartController::class,'checkout'])->name('checkout')->middleware('user');
Route::get('/cart',[App\Http\Controllers\Front\CartController::class,'cart'])->name('cart')->middleware('user');
Route::post('confirm-razorpay',[App\Http\Controllers\Front\CartController::class,'checkAmount']);
Route::match(['get','post'],'/place-order',[App\Http\Controllers\Front\OrderController::class,'storeOrder']);

Route::group(['namespace'=>'App\Http\Controllers\Admin','prefix'=>'admin', 'middleware'=>['auth','admin'], 'as'=>'admin.'],function(){
	
	
	 Route::get('file-manager',function(){
        return view('backend.layouts.file-manager');
    })->name('file-manager');
	
	Route::resources([
		
		'/'=>AdminController::class,
		'banner'=> BannerController::class,
		'product'=> ProductController::class,
		'category'=> CategoryController::class,
		'shipping'=> ShippingController::class,
		'pincode'=> PincodeController::class,
		'order'=> OrderController::class,
		'coupon'=> CouponController::class,
		'users'=> UsersController::class,
		'post'=> PostController::class,
		'post-category'=> PostCategoryController::class,
		'post-tag'=> PostTagController::class,
		'sponsored_review'=> SponsoredReviewController::class,
		'review'=> ProductReviewController::class,
		'gallery'=> GalleryController::class,
		'product_variant'=> ProductVariantController::class,
		'information'=> InformationController::class,
		'message'=> MessageController::class,
		'size_variant'=> SizeVariantController::class,
		'brand'=> BrandController::class,
		'product_attribute'=> ProductAttributeController::class,
		'disease'=> DiseaseController::class,
		]);
		Route::get('/attribute/{id}',[App\Http\Controllers\Admin\ProductAttributeController::class,'index'])->name('product_attribute');
		
		Route::get('coupon/gettraget/{id}',[App\Http\Controllers\Admin\CouponController::class,'getTargetid']);
		
		
		Route::get('/messages/{id}',[App\Http\Controllers\Admin\MessageController::class,'index'])->name('message');
		Route::get('/weight/{id}', [App\Http\Controllers\Admin\ShippingController::class, 'weight'])->name('weight');
		Route::get('/addweight/{id}', [App\Http\Controllers\Admin\ShippingController::class, 'addweight'])->name('addweight');
		Route::get('/editweight/{id}', [App\Http\Controllers\Admin\ShippingController::class, 'editweight'])->name('editweight');
		Route::delete('/deleteweight/{id}', [App\Http\Controllers\Admin\ShippingController::class, 'delweight'])->name('delweight');
		Route::post('/saveweight/{id}', [App\Http\Controllers\Admin\ShippingController::class, 'saveweight'])->name('saveweight');
		Route::post('/updateweight/{id}', [App\Http\Controllers\Admin\ShippingController::class, 'updateweight'])->name('updateweight');
		Route::get('/order_download',[App\Http\Controllers\Admin\OrderController::class,'downloadOrders'])->name('order-download');
		Route::get('/profile',[App\Http\Controllers\Admin\AdminController::class,'profile'])->name('admin-profile');
		Route::post('/profile/{id}',[App\Http\Controllers\Admin\AdminController::class,'profileUpdate'])->name('profile-update');
		Route::get('change-password',[App\Http\Controllers\Admin\AdminController::class,'changePassword'])->name('change.password.form');
		Route::post('change-password',[App\Http\Controllers\Admin\AdminController::class,'changPasswordStore'])->name('change.password');
		Route::get('settings',[App\Http\Controllers\Admin\AdminController::class,'settings'])->name('settings');
		Route::get('order/pdf/{id}',[App\Http\Controllers\Admin\OrderController::class,'pdf'])->name('order.pdf');
		Route::post('category/{id}/child',[App\Http\Controllers\Admin\CategoryController::class,'getChildByParent'])->name('getChildByParent');
		  // Route::post('/category/{id}/child','CategoryController@getChildByParent');
		Route::delete('gallery/destroy/{id}',[App\Http\Controllers\Admin\GalleryController::class,'destroy'])->name('gallery.destroy');
		Route::post('setting/update',[App\Http\Controllers\Admin\AdminController::class,'settingsUpdate'])->name('settings.update');
		Route::get('product/new_arrival/{id}',[App\Http\Controllers\Admin\ProductController::class,'new_arrival']);
		Route::get('subscribe',[App\Http\Controllers\Admin\AdminController::class,'subscribe'])->name('subscribe');
		Route::get('wishlist',[App\Http\Controllers\Admin\AdminController::class,'wishlist'])->name('wishlist');
		Route::get('product/gallery/{id}',[App\Http\Controllers\Admin\GalleryController::class,'index'])->name('gallery');
		Route::get('get-data',[App\Http\Controllers\Admin\ProductController::class,'getDetails'])->name('getdetails');
		
		
		Route::get('setting/photo_1',[App\Http\Controllers\Admin\AdminController::class,'photo1'])->name('settings.photo1');
		Route::get('setting/photo_2',[App\Http\Controllers\Admin\AdminController::class,'photo2'])->name('settings.photo2');
		Route::get('setting/photo_3',[App\Http\Controllers\Admin\AdminController::class,'photo3'])->name('settings.photo3');
		Route::get('setting/photo_4',[App\Http\Controllers\Admin\AdminController::class,'photo4'])->name('settings.photo4');
		Route::get('setting/banner_1',[App\Http\Controllers\Admin\AdminController::class,'banner1'])->name('settings.banner1');
		Route::get('setting/banner_2',[App\Http\Controllers\Admin\AdminController::class,'banner2'])->name('settings.banner2');
		Route::get('setting/logo',[App\Http\Controllers\Admin\AdminController::class,'logo'])->name('settings.logo');
		Route::get('setting/photo',[App\Http\Controllers\Admin\AdminController::class,'photo'])->name('settings.photo');
		// Route::get('gallery/{id}')
 
		Route::get('csv/upload',[App\Http\Controllers\Admin\ProductController::class,'upload_products'])->name('product.upload_products');
		Route::post('users/download',[App\Http\Controllers\Admin\UsersController::class,'export'])->name('users.upload');
		Route::post('orders/download',[App\Http\Controllers\Admin\OrderController::class,'orderdownload'])->name('order.download');
		Route::post('subscribe/download',[App\Http\Controllers\Admin\AdminController::class,'export'])->name('subscribe.upload');
		Route::post('csv/process',[App\Http\Controllers\Admin\ProductController::class,'process_upload_csv'])->name('product.process_upload_csv');


	
});



/* Route::get('/add-to-cart/{slug}',[App\Http\Controllers\Front\CartController::class,'addToCart'])->name('add-to-cart')->middleware('user'); */
 Route::get('/wishlist/{slug}',[App\Http\Controllers\Front\WishlistController::class,'wishlist'])->name('wishlist')->middleware('user');

Route::get('/wishlist',[App\Http\Controllers\Front\FrontendController::class,'wishlist'])->name('show-wishlist')->middleware('user');
Route::get('/information/{slug}',[App\Http\Controllers\Front\FrontendController::class,'information'])->name('information');

Route::get('wishlist-delete/{id}',[App\Http\Controllers\Front\WishlistController::class,'wishlistDelete'])->name('wishlist-delete');

Route::get('/',[App\Http\Controllers\Front\FrontendController::class,'home'])->name('home');
Route::get('/products',[App\Http\Controllers\Front\FrontendController::class,'products'])->name('products');
Route::get('/about-us',[App\Http\Controllers\Front\FrontendController::class,'aboutUs'])->name('about-us');
Route::post('/contact/message',[App\Http\Controllers\Front\MessageController::class,'store'])->name('contact.store');
Route::get('/contact/{id}',[App\Http\Controllers\Front\FrontendController::class,'contact'])->name('contact');

 // Route::get('/user',[App\Http\Controllers\Front\HomeController::class,'index'])->name('user')->middleware('user');
 
 
 Route::get('user/account',[App\Http\Controllers\Front\HomeController::class,'index'])->name('user.account')->middleware('user');
 
 
 
 Route::get('/profile',[App\Http\Controllers\Front\HomeController::class,'profile'])->name('user-profile')->middleware('user');
 Route::post('/profile/{id}',[App\Http\Controllers\Front\HomeController::class,'profileUpdate'])->name('user-profile-update')->middleware('user');
 Route::get('/user-review',[App\Http\Controllers\Front\HomeController::class,'productReviewIndex'])->name('user.productreview.index')->middleware('user');
 Route::delete('/user-review/delete/{id}',[App\Http\Controllers\Front\HomeController::class,'productReviewDelete'])->name('user.productreview.delete')->middleware('user');
 Route::get('/user-review/edit/{id}',[App\Http\Controllers\Front\HomeController::class,'productReviewEdit'])->name('user.productreview.edit')->middleware('user');
 Route::patch('/user-review/update/{id}',[App\Http\Controllers\Front\HomeController::class,'productReviewUpdate'])->name('user.productreview.update')->middleware('user');
 Route::get('user-post/comment',[App\Http\Controllers\Front\HomeController::class,'userComment'])->name('user.post-comment.index')->middleware('user');
 Route::delete('user-post/comment/delete/{id}',[App\Http\Controllers\Front\HomeController::class,'userCommentDelete'])->name('user.post-comment.delete')->middleware('user');
 Route::get('user-post/comment/delete/{id}',[App\Http\Controllers\Front\HomeController::class,'userCommentEdit'])->name('user.post-comment.edit')->middleware('user');
 Route::get('/order',[App\Http\Controllers\Front\HomeController::class,'orderIndex'])->name('user.order.index')->middleware('user');
 Route::get('/order/show/{id}',[App\Http\Controllers\Front\HomeController::class,'orderShow'])->name('user.order.show')->middleware('user');
 Route::delete('/order/delete/{id}',[App\Http\Controllers\Front\HomeController::class,'userOrderDelete'])->name('user.order.delete')->middleware('user');


 

 
 
 
 
 
 Route::get('/income',[App\Http\Controllers\Front\OrderController::class,'incomeChart'])->name('product.order.income');
 Route::post('/subscribe',[App\Http\Controllers\Front\FrontendController::class,'subscribe'])->name('subscribe');
 Route::get('change-password',[App\Http\Controllers\Front\HomeController::class,'changePassword'])->name('user.change.password.form');
 Route::post('change-password',[App\Http\Controllers\Front\HomeController::class,'changPasswordStore'])->name('change.password');
 Route::match(['get','post'],'/payment',[App\Http\Controllers\Front\RazorPayController::class,'payment'])->name('payment');

 Route::get('/cancel',[App\Http\Controllers\Front\RazorPayController::class,'cancel'])->name('payment.cancel');
 Route::post('payment/success',[App\Http\Controllers\Front\RazorPayController::class,'success'])->name('payment.success');
 
 

    
Route::match(['get','post'],'/filter',[App\Http\Controllers\Front\FrontendController::class,'productFilter'])->name('shop.filter');
Route::post('cart/order',[App\Http\Controllers\Front\OrderController::class,'store'])->name('cart.order');
Route::get('order/pdf/{id}',[App\Http\Controllers\Front\OrderController::class,'pdf'])->name('order.pdf');
Route::get('order',[App\Http\Controllers\Front\HomeController::class,'orderIndex'])->name('user.order.index')->middleware('user');
Route::get('order/show/{id}',[App\Http\Controllers\Front\HomeController::class,'orderShow'])->name('order.show')->middleware('user');
Route::delete('der/delete/{id}',[App\Http\Controllers\Front\HomeController::class,'userOrderDelete'])->name('user.order.delete')->middleware('user');
Route::get('notification/{id}',[App\Http\Controllers\Front\NotificationController::class,'show'])->name('admin.notification')->middleware('user');
Route::get('notifications',[App\Http\Controllers\Front\NotificationController::class,'index'])->name('all.notification')->middleware('user');
Route::delete('notification/{id}',[App\Http\Controllers\Front\NotificationController::class,'delete'])->name('notification.delete')->middleware('user');
Route::post('/coupon-store',[App\Http\Controllers\Front\CouponController::class,'couponStore'])->name('coupon-store');





Route::get('/blog/{slug}',[App\Http\Controllers\Front\FrontendController::class,'blogDetail'])->name('blog-detail');
Route::get('/blog',[App\Http\Controllers\Front\FrontendController::class,'blog'])->name('blog');
Route::get('/category/{slug}',[App\Http\Controllers\Front\FrontendController::class,'category'])->name('category');
Route::match(['get','post'],'/search',[App\Http\Controllers\Front\FrontendController::class,'search'])->name('search');
Route::get('/blog-category/{slug}',[App\Http\Controllers\Front\FrontendController::class,'blogByCategory'])->name('post-category');
Route::get('/sub-category/{slug}',[App\Http\Controllers\Front\FrontendController::class,'subCategory'])->name('sub-category');
Route::get('/brand/{slug}',[App\Http\Controllers\Front\FrontendController::class,'brand'])->name('brand');
Route::get('/health/{id}',[App\Http\Controllers\Front\FrontendController::class,'health'])->name('health');
Route::get('/product-detail/{slug}',[App\Http\Controllers\Front\FrontendController::class,'productDetail'])->name('product-detail');

Route::post('product/{slug}/review',[App\Http\Controllers\Admin\ProductReviewController::class,'store'])->name('review.store');
Route::get('order_data',[App\Http\Controllers\Front\HomeController::class,'orderDetail']);
Route::get('track_order',[App\Http\Controllers\Front\HomeController::class,'trackOrder']);
 Route::group(['prefix' => 'admin/laravel-filemanager', 'middleware' => ['web', 'auth']], function () {
    \UniSharp\LaravelFilemanager\Lfm::routes();
}); 

