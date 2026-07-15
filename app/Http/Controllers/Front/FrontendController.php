<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Product;
use App\Models\Category;
use App\Models\PostTag;
use App\Models\PostCategory;
use App\Models\Post;
use App\Models\Cart;
use App\Models\Brand;
use App\Models\Festive;
use App\Models\Information;
use App\Models\Subscribe;
use App\Models\Wishlist;
use App\Models\Settings;
use App\Models\Disease;
use App\Models\ProductDisease;


use App\User;
use Auth;
use Session;
use Newsletter;
use DB;
use Hash;
use Illuminate\Support\Str;
use Illuminate\Http\Request;


class FrontendController extends Controller
{
   
    public function index(Request $request){
        return redirect()->route($request->user()->role);
    } 
	

    public function home(){
		
		  
		$featured=Product::where('status','active')->where('is_featured',1)->orderBy('price','DESC')->limit(2)->get();
		$brands=Brand::where('show_home', 1)->get();
		$disease=Disease::where('show_home', 1)->get();
		
        $posts=Post::where('status','active')->orderBy('id','DESC')->limit(3)->get();
        $banners=Banner::where('status','active')->orderBy('id','DESC')->get();
        // return $banner;
        $products=Product::where('status','active')->orderBy('id','DESC')->limit(8)->get();
        $category=Category::where('status','active')->where('is_parent',1)->orderBy('title','ASC')->get();
		// $posts=Posts::where('status','active')->orderBy('title','DESC')->get();
        // return $category;
		$home_categories=Category::where(['show_home'=>1,'status'=>'active'])->get();
		$featured_categories = Category::where(['featured_home' => 1, 'status' => 'active'])
			->with(['products' => function($query) {
				$query->where('status', 'active');
			}])
			->get();

        return view('frontend.index')
                ->with('featured',$featured)
                ->with('posts',$posts)
                ->with('banners',$banners)
                ->with('product_lists',$products)
                ->with('brands',$brands)
                ->with('diseases',$disease)
               ->with('category_lists',$category)
			   ->with('home_categories',$home_categories)
			   ->with('featured_categories', $featured_categories);
    }   

    public function aboutUs(){
        return view('frontend.pages.about-us');
    }
	public function information($slug){
			$information=Information::where('slug',$slug)->first();
			return view('frontend.pages.information')->with('information',$information);
		}

    public function contact($id = null){
		
		if($id){
			$data=Settings::first();
			return view('frontend.pages.contact')->with('data',$data)->with('id',$id);
		}else{
			$data=Settings::first();
			return view('frontend.pages.contact')->with('data',$data);
		}
    }

    public function productDetail($slug){
        // dd("dsjhakj");
		
		$product=Product::getProductBySlug($slug);
		$disease_id=ProductDisease::where('product_id', $product->id)->get();
		$disease=array();
		foreach($disease_id as $des){
           $disease[]=Disease::where('id',$des->disease_id)->first();
		}
		//dd($disease);
	// dd($product);
		// dd($product);
		$product->discount_price=($product->price-($product->price*$product->discount)/100);

        return view('frontend.pages.product_detail')->with('product',$product)->with('diseases', $disease);
    }

    public function products(Request $request){
		$query = Product::where('status','active')
			->selectRaw('*, (price - (price * COALESCE(discount, 0) / 100)) as discount_price');

        if($request->sort =="price_asc"){
			$query->orderBy('discount_price', 'asc');
		} 
		elseif($request->sort =="price_desc"){
			$query->orderBy('discount_price', 'desc');
		} 
		elseif($request->sort =="featured"){
			$query->orderBy('is_featured', 'desc');
		}
		else {
			$query->orderBy('id', 'desc');
		}
		
		$data=array();
		$data['sort_order']="";
		$data['sort_price']="";
		$data['sort_cat']="";
		$data['sort_brand']="";
		$data['sort_disease']="";
		
		$price_sort=array(
			1=>[0,499],
			2=>[500,999],
			3=>[1000,2499],
			4=>[2500,5000],
			5=>[5000,500000]
		);
		
		if($request->sort !=null){
			$data['sort_order']=$request->sort; 
		}
		
		if($request->sort_price !=null && is_numeric($request->sort_price)){
			$data['sort_price']=$request->sort_price; 
			$query->havingBetween('discount_price', $price_sort[$data['sort_price']]);
		}
		
		$products = $query->get();

		$recent_products=Product::where('status','active')->limit(3)->inRandomOrder()->get();
      
        $brands = Brand::orderBy('title','ASC')->where('status','active')->get();
        return view('frontend.pages.shop')->with('products',$products)->with('data',$data)->with('brand',$brands);
    }
      public function blog(){
        $post=Post::query();
        $post_category=PostCategory::get();
        if(!empty($_GET['category'])){
            $slug=explode(',',$_GET['category']);
            // dd($slug);
            $cat_ids=PostCategory::select('id')->whereIn('slug',$slug)->pluck('id')->toArray();
            return $cat_ids;
            $post->whereIn('post_cat_id',$cat_ids);
            // return $post;
        }
        if(!empty($_GET['tag'])){
            $slug=explode(',',$_GET['tag']);
            // dd($slug);
            $tag_ids=PostTag::select('id')->whereIn('slug',$slug)->pluck('id')->toArray();
            // return $tag_ids;
            $post->where('post_tag_id',$tag_ids);
            // return $post;
        }

        if(!empty($_GET['show'])){
            $post=$post->where('status','active')->orderBy('id','DESC')->paginate($_GET['show']);
        }
        else{
            $post=$post->where('status','active')->orderBy('id','DESC')->paginate(9);
        }
        // $post=Post::where('status','active')->paginate(8);
        $rcnt_post=Post::where('status','active')->orderBy('id','DESC')->limit(3)->get();
        return view('frontend.pages.blog')->with('posts',$post)->with('recent_posts',$rcnt_post)->with('post_categories',$post_category);
    }

