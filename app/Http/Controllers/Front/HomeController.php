<?php

namespace App\Http\Controllers\Front;
use Seshac\Shiprocket\Shiprocket;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\User;
use App\Models\Order;
use App\Models\Cart;
use App\Models\ProductReview;
use App\Models\PostComment;
use App\Models\UserDetail;
use App\Rules\MatchOldPassword;
// use Seshac\Shiprocket\Shiprocket;
use Hash;
use Auth;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */


    public function index(){
		$data['orders']=Order::orderBy('id','DESC')->where('user_id',auth()->user()->id)->paginate(10);
		$data['user']=UserDetail::where('user_id',Auth::user()->id)->first();
		// $data['user']=Auth::user();
		
		// dd(Auth::user());
        return view('frontend.pages.my_account',$data);
    } 
	public function saveAddress(Request $request){
		// dd($request);
		$this->validate($request,[
            'first_name'=>'string|required',
            'last_name'=>'string|required',
            'address1'=>'string|required',
            'address2'=>'string|nullable',
            'coupon'=>'nullable|numeric',
            'phone'=>'required|numeric',
            
            'email'=>'string|required',
            'post_code'=>'required|digits:6',
            'state'=>'required'
        ]);
		$data=$request->all();
		$data['pin_code']=$request->post_code;
		$data['phone_no']=$request->phone;
		$data['address_1']=$request->address1;
		
		
		$data['user_id']=Auth()->user()->id;
		$user=UserDetail::where('user_id',Auth::user()->id)->first();
		if($user==NULL){
			$status=UserDetail::create($data);
		}
		else{
			$status=$user->fill($data)->save();	
		}
		// dd($status);
        return back();
    }

    public function profile(){
        $profile=Auth()->user();
        // return $profile;
        return view('user.users.profile')->with('profile',$profile);
    }

    public function profileUpdate(Request $request,$id){
        // return $request->all();
        $user=User::findOrFail($id);
        $data=$request->all();
        $status=$user->fill($data)->save();
        if($status){
            request()->session()->flash('success','Successfully updated your profile');
        }
        else{
            request()->session()->flash('error','Please try again!');
        }
        return redirect()->back();
    }

    // Order
   /*  public function orderIndex(){
        $orders=Order::orderBy('id','DESC')->where('user_id',auth()->user()->id)->paginate(10);
        return view('user.order.index')->with('orders',$orders);
    } */
    public function userOrderDelete($id)
    {
        $order=Order::find($id);
        if($order){
           if($order->status=="process" || $order->status=='delivered' || $order->status=='cancel'){
                return redirect()->back()->with('error','You can not delete this order now');
           }
           else{
                $status=$order->delete();
                if($status){
                    request()->session()->flash('success','Order Successfully deleted');
                }
                else{
                    request()->session()->flash('error','Order can not deleted');
                }
                return redirect()->route('user.order.index');
           }
        }
        else{
            request()->session()->flash('error','Order can not found');
            return redirect()->back();
        }
    }

    public function orderShow($id)
    {
        $order=Order::find($id);
        // return $order;
        return view('user.order.show')->with('order',$order);
    }
    // Product Review
    public function productReviewIndex(){
        $reviews=ProductReview::getAllUserReview();
        return view('user.review.index')->with('reviews',$reviews);
    }

    public function productReviewEdit($id)
    {
        $review=ProductReview::find($id);
        // return $review;
        return view('user.review.edit')->with('review',$review);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function productReviewUpdate(Request $request, $id)
    {
        $review=ProductReview::find($id);
        if($review){
            $data=$request->all();
            $status=$review->fill($data)->update();
            if($status){
                request()->session()->flash('success','Review Successfully updated');
            }
            else{
                request()->session()->flash('error','Something went wrong! Please try again!!');
            }
        }
        else{
            request()->session()->flash('error','Review not found!!');
        }

        return redirect()->route('user.productreview.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function productReviewDelete($id)
    {
        $review=ProductReview::find($id);
        $status=$review->delete();
        if($status){
            request()->session()->flash('success','Successfully deleted review');
        }
        else{
            request()->session()->flash('error','Something went wrong! Try again');
        }
        return redirect()->route('user.productreview.index');
    }

    public function userComment()
    {
        $comments=PostComment::getAllUserComments();
        return view('user.comment.index')->with('comments',$comments);
    }
    public function userCommentDelete($id){
        $comment=PostComment::find($id);
        if($comment){
            $status=$comment->delete();
            if($status){
                request()->session()->flash('success','Post Comment successfully deleted');
            }
            else{
                request()->session()->flash('error','Error occurred please try again');
            }
            return back();
        }
        else{
            request()->session()->flash('error','Post Comment not found');
            return redirect()->back();
        }
    }
    public function userCommentEdit($id)
    {
        $comments=PostComment::find($id);
        if($comments){
            return view('user.comment.edit')->with('comment',$comments);
        }
        else{
            request()->session()->flash('error','Comment not found');
            return redirect()->back();
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function userCommentUpdate(Request $request, $id)
    {
        $comment=PostComment::find($id);
        if($comment){
            $data=$request->all();
            // return $data;
            $status=$comment->fill($data)->update();
            if($status){
                request()->session()->flash('success','Comment successfully updated');
            }
            else{
                request()->session()->flash('error','Something went wrong! Please try again!!');
            }
            return redirect()->route('user.post-comment.index');
        }
        else{
            request()->session()->flash('error','Comment not found');
            return redirect()->back();
        }

    }

    public function changePassword(){
        return view('user.layouts.userPasswordChange');
    }
    public function changPasswordStore(Request $request)
    {
        $request->validate([
            'current_password' => ['required', new MatchOldPassword],
            'new_password' => ['required'],
            'new_confirm_password' => ['same:new_password'],
        ]);
   
        User::find(auth()->user()->id)->update(['password'=> Hash::make($request->new_password)]);
   
        return redirect()->route('user')->with('success','Password successfully changed');
    }
	public function orderDetail(Request $request){
		
	$order_id = $request->order_id;
	
    $products= Order::getAllOrder($order_id);
	
	$orderId = 99964461; //will be shiprocket order it
    $channelID = 121; //optional
    $email = config('services.shiprocket.email');
    $password = config('services.shiprocket.password'); 
	// echo env('SHIPROCKET_PASSWORD');
    $loginShiprocketDetails =  Shiprocket::login([
        'email' => $email, 
        'password' => $password
    ]);



	$token =   $loginShiprocketDetails['token'];
	$shipmentId = $products->shipment_id;
	// dd($shipmentId);
	// $response =  Shiprocket::track($token)->throwShipmentId($shipmentId); 
	

// here it will show the trekking number 
    echo json_encode($products);
		
	}
	public function trackOrder(Request $request){
		
	$order_id = $request->order_id;
	
    $products= Order::getAllOrder($order_id);
	$response['products']=$products;
	$orderId = 99964461; //will be shiprocket order it
    $channelID = 121; //optional
    $email = config('services.shiprocket.email');
    $password = config('services.shiprocket.password'); 
	// echo env('SHIPROCKET_PASSWORD');
    $loginShiprocketDetails =  Shiprocket::login([
        'email' => $email, 
        'password' => $password
    ]);



	$token =   $loginShiprocketDetails['token'];
	$shipmentId = $products->shipment_id;
	// dd($shipmentId);
	$response =  Shiprocket::track($token)->throwShipmentId($shipmentId); 
	

// here it will show the trekking number 
    echo json_encode($response);
		
	}
    
}
