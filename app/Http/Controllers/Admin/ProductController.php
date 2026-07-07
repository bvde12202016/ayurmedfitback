<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Gallery;
use App\Models\Disease;
use App\Models\Brand;
use App\Models\ProductDisease;

use App\Models\SizeVariant;
use Exception;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
		
		
    	
        $products=Product::get();
        // return $products;
        return view('backend.product.index')->with('products',$products);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $brand=Brand::get();
        $category=Category::where('is_parent',1)->get();
        $disease=Disease::get();
        // return $category;
        return view('backend.product.create')->with('categories',$category)->with('brands',$brand)->with('diseases',$disease);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
		
  
        $this->validate($request,[
            'title'=>'string|required',
			'stock'=>"required|numeric",
            'cat_id'=>'required|exists:categories,id',
            'child_cat_id'=>'nullable|exists:categories,id',
            'is_featured'=>'sometimes|in:1',
            'status'=>'required|in:active,inactive',
			'brand_id'=>'nullable|exists:brands,id',
            'weight'=>'required|numeric',
            'price'=>'required|numeric',
            'discount'=>'nullable|numeric',
            'photo'=>'dimensions:width=600,height=600',
			
        ],[
		'photo.dimensions'=>'Photo Should be of Size 600X600',
		]);
		
      
		$diseases=$request->input('disease');
        
	
		$data=$request->except('photo');
		$data['summary']=urlencode($request->summary);
		$data['description']=urlencode($request->description);
		$data['specification']=urlencode($request->specification);
		
        
        $slug=Str::slug($request->title);
        $count=Product::where('slug',$slug)->count();
        if($count>0){
            $slug=$slug.'-'.date('ymdis').'-'.rand(0,999);
        }
        $data['slug']=$slug;
        $data['is_featured']=$request->input('is_featured',0);
       
        // return $size;
        // return $data;
        $status=Product::create($data);
		 // $status=Product::find($status->id)->update(array('trending_photo'=>"jhzvg"));
		// dd();
		
		if( $request->file('photo')!=null && !empty($request->file('photo'))){
            $name = str_replace(array_merge(
                array_map('chr', range(0, 31)),
                array('<', '>', ':', '"', '/', '\\', '|', '?', '*',' ')
            ), '-',$status->title);
            
                $imageExtension = $request->file('photo')->extension();
            
                $fileName = $name.'.'.$imageExtension;  
                
                $request->file('photo')->move(public_path('/images/product/').$status->id, $fileName);
                
                Product::find($status->id)->update(array('photo'=>$fileName));
            }

            if($diseases){
           
                foreach($diseases as $disease){
                    ProductDisease::create([
                    'product_id'=>$status->id,
                    'disease_id'=>$disease,
                    ]);
                }
                }
			
			
			
			
			
        if($status){
            request()->session()->flash('success','Product Successfully added');
        }
        else{
            request()->session()->flash('error','Please try again!!');
        }
        return redirect()->route('admin.product.index');

    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
		$brand=Brand::get();
        $product_id=$id;
		$disease=Disease::get();
		$raw_product_disease=ProductDisease::where('product_id',$product_id)->get('disease_id')->toArray();
		$product_disease=array();
		foreach($raw_product_disease as $key=>$data){
			$product_disease[$key]=$data['disease_id'];
		}
		foreach($disease as $data){
			
			if(in_array($data->id,$product_disease)){
				$data['status']=1;
			}
			else{
				$data['status']=0;
			}
			
		}
		$gallery = Gallery::where('product_id',$id)->get();
    	// return view('backend.gallery.index',compact('gallery'))->with('product_id',$product_id);
		$sizes = SizeVariant::where('product_id',$id)->get();
    	$product=Product::findOrFail($id);
        $category=Category::where('is_parent',1)->get();
        $items=Product::where('id',$id)->get();
		// dd(rawurlencode ($product['description']));
        // return $items;
        return view('backend.product.edit')->with('product',$product)->with('gallery',$gallery)
                    
                    ->with('categories',$category)->with(['items'=>$items])->with('product_id',$product_id)->with('tabName',"edit")->with('sizes',$sizes)->with('brands',$brand)->with('diseases',$disease)->with('product_disease',$product_disease);
					
					
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
		 // dd($request->all());
        $product=Product::findOrFail($id);
        $this->validate($request,[
            'title'=>'string|required',
           
            'stock'=>"required|numeric",
            'cat_id'=>'required|exists:categories,id',
          'is_featured'=>'sometimes|in:1',
            'brand_id'=>'nullable|exists:brands,id',
            'status'=>'required|in:active,inactive',
            'weight'=>'required|numeric',
            
            'price'=>'required|numeric',
            'discount'=>'nullable|numeric',
        'photo'=>'dimensions:width=600,height=600',
			
        ],[
		'photo.dimensions'=>'Photo Should be of Size 600X600',
		]);
		$diseases=$request->input('disease');
		
		ProductDisease::where('product_id',$id)->delete();
		if($diseases){
		foreach($diseases as $disease){
			
			ProductDisease::create([
			'product_id'=>$id,
			'disease_id'=>$disease,
			]);
		}
		}
        $data=$request->except('photo');
		
		
	
		$data['specification']=urlencode($request->specification); 
		
        $data['is_featured']=$request->input('is_featured',0);
		
        $data['summary']=urlencode($request->summary);
		$data['description']=urlencode($request->description);
        // return $data;
        $status=$product->fill($data)->save();
		
		if( $request->file('photo')!=null && !empty($request->file('photo'))){
            $name = str_replace(array_merge(
                array_map('chr', range(0, 31)),
                array('<', '>', ':', '"', '/', '\\', '|', '?', '*',' ')
            ), '-',$request->title);
            
                $imageExtension = $request->file('photo')->extension();
            
                $fileName = $name.'.'.$imageExtension;  
                
                $request->file('photo')->move(public_path('/images/product/').$id, $fileName);
                
                Product::find($id)->update(array('photo'=>$fileName));
            }
			
			if( $request->file('trending_photo')!=null && !empty($request->file('trending_photo'))){
            $name = str_replace(array_merge(
                array_map('chr', range(0, 31)),
                array('<', '>', ':', '"', '/', '\\', '|', '?', '*',' ')
            ), '-',$request->title);
            
                $imageExtension = $request->file('trending_photo')->extension();
            
                $fileName = $name.'-trending.'.$imageExtension;  
                
                $request->file('trending_photo')->move(public_path('/images/product/').$id, $fileName);
                
                Product::find($id)->update(array('trending_photo'=>$fileName));
            }
			
			if( $request->file('playground_photo')!=null && !empty($request->file('playground_photo'))){
            $name = str_replace(array_merge(
                array_map('chr', range(0, 31)),
                array('<', '>', ':', '"', '/', '\\', '|', '?', '*',' ')
            ), '-',$request->title);
            
                $imageExtension = $request->file('playground_photo')->extension();
            
                $fileName = $name.'-playground.'.$imageExtension;  
                
                $request->file('playground_photo')->move(public_path('/images/product/').$id, $fileName);
				
               
               Product::find($id)->update(array('playground_photo'=>$fileName));
				
				
            }
			
        if($status){
            request()->session()->flash('success','Product Successfully updated');
        }
        else{
            request()->session()->flash('error','Please try again!!');
        }
        return redirect()->route('admin.product.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $product=Product::findOrFail($id);
        $status=$product->delete();
        
        if($status){
            request()->session()->flash('success','Product successfully deleted');
        }
        else{
            request()->session()->flash('error','Error while deleting product');
        }
        return redirect()->route('admin.product.index');
    }
	public function new_arrival($id)
    {
        $product=Product::findOrFail($id);
        $status=$product->new_arrival;
        
        if($status){
			Product::findOrFail($id)->update(['new_arrival'=>0]);
           // $product->new_arrival=false;
        }
        else{
			Product::findOrFail($id)->update(['new_arrival'=>1]);
           // $product->new_arrival=true;
        }
		
        return back();
    }
	public function getdetails(Request $request){
		$product_id = $request->product_id;
		$product = Product::find($product_id);
		return response()->json($product);
	}

    public function upload_products(){

        return view('backend.product.upload.file');

    }

    public function process_upload_csv(Request $request){



        if(isset($request->product_file)){
            $content = $request->file('product_file')->get();

            $csv = array_map('str_getcsv', file($request->file('product_file'))); 
         if(count($csv)>0){

            if($csv[0][0]=='title'){
            $csv_header=$csv[0];
               unset($csv[0]);
               
               try{
               foreach($csv as $row){

                $slug=Str::slug($row[0]);
        $count=Product::where('slug',$slug)->count();
        if($count>0){
            $slug=$slug.'-'.date('ymdis').'-'.rand(0,999);
        }


                Product::create(

                    array(
                        $csv_header[0]=>$row[0],
                        $csv_header[1]=>$row[1],
                        $csv_header[2]=>$row[2],
                        $csv_header[3]=>$row[3],
                        $csv_header[4]=>$row[4],
                        $csv_header[5]=>$row[5],
                        $csv_header[6]=>$row[6],
                        $csv_header[7]=>$row[7],
                        'slug'=> $slug
                    )
                );
               }
            }catch(Exception $e){

               echo implode(" - ",$row);
               echo "<br>Products inserted before this row!<br> Remove all previous rows from you csv when you try next time<br>"; 
               echo implode(" ",$e->errorInfo); 

            }

            }

         }else{

            echo "0 product(0) importat or data is not accurate";
         }
        }
        

    }
}