    public function blogDetail($slug){
		/* $x=Post::tag_info();
		dd($x); */
		 $post_category=PostCategory::get();
        $post=Post::getPostBySlug($slug);
        // $tag=Post::getBlogByTag($slug);
		
		// dd($tag);
        $rcnt_post=Post::where('status','active')->orderBy('id','DESC')->limit(3)->get();
        // return $post;
        return view('frontend.pages.blog-detail')->with('post',$post)->with('recent_posts',$rcnt_post)->with('post_categories',$post_category);
    }

    public function blogSearch(Request $request){
        // return $request->all();
        $rcnt_post=Post::where('status','active')->orderBy('id','DESC')->limit(3)->get();
        $posts=Post::orwhere('title','like','%'.$request->search.'%')
            ->orwhere('quote','like','%'.$request->search.'%')
            ->orwhere('summary','like','%'.$request->search.'%')
            ->orwhere('description','like','%'.$request->search.'%')
            ->orwhere('slug','like','%'.$request->search.'%')
            ->orderBy('id','DESC')
            ->paginate(8);
        return view('frontend.pages.blog')->with('posts',$posts)->with('recent_posts',$rcnt_post);
    }
	
	

    public function blogFilter(Request $request){
        $data=$request->all();
        // return $data;
        $catURL="";
        if(!empty($data['category'])){
            foreach($data['category'] as $category){
                if(empty($catURL)){
                    $catURL .='&category='.$category;
                }
                else{
                    $catURL .=','.$category;
                }
            }
        }

        $tagURL="";
        if(!empty($data['tag'])){
            foreach($data['tag'] as $tag){
                if(empty($tagURL)){
                    $tagURL .='&tag='.$tag;
                }
                else{
                    $tagURL .=','.$tag;
                }
            }
        }
        // return $tagURL;
            // return $catURL;
        return redirect()->route('blog',$catURL.$tagURL);
    }

    public function blogByCategory(Request $request){
        $post=PostCategory::getBlogByCategory($request->slug);
		$post_category=PostCategory::get();
        $rcnt_post=Post::where('status','active')->orderBy('id','DESC')->limit(3)->get();
        return view('frontend.pages.blog')->with('posts',$post->post)->with('recent_posts',$rcnt_post)->with('post_categories',$post_category);
    }

    public function blogByTag(Request $request){
        // dd($request->slug);
        $post=Post::getBlogByTag($request->slug);
        // return $post;
        $rcnt_post=Post::where('status','active')->orderBy('id','DESC')->limit(3)->get();
        return view('frontend.pages.blog')->with('posts',$post)->with('recent_posts',$rcnt_post);
    }

    // Login
    public function login(){
		
        return view('frontend.pages.login');
    }
    public function loginSubmit(Request $request){
        $validator = \Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|min:6',
        ], [
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'password.required' => 'Please enter your password.',
            'password.min' => 'Password must be at least 6 characters long.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator, 'login')
                ->withInput();
        }

