<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $category=Category::get();
        // return $category;
        return view('backend.category.index')->with('categories',$category);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $parent_cats=Category::where('is_parent',1)->orderBy('title','ASC')->get();
        return view('backend.category.create')->with('parent_cats',$parent_cats);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // return $request->all();
        $this->validate($request,[
            'title'=>'string|required',
            'summary'=>'string|nullable',
            'photo'=>'nullable',
            'status'=>'required|in:active,inactive',
            'is_parent'=>'sometimes|in:1',
            'parent_id'=>'nullable|exists:categories,id',
            'photo'=>'dimensions:width=1920,height=200',
            'icon'=>'dimensions:width=150,height=150',
            'header_photo'=> 'dimensions:width=225,height=380',
			
           ],[
		        'photo.dimensions'=>'Photo Should be of Size 1920X200',
		        'icon.dimensions'=>'Icon Should be of Size 150X150',
                'header_photo.dimensions' => 'This Dimension should be 225X380',
		]);
		
        $data= $request->all();
		$data['summary']=urlencode($request->summary);       
        $slug=Str::slug($request->title);
        $count=Category::where('slug',$slug)->count();
        if($count>0){
            $slug=$slug.'-'.date('ymdis').'-'.rand(0,999);
        }
        $data['slug']=$slug;
        $data['is_parent']=$request->input('is_parent',0);
        // return $data;   
        $status=Category::create($data);
		
		if( $request->file('photo')!=null && !empty($request->file('photo'))){
            $name = str_replace(array_merge(
                array_map('chr', range(0, 31)),
                array('<', '>', ':', '"', '/', '\\', '|', '?', '*',' ')
            ), '-',$status->title);
            
                $imageExtension = $request->file('photo')->extension();
            
                $fileName = $name.'.'.$imageExtension;  
                
                $request->file('photo')->move(public_path('/images/category/'), $fileName);
                
                Category::find($status->id)->update(array('photo'=>$fileName));
            }
			
			
			if( $request->file('icon')!=null && !empty($request->file('icon'))){
            $name = str_replace(array_merge(
                array_map('chr', range(0, 31)),
                array('<', '>', ':', '"', '/', '\\', '|', '?', '*',' ')
            ), '-',$status->title);
            
                $imageExtension = $request->file('icon')->extension();
            
                $fileName = $name.'-icon.'.$imageExtension;  
                
                $request->file('icon')->move(public_path('/images/category/'), $fileName);
                
                Category::find($status->id)->update(array('icon'=>$fileName));
            }
            if( $request->file('header_photo')!=null && !empty($request->file('header_photo'))){
                $name = str_replace(array_merge(
                    array_map('chr', range(0, 31)),
                    array('<', '>', ':', '"', '/', '\\', '|', '?', '*',' ')
                ), '-',"ayurmedfit");
                
                    $imageExtension = $request->file('header_photo')->extension();
                
                    $fileName = $name.'-header_photo.'.$imageExtension;  
                    
                    $request->file('header_photo')->move(public_path('images/category/menu/'), $fileName);
                    
                    Category::find($status->id)->update(array('header_photo'=>$fileName));
                } 
        if($status){
            request()->session()->flash('success','Category successfully added');
        }
        else{
            request()->session()->flash('error','Error occurred, Please try again!');
        }
        return redirect()->route('admin.category.index');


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
        $parent_cats=Category::where('is_parent',1)->get();
        $category=Category::findOrFail($id);
       // dd($category);
        return view('backend.category.edit')->with('category',$category)->with('parent_cats',$parent_cats);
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
		//dd($request);
        $category=Category::findOrFail($id);
        $this->validate($request,[
            'title'=>'string|required',
            'summary'=>'string|nullable',
            'photo'=>'nullable',
            'status'=>'required|in:active,inactive',
            'is_parent'=>'sometimes|in:1',
		
            'parent_id'=>'nullable|exists:categories,id',
        'photo'=>'dimensions:width=1920,height=200',
        'icon'=>'dimensions:width=150,height=150',
        'header_photo'=> 'dimensions:width=225,height=380',
			
        ],[
		'photo.dimensions'=>'Photo Should be of Size 1920X200',
		'icon.dimensions'=>'Icon Should be of Size 150X150',
        'header_photo.dimensions' => 'This Dimension should be 225X380',
		]);
        $data= $request->all();
		$data['summary']=urlencode($request->summary);  
        $data['is_parent']=$request->input('is_parent',0);  
		$data['show']=$request->input('show',0);
        $data['show_home']=$request->input('show_home',0);
        $data['featured_home']=$request->input('featured_home',0);
		
		
        // return $data;
        $status=$category->fill($data)->save();
		
		if( $request->file('photo')!=null && !empty($request->file('photo'))){
            $name = str_replace(array_merge(
                array_map('chr', range(0, 31)),
                array('<', '>', ':', '"', '/', '\\', '|', '?', '*',' ')
            ), '-',$request->title);
            
                $imageExtension = $request->file('photo')->extension();
            
                $fileName = $name.'.'.$imageExtension;  
                
                $request->file('photo')->move(public_path('/images/category/'), $fileName);
                
                Category::find($id)->update(array('photo'=>$fileName));
            }
			if( $request->file('icon')!=null && !empty($request->file('icon'))){
            $name = str_replace(array_merge(
                array_map('chr', range(0, 31)),
                array('<', '>', ':', '"', '/', '\\', '|', '?', '*',' ')
            ), '-',$request->title);
            
                $imageExtension = $request->file('icon')->extension();
            
                $fileName = $name.'-icon.'.$imageExtension;  
                
                $request->file('icon')->move(public_path('/images/category/'), $fileName);
                
                Category::find($id)->update(array('icon'=>$fileName));
            }
            if( $request->file('header_photo')!=null && !empty($request->file('header_photo'))){
                $name = str_replace(array_merge(
                    array_map('chr', range(0, 31)),
                    array('<', '>', ':', '"', '/', '\\', '|', '?', '*',' ')
                ), '-',"ayurmedfit");
                
                    $imageExtension = $request->file('header_photo')->extension();
                
                    $fileName = $name.'-header_photo.'.$imageExtension;  
                    
                    $request->file('header_photo')->move(public_path('images/category/menu/'), $fileName);
                    
                    Category::find($id)->update(array('header_photo'=>$fileName));
                } 
			
			
        if($status){
            request()->session()->flash('success','Category successfully updated');
        }
        else{
            request()->session()->flash('error','Error occurred, Please try again!');
        }
        return redirect()->route('admin.category.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $category=Category::findOrFail($id);
        $child_cat_id=Category::where('parent_id',$id)->pluck('id');
        // return $child_cat_id;
        $status=$category->delete();
        
        if($status){
            if(count($child_cat_id)>0){
                Category::shiftChild($child_cat_id);
            }
            request()->session()->flash('success','Category successfully deleted');
        }
        else{
            request()->session()->flash('error','Error while deleting category');
        }
        return redirect()->route('admin.category.index');
    }

    public function getChildByParent(Request $request,$id){
        // return $request->all();
        $category=Category::findOrFail($request->id);
        $child_cat=Category::getChildByParentID($request->id);
        // return $child_cat;
        if(count($child_cat)<=0){
            return response()->json(['status'=>false,'msg'=>'','data'=>null]);
        }
        else{
            return response()->json(['status'=>true,'msg'=>'','data'=>$child_cat]);
        }
    }
}
