<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Settings;
use App\Models\Subscribe;
use App\Models\Wishlist;
use App\User;
use App\Rules\MatchOldPassword;
use Hash;
use Carbon\Carbon;
use Spatie\Activitylog\Models\Activity;
class AdminController extends Controller
{
    public function index(){
        $data = User::select(\DB::raw("COUNT(*) as count"), \DB::raw("DAYNAME(created_at) as day_name"), \DB::raw("DAY(created_at) as day"))
        ->where('created_at', '>', Carbon::today()->subDay(6))
        ->groupBy('day_name','day')
        ->orderBy('day')
        ->get();
     $array[] = ['Name', 'Number'];
     foreach($data as $key => $value)
     {
       $array[++$key] = [$value->day_name, $value->count];
     }
    //  return $data;
     return view('backend.index')->with('users', json_encode($array));
    }

    public function profile(){
        $profile=Auth()->user();
        // return $profile;
        return view('backend.users.profile')->with('profile',$profile);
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

    public function settings(){
        $data=Settings::first();
	
        return view('backend.setting')->with('data',$data);
    }

    public function settingsUpdate(Request $request){
		// dd($request);
        // return $request->all();
         $this->validate($request, [
             'photo_1' => 'dimensions:width=350,height=200',
             'photo_2' => 'dimensions:width=350,height=200',
             'photo_3' => 'dimensions:width=350,height=200',
             'photo_4' => 'dimensions:width=600,height=300',
			 'banner_1' => 'dimensions:width=1920,height=500',
			 'banner_2' => 'dimensions:width=600,height=300',
			 'logo' => 'dimensions:width=300,height=100',
			 'bottom_logo' => 'dimensions:width=100,height=100',
			 'brand_image' => 'dimensions:width=225,height=380',
			 'health_image' => 'dimensions:width=225,height=380',
        ],[
		'photo_1.dimensions' => 'Photo Dimension should be 350X200',
		'photo_2.dimensions' => 'Photo Dimension should be 350X200',
		'photo_3.dimensions' => 'Photo Dimension should be 350X200',
		'photo_4.dimensions' => 'Photo Dimension should be 600X300',
		'banner_1.dimensions' => 'Photo Dimension should be 1920X500',
		'banner_2.dimensions' => 'Photo Dimension should be 600X300',
		'logo.dimensions' => 'Logo Dimension should be 300X100',
		'bottom_logo.dimensions' => 'This Dimension should be 100X100',
		'brand_image.dimensions' => 'This Dimension should be 225X380',
		'health_image.dimensions' => 'This Dimension should be 225X380',
		]);
		// dd($request->file('brand_image'));
        $data=$request->except(['logo','bottom_logo','photo','photo_1','photo_2','photo_3','photo_4','banner_1','banner_2', 'brand_image', 'health_image']);
		// dd($data);
        // return $data;
        $settings=Settings::first();
        // return $settings;
		
        $status=$settings->fill($data)->save();
		// dd($request->file('logo'));
		
		$env_update = $this->changeEnv([
            'GOOGLE_CLIENT_ID'   => $request->google_client_id,
            'GOOGLE_CLIENT_SECRET'   => $request->google_client_secret,
            'GOOGLE_REDIRECT'   => $request->google_redirect,
         ]);
		 if( $request->file('brand_image')!=null && !empty($request->file('brand_image'))){
            $name = str_replace(array_merge(
                array_map('chr', range(0, 31)),
                array('<', '>', ':', '"', '/', '\\', '|', '?', '*',' ')
            ), '-',"ayurmedfit");
            
                $imageExtension = $request->file('brand_image')->extension();
            
                $fileName = $name.'-brand_image.'.$imageExtension;  
                
                $request->file('brand_image')->move(public_path('images/settings/'), $fileName);
                
                Settings::find(1)->update(array('brand_image'=>$fileName));
            } 
			if( $request->file('health_image')!=null && !empty($request->file('health_image'))){
            $name = str_replace(array_merge(
                array_map('chr', range(0, 31)),
                array('<', '>', ':', '"', '/', '\\', '|', '?', '*',' ')
            ), '-',"ayurmedfit");
            
                $imageExtension = $request->file('health_image')->extension();
            
                $fileName = $name.'-health_image.'.$imageExtension;  
                
                $request->file('health_image')->move(public_path('images/settings/'), $fileName);
                
                Settings::find(1)->update(array('health_image'=>$fileName));
            }


			if( $request->file('photo')!=null && !empty($request->file('photo'))){
            $name = str_replace(array_merge(
                array_map('chr', range(0, 31)),
                array('<', '>', ':', '"', '/', '\\', '|', '?', '*',' ')
            ), '-',"ayurmedfit");
            
                $imageExtension = $request->file('photo')->extension();
            
                $fileName = $name.'.'.$imageExtension;  
                
                $request->file('photo')->move(public_path('images/settings/'), $fileName);
                
                Settings::find(1)->update(array('photo'=>$fileName));
            }
			
			if( $request->file('logo')!=null && !empty($request->file('logo'))){
            $name = str_replace(array_merge(
                array_map('chr', range(0, 31)),
                array('<', '>', ':', '"', '/', '\\', '|', '?', '*',' ')
            ), '-',"ayurmedfit");
            
                $imageExtension = $request->file('logo')->extension();
            
                $fileName = $name.'-logo.'.$imageExtension;  
               
                $request->file('logo')->move(public_path('images/settings/'), $fileName);
                
                Settings::find(1)->update(array('logo'=>$fileName));
            }
			if( $request->file('bottom_logo')!=null && !empty($request->file('bottom_logo'))){
            $name = str_replace(array_merge(
                array_map('chr', range(0, 31)),
                array('<', '>', ':', '"', '/', '\\', '|', '?', '*',' ')
            ), '-',"ayurmedfit");
            
                $imageExtension = $request->file('bottom_logo')->extension();
            
                $fileName = $name.'-bottom-logo.'.$imageExtension;  
               
                $request->file('bottom_logo')->move(public_path('images/settings/'), $fileName);
                
                Settings::find(1)->update(array('bottom_logo'=>$fileName));
            }
			
			if( $request->file('photo_1')!=null && !empty($request->file('photo_1'))){
            $name = str_replace(array_merge(
                array_map('chr', range(0, 31)),
                array('<', '>', ':', '"', '/', '\\', '|', '?', '*',' ')
            ), '-',"ayurmedfit");
            
                $imageExtension = $request->file('photo_1')->extension();
            
                $fileName = $name.'-photo_1.'.$imageExtension;  
               
                $request->file('photo_1')->move(public_path('images/settings/'), $fileName);
                
                Settings::find(1)->update(array('photo_1'=>$fileName));
            }
			
			if( $request->file('photo_2')!=null && !empty($request->file('photo_2'))){
            $name = str_replace(array_merge(
                array_map('chr', range(0, 31)),
                array('<', '>', ':', '"', '/', '\\', '|', '?', '*',' ')
            ), '-',"ayurmedfit");
            
                $imageExtension = $request->file('photo_2')->extension();
            
                $fileName = $name.'-photo_2.'.$imageExtension;  
               
                $request->file('photo_2')->move(public_path('images/settings/'), $fileName);
                
                Settings::find(1)->update(array('photo_2'=>$fileName));
            }
			
			
			if( $request->file('photo_3')!=null && !empty($request->file('photo_3'))){
            $name = str_replace(array_merge(
                array_map('chr', range(0, 31)),
                array('<', '>', ':', '"', '/', '\\', '|', '?', '*',' ')
            ), '-',"ayurmedfit");
            
                $imageExtension = $request->file('photo_3')->extension();
            
                $fileName = $name.'-photo_3.'.$imageExtension;  
               
                $request->file('photo_3')->move(public_path('images/settings/'), $fileName);
                
                Settings::find(1)->update(array('photo_3'=>$fileName));
            }
			
			if( $request->file('photo_4')!=null && !empty($request->file('photo_4'))){
            $name = str_replace(array_merge(
                array_map('chr', range(0, 31)),
                array('<', '>', ':', '"', '/', '\\', '|', '?', '*',' ')
            ), '-',"ayurmedfit");
            
                $imageExtension = $request->file('photo_4')->extension();
            
                $fileName = $name.'-photo_4.'.$imageExtension;  
               
                $request->file('photo_4')->move(public_path('images/settings/'), $fileName);
                
                Settings::find(1)->update(array('photo_4'=>$fileName));
            }
			if( $request->file('banner_1')!=null && !empty($request->file('banner_1'))){
            $name = str_replace(array_merge(
                array_map('chr', range(0, 31)),
                array('<', '>', ':', '"', '/', '\\', '|', '?', '*',' ')
            ), '-',"ayurmedfit");
            
                $imageExtension = $request->file('banner_1')->extension();
            
                $fileName = $name.'-banner_1.'.$imageExtension;  
               
                $request->file('banner_1')->move(public_path('images/settings/'), $fileName);
                
                Settings::find(1)->update(array('banner_1'=>$fileName));
            }
			if( $request->file('banner_2')!=null && !empty($request->file('banner_2'))){
            $name = str_replace(array_merge(
                array_map('chr', range(0, 31)),
                array('<', '>', ':', '"', '/', '\\', '|', '?', '*',' ')
            ), '-',"ayurmedfit");
            
                $imageExtension = $request->file('banner_2')->extension();
            
                $fileName = $name.'-banner_2.'.$imageExtension;  
               
                $request->file('banner_2')->move(public_path('images/settings/'), $fileName);
                
                Settings::find(1)->update(array('banner_2'=>$fileName));
            }
		
		
		
        if($status){
            request()->session()->flash('success','Setting successfully updated');
        }
        else{
            request()->session()->flash('error','Please try again');
        }
        return redirect()->route('admin.index');
    }

    public function changePassword(){
        return view('backend.layouts.changePassword');
    }
    public function changPasswordStore(Request $request)
    {
        $request->validate([
            'current_password' => ['required', new MatchOldPassword],
            'new_password' => ['required'],
            'new_confirm_password' => ['same:new_password'],
        ]);
   
        User::find(auth()->user()->id)->update(['password'=> Hash::make($request->new_password)]);
   
        return redirect()->route('admin.index')->with('success','Password successfully changed');
    }

    // Pie chart
    public function userPieChart(Request $request){
        // dd($request->all());
        $data = User::select(\DB::raw("COUNT(*) as count"), \DB::raw("DAYNAME(created_at) as day_name"), \DB::raw("DAY(created_at) as day"))
        ->where('created_at', '>', Carbon::today()->subDay(6))
        ->groupBy('day_name','day')
        ->orderBy('day')
        ->get();
     $array[] = ['Name', 'Number'];
     foreach($data as $key => $value)
     {
       $array[++$key] = [$value->day_name, $value->count];
     }
    //  return $data;
     return view('backend.index')->with('course', json_encode($array));
    }
	
	
	 public function subscribe(){
		 $subscribes=Subscribe::orderBy('id','DESC')->paginate(10);
        return view('backend.subscribe')->with('subscribes',$subscribes);
    }
	public function wishlist(){
		 $wishlists=Wishlist::orderBy('id','DESC')->paginate(10);
        return view('backend.wishlist')->with('wishlists',$wishlists);
    }
	
	public function photo1(){
		 $setting=Settings::first()->update(['photo_1'=>NULL]);
        return back();
    }
	public function photo2(){
		 $setting=Settings::first()->update(['photo_2'=>NULL]);
        return back();
    }
	public function photo3(){
		 $setting=Settings::first()->update(['photo_3'=>NULL]);
        return back();
    }
	public function photo4(){
		 $setting=Settings::first()->update(['photo_4'=>NULL]);
        return back();
    }
	public function banner1(){
		 $setting=Settings::first()->update(['banner_1'=>NULL]);
        return back();
    }
	public function banner2(){
		 $setting=Settings::first()->update(['banner_2'=>NULL]);
        return back();
    }
	public function logo(){
		 $setting=Settings::first()->update(['logo'=>NULL]);
        return back();
    }
	public function photo(){
		 $setting=Settings::first()->update(['photo'=>NULL]);
        return back();
    }
	
	protected function changeEnv($data = array()){
        if(count($data) > 0){

            // Read .env-file
            $env = file_get_contents(base_path() . '/.env');

            // Split string on every " " and write into array
            $env = preg_split('/\s+/', $env);;

            // Loop through given data
            foreach((array)$data as $key => $value){

                // Loop through .env-data
                foreach($env as $env_key => $env_value){

                    // Turn the value into an array and stop after the first split
                    // So it's not possible to split e.g. the App-Key by accident
                    $entry = explode("=", $env_value, 2);

                    // Check, if new key fits the actual .env-key
                    if($entry[0] == $key){
                        // If yes, overwrite it with the new one
                        $env[$env_key] = $key . "=" . $value;
                    } else {
                        // If not, keep the old one
                        $env[$env_key] = $env_value;
                    }
                }
            }

            // Turn the array back to an String
            $env = implode("\n", $env);

            // And overwrite the .env with the new data
            file_put_contents(base_path() . '/.env', $env);
            
            return true;
        } else {
            return false;
        }
    }

	
	public function import(Request $request){
		dd($request->file('excel')->originalName);
	}

    // public function activity(){
    //     return Activity::all();
    //     $activity= Activity::all();
    //     return view('backend.layouts.activity')->with('activities',$activity);
    // }
    public function export(Request $request)
    {
$from=$request->from." 00:00:00";

        // $orders=Order::orderBy('id','DESC')->get()->toArray();
       $orders=Subscribe::whereBetween('created_at', [$request->from." 00:00:00", $request->to." 23:59:59"])->select('id','email')->get()->toArray();

$this->array_to_csv_download($orders);
    }


function array_to_csv_download($array, $filename = "subscribe.csv", $delimiter=",") {
    // open raw memory as file so no temp files needed, you might run out of memory though
    $f = fopen('php://memory', 'w');
    // loop over the input array

// dd($array);
$fields = array( 'id','email');
fputcsv($f, $fields, $delimiter);
    foreach ($array as $line) {
     
    //    $state=Shipping::find($line['state']);
    //     $line['state']=$state['type'];
     
       fputcsv($f, $line, $delimiter);
    //     $products=Order::getAllOrder($line['id']);
       
    //       foreach($products->cart_info as $key=>$cart){
    //            //dd($cart);
    //            $product['1']="";
    //             $product['2']="";
    //              $product['3']="";
    //            $product['product']="product".($key+1);
    //             $product['title']="title  ".Product::where('id',$cart->product_id)->first()['title'];
    //            $product['price']="price : Rs ".$cart->price;
    //            $product['quantity']="quantity ".$cart->quantity;
               
    //            $color=ColorVariant::find($cart['color']);
    //            if($color)
    //             $product['color']="color ".$color['color_name'];
             
             
            //   fputcsv($f, $fields, $delimiter);
          }
    
    // reset the file pointer to the start of the file
    fseek($f, 0);
    // tell the browser it's going to be a csv file
    header('Content-Type: application/csv');
    // tell the browser we want to save it instead of displaying it
    header('Content-Disposition: attachment; filename="'.$filename.'";');
    // make php send the generated csv lines to the browser
    fpassthru($f);
}

  
}
