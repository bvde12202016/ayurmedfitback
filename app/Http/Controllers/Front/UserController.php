<?php

namespace App\Http\Controllers\Front;
use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use App\Models\Wishlist;
use App\Models\Product;
use App\Models\Cart;
use App\Models\Coupon;
use App\Models\UserDetail;
use App\Models\Order;
use App\Models\Country;
use App\Models\States;
use Socialite;
use App\User;
use Session;

use Auth;

class UserController extends Controller
{
    public function index(){
      
    
	
	}
	public function logout()
    {
        Auth::logout();
     return redirect('/');
    }
	
	public function auth_callback(){
		
		$user = Socialite::driver('google')->stateless()->user();
		
		

		$users=User::where(['email' => $user->getEmail()])->first();
        if($users){
            Auth::login($users);
			Session::put('user',$users['email']);
            return redirect('/')->with('success','You are login from ');
        }else{
			 
            $newUser = User::create([
                'name'          => $user->getName(),
                'email'         => $user->getEmail(),
                'image'         => $user->getAvatar(),
            ]);
			Auth::login($newUser);
		Session::put('user',$user->email);
         return redirect('/')->with('success','You are login from ');
        }
		
		
	}

}