        $data= $request->all();
		// dd( $data);
        if(Auth::attempt(['email' => $data['email'], 'password' => $data['password'],'status'=>'active'])){
            Session::put('user',$data['email']);
            request()->session()->flash('success','Successfully login');
            return redirect('/');
        }
        else{
            request()->session()->flash('error','Invalid email and password pleas try again!');
            return redirect()->back()
                ->withErrors(['email' => 'Invalid email and password pleas try again!'], 'login')
                ->withInput();
        }
    }

    public function logout(){
		// dd("cxz");
        Session::forget('user');
        Auth::logout();
        request()->session()->flash('success','Logout successfully');
        return back();
    }

    public function register(){
        return view('frontend.pages.login');
    }
    public function registerSubmit(Request $request){
        // return $request->all();
		
        $validator = \Validator::make($request->all(), [
            'name'=>'string|required|min:2',
            'email'=>'string|required|email|unique:users,email',
            'password'=>'required|min:6|confirmed',
        ], [
            'name.required' => 'Please enter your name.',
            'name.min' => 'Your name must consist of at least 2 characters.',
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email address is already registered.',
            'password.required' => 'Please enter your password.',
            'password.min' => 'Password must be at least 6 characters long.',
            'password.confirmed' => 'Passwords do not match.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator, 'register')
                ->withInput();
        }
        $data=$request->all();
        // dd($data);
        $check=$this->create($data);
        Session::put('user',$data['email']);
        if($check){
            request()->session()->flash('success','Successfully registered');
            return redirect('/');
        }
        else{
            request()->session()->flash('error','Please try again!');
            return back();
        }
    }
    public function create(array $data){
        return User::create([
            'name'=>$data['name'],
            'email'=>$data['email'],
            'password'=>Hash::make($data['password']),
            'status'=>'active'
            ]);
    }
    // Reset password
    public function showResetForm(){
        return view('auth.passwords.old-reset');
    }

  
    
    public function category(Request $request){
		// dd($request);
        $category=Category::getProductByCat($request->slug);
		
		$brand=Brand::get();
		$healthProblems= Disease::get();
		
					
        $recent_products=Product::where('status','active')->orderBy('id','DESC')->limit(3)->get();
		// dd($recent_products);
		 if($request->sort =="price_asc"){
			$category->products=$category->products->sortBy('discount_price');
			// dd($products->sortBy('price'));
		} 
		elseif($request->sort =="price_desc"){
			$category->products=$category->products->sortByDesc('discount_price');
			// dd($products->sortByDesc('price'));
		} 
		elseif($request->sort =="featured"){
			$category->products=$category->products->sortBy('is_featured');
			
		}
		// dd($request);
		
		$data=array();
		
		
		
		$data['sort_order']="";
		
		$data['sort_price']="";
		$data['sort_brand']="";
		$data['sort_cat']="";
		$data['sort_disease']="";
		
		$price_sort=array(
			
			1=>[0,199],
			2=>[200,999],
			3=>[1000,2499],
			4=>[2500,5000],
			5=>[5000,500000]
			);
		
		
		
		
		
		if($request->sort !=null){
			
			$data['sort_order']=$request->sort; 
		}
		
		if($request->sort_price !=null && is_numeric($request->sort_price)){
			
				$data['sort_price']=$request->sort_price; 
				$category->products=$category->products->whereBetween('sale_price',$price_sort[$data['sort_price']]);
		}
		// dd($category->products);
		if($request->sort_brand !=null && is_numeric($request->sort_brand)){
			
				$data['sort_brand']=$request->sort_brand;
				
				$category->products=$category->products->where('brand_id',$data['sort_brand']);
		}
		if($request->sort_cat !=null && is_numeric($request->sort_cat)){
			
				$data['sort_cat']=$request->sort_cat;
				
				$category->products=$category->products->where('cat_id',$data['sort_cat'])->where('child_cat_id',$data['sort_cat']);
		}
		
		
		// dd($data);
       
            return view('frontend.pages.category')->with('category',$category)->with('data',$data)->with('brand',$brand)->with('child_cat',$category->child_cat)->with('diseases',$healthProblems);
        

    } 
	
	
	public function search(Request $request){
        // return $request->all();
		$title=$request->search;
		$category=Category::where('parent_id',1)->get();
		$brands=Brand::get();
		$healthProblems= Disease::get();
        $products=Product::where('title','like','%'.$request->search.'%')->get();
		
		// dd($products);
		
		if($request->sort =="price_asc"){
			$products=$products->sortBy('discount_price');
			// dd($products->sortBy('price'));
		} 
		elseif($request->sort =="price_desc"){
			$products=$products->sortByDesc('discount_price');
			// dd($products->sortByDesc('price'));
		} 
		elseif($request->sort =="featured"){
			$products=$products->sortBy('is_featured');
			
		}
		// dd($request);
		
		$data=array();
		
		
		
		$data['sort_order']="";
		
		$data['sort_price']="";
		$data['sort_brand']="";
		$data['sort_cat']="";
		$data['sort_disease']="";
		
		$price_sort=array(
			
			1=>[0,199],
			2=>[200,999],
			3=>[1000,2499],
			4=>[2500,5000],
			5=>[5000,500000]
			);
		
		
		
		
		
		if($request->sort !=null){
			
			$data['sort_order']=$request->sort; 
		}
		
		if($request->sort_price !=null && is_numeric($request->sort_price)){
			
				$data['sort_price']=$request->sort_price; 
				$products=$products->whereBetween('sale_price',$price_sort[$data['sort_price']]);
		}
		// dd($category->products);
		if($request->sort_brand !=null && is_numeric($request->sort_brand)){
			
				$data['sort_brand']=$request->sort_brand;
				
				$products=$products->where('brand_id',$data['sort_brand']);
		}
		if($request->sort_cat !=null && is_numeric($request->sort_cat)){
			
				$data['sort_cat']=$request->sort_cat;
				
				$products=$products->where('cat_id',$data['sort_cat'])->where('child_cat_id',$data['sort_cat']);
		}
		// dd($title);
		
        return view('frontend.pages.search')->with('products',$products)->with('title',$title)->with('data',$data)->with('brand',$brands)->with('categories',$category)->with('diseases',$healthProblems);;
    }
	public function subCategory(Request $request){
		// dd($request);
		
        $category=Category::getProductBySubCat($request->slug);
		$brand=Brand::get();
		
		$category->products=$category->sub_products;
		$recent_products=Product::where('status','active')->orderBy('id','DESC')->limit(3)->get();

		
		// dd($recent_products);
		 if($request->sort =="price_asc"){
			$category->products=$category->products->sortBy('sale_price');
			// dd($products->sortBy('price'));
		} 
		elseif($request->sort =="price_desc"){
			$category->products=$category->products->sortByDesc('sale_price');
			// dd($products->sortByDesc('price'));
		} 
		elseif($request->sort =="featured"){
			$category->products=$category->products->sortBy('is_featured');
			
		}
		// dd($request);
		
		$data=array();
		
		
		
		$data['sort_order']="";
		
		$data['sort_price']="";
		$data['sort_brand']="";
		$data['sort_cat']="";
		
		$price_sort=array(
			
			1=>[0,199],
			2=>[200,999],
			3=>[1000,2499],
			4=>[2500,5000],
			5=>[5000,500000]
			);
		
		
		
		
		
		if($request->sort !=null){
			
			$data['sort_order']=$request->sort; 
		}
		
		if($request->sort_price !=null && is_numeric($request->sort_price)){
			
				$data['sort_price']=$request->sort_price; 
				$category->products=$category->products->whereBetween('sale_price',$price_sort[$data['sort_price']]);
		}
		// dd($category->products);
		if($request->sort_brand !=null && is_numeric($request->sort_brand)){
			
				$data['sort_brand']=$request->sort_brand;
				
				$category->products=$category->products->where('brand_id',$data['sort_brand']);
		}
		if($request->sort_cat !=null && is_numeric($request->sort_cat)){
			
				$data['sort_cat']=$request->sort_cat;
				
				$category->products=$category->products->where('cat_id',$data['sort_cat'])->where('child_cat_id',$data['sort_cat']);
		}
		
		// dd($category->products);
		// dd($data);
       
            return view('frontend.pages.category')->with('category',$category)->with('data',$data)->with('brand',$brand)->with('child_cat',$category->child_cat);
        

    }
	 public function brand(Request $request){
			// dd($request);
			$category=Brand::getProductByBrand($request->slug);
		
			$brand=Brand::get();
			$healthProblems= Disease::get();
			
						
			$recent_products=Product::where('status','active')->orderBy('id','DESC')->limit(3)->get();
			// dd($recent_products);
			 if($request->sort =="price_asc"){
				$category->products=$category->products->sortBy('sale_price');
				// dd($products->sortBy('price'));
			} 
			elseif($request->sort =="price_desc"){
				$category->products=$category->products->sortByDesc('sale_price');
				// dd($products->sortByDesc('price'));
			} 
			elseif($request->sort =="featured"){
				$category->products=$category->products->sortBy('is_featured');
				
			}
			// dd($request);
			
			$data=array();
			
			
			
			$data['sort_order']="";
			
			$data['sort_price']="";
			$data['sort_brand']="";
			$data['sort_cat']="";
			$data['sort_disease']="";
			
			$price_sort=array(
				
				1=>[0,199],
				2=>[200,999],
				3=>[1000,2499],
				4=>[2500,5000],
				5=>[5000,500000]
				);
			
			
			
			
			
			if($request->sort !=null){
				
				$data['sort_order']=$request->sort; 
			}
			
			if($request->sort_price !=null && is_numeric($request->sort_price)){
				
					$data['sort_price']=$request->sort_price; 
					$category->products=$category->products->whereBetween('sale_price',$price_sort[$data['sort_price']]);
			}
			// dd($category->products);
			if($request->sort_brand !=null && is_numeric($request->sort_brand)){
				
					$data['sort_brand']=$request->sort_brand;
					
					$category->products=$category->products->where('brand_id',$data['sort_brand']);
			}
			if($request->sort_cat !=null && is_numeric($request->sort_cat)){
				
					$data['sort_cat']=$request->sort_cat;
					
					$category->products=$category->products->where('cat_id',$data['sort_cat'])->where('child_cat_id',$data['sort_cat']);
			}
			
			
			// dd($data);
		   
				return view('frontend.pages.category')->with('category',$category)->with('data',$data)->with('brand',$brand)->with('child_cat',array())->with('diseases',$healthProblems);
			
    }
	
	
	
	 public function health(Request $request){
			// dd($request);
			$category=Disease::find($request->id);
			// dd($disease);
			$category->products=ProductDisease::where('disease_id',$category->id)->get();
			 // dd($products);
			foreach($category->products as $key=>$product)
			{
				$category->products[$key]=Product::find($product->id);
			}
			// dd($products);
			// dd($disease);
		
			$brand=Brand::get();
			$healthProblems= Disease::get();
			// dd($brand);
						
			$recent_products=Product::where('status','active')->orderBy('id','DESC')->limit(3)->get();
			// dd($recent_products);
			 if($request->sort =="price_asc"){
				$category->products=$category->products->sortBy('sale_price');
				// dd($products->sortBy('price'));
			} 
			elseif($request->sort =="price_desc"){
				$category->products=$category->products->sortByDesc('sale_price');
				// dd($products->sortByDesc('price'));
			} 
			elseif($request->sort =="featured"){
				$category->products=$category->products->sortBy('is_featured');
				
			}
			// dd($request);
			
			$data=array();
			
			
			
			$data['sort_order']="";
			
			$data['sort_price']="";
			$data['sort_brand']="";
			$data['sort_cat']="";
			$data['sort_disease']="";
			
			$price_sort=array(
				
				1=>[0,199],
				2=>[200,999],
				3=>[1000,2499],
				4=>[2500,5000],
				5=>[5000,500000]
				);
			
			
			
			
			
			if($request->sort !=null){
				
				$data['sort_order']=$request->sort; 
			}
			
			if($request->sort_price !=null && is_numeric($request->sort_price)){
				
					$data['sort_price']=$request->sort_price; 
					$category->products=$category->products->whereBetween('sale_price',$price_sort[$data['sort_price']]);
			}
			// dd($category->products);
			if($request->sort_brand !=null && is_numeric($request->sort_brand)){
				
					$data['sort_brand']=$request->sort_brand;
					
					$category->products=$category->products->where('brand_id',$data['sort_brand']);
			}
			if($request->sort_cat !=null && is_numeric($request->sort_cat)){
				
					$data['sort_cat']=$request->sort_cat;
					
					$category->products=$category->products->where('cat_id',$data['sort_cat'])->where('child_cat_id',$data['sort_cat']);
			}
			
			
			// dd($data);
		   
				return view('frontend.pages.category')->with('category',$category)->with('data',$data)->with('brand',$brand)->with('child_cat',array())->with('diseases',$healthProblems);
			
    }
	
	public function wishlist(){
		// dd("wishlist");
		if(Auth()->user()){
		$wishlist=Wishlist::getAllProductFromWishlist();
		
		return view('frontend.pages.wishlist')->with('wishlist',$wishlist);
		}
		else 
		return view('frontend.pages.wishlist');
		
	}
	 public function subscribe(Request $request){
        $validator = \Validator::make($request->all(), [
            'email' => 'required|email|unique:subscribe,email',
        ], [
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email address is already subscribed.',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()->first('email')]);
        }

        $data=$request->all();
        $subscribe=Subscribe::create($data);
        if($subscribe){
            return response()->json(['success'=>'Successfully Subscribed!']);
        }
        else{
            return response()->json(['error'=>'Please try again!']);
        }
    }
    
}
