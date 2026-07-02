<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Brand;
use Illuminate\Support\Str;
class BrandController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $brand=Brand::orderBy('id','DESC')->paginate();
        return view('backend.brand.index')->with('brands',$brand);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('backend.brand.create');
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
			'image'=>'nullable|dimensions:width=150,height=150',
			'banner_image'=>'nullable|dimensions:width=1920,height=200',
        ],[
		'image.dimensions' => 'Photo Dimension should be 150X150',
		
		'banner_image.dimensions'=>'Photo Should be of Size 1920X200',
		]);
		// dd($request);
        $data=$request->except('image','banner_image');
        $data['show_home']=$request->input('show_header',0);
        $slug=Str::slug($request->title);
        $count=Brand::where('slug',$slug)->count();
        if($count>0){
            $slug=$slug.'-'.date('ymdis').'-'.rand(0,999);
        }
        $data['slug']=$slug;
        // return $data;
        $status=Brand::create($data);
		
		
		if( $request->file('image')!=null && !empty($request->file('image'))){
            $name = str_replace(array_merge(
                array_map('chr', range(0, 31)),
                array('<', '>', ':', '"', '/', '\\', '|', '?', '*',' ')
            ), '-',$status->title);
            
                $imageExtension = $request->file('image')->extension();
            
                $fileName = $name.'.'.$imageExtension;  
                
                $request->file('image')->move(public_path('/images/brand/').$status->id, $fileName);
                
                Brand::find($status->id)->update(array('image'=>$fileName));
            }
			if( $request->file('banner_image')!=null && !empty($request->file('banner_image'))){
            $name = str_replace(array_merge(
                array_map('chr', range(0, 31)),
                array('<', '>', ':', '"', '/', '\\', '|', '?', '*',' ')
            ), '-',$status->title);
            
                $imageExtension = $request->file('banner_image')->extension();
            
                $fileName = $name.'-banner.'.$imageExtension;  
                
                $request->file('banner_image')->move(public_path('/images/brand/').$status->id, $fileName);
                
                Brand::find($status->id)->update(array('banner_image'=>$fileName));
            }
			
			
        if($status){
            request()->session()->flash('success','Brand successfully created');
        }
        else{
            request()->session()->flash('error','Error, Please try again');
        }
        return redirect()->route('admin.brand.index');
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
        $brand=Brand::find($id);
        if(!$brand){
            request()->session()->flash('error','Brand not found');
        }
        return view('backend.brand.edit')->with('brand',$brand);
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
	
        $brand=Brand::find($id);
        $this->validate($request,[
            'title'=>'string|required',
        'image'=>'dimensions:width=150,height=150',
        'banner_image'=>'dimensions:width=1920,height=200',
		]
        ,[
		'image.dimensions' => 'Photo Dimension should be 150X150',
		'banner_image.dimensions' => 'Photo Dimension should be 1920X200',
		]);
        $data=$request->except('image');
        $data['show_home']=$request->input('show_home', 0);
		$status=$brand->fill($data)->save();
        
		if( $request->file('image')!=null && !empty($request->file('image'))){
            $name = str_replace(array_merge(
                array_map('chr', range(0, 31)),
                array('<', '>', ':', '"', '/', '\\', '|', '?', '*',' ')
            ), '-',$request->title);
            
                $imageExtension = $request->file('image')->extension();
            
                $fileName = $name.'.'.$imageExtension;  
                
                $request->file('image')->move(public_path('/images/brand/').$id, $fileName);
                
                Brand::find($id)->update(array('image'=>$fileName));
            }
			if( $request->file('banner_image')!=null && !empty($request->file('banner_image'))){
            $name = str_replace(array_merge(
                array_map('chr', range(0, 31)),
                array('<', '>', ':', '"', '/', '\\', '|', '?', '*',' ')
            ), '-',$request->title);
            
                $imageExtension = $request->file('banner_image')->extension();
            
                $fileName = $name.'-banner.'.$imageExtension;  
                
                $request->file('banner_image')->move(public_path('/images/brand/').$id, $fileName);
                
                Brand::find($id)->update(array('banner_image'=>$fileName));
            }
        
        if($status){
            request()->session()->flash('success','Brand successfully updated');
        }
        else{
            request()->session()->flash('error','Error, Please try again');
        }
        return redirect()->route('admin.brand.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $brand=Brand::find($id);
        if($brand){
            $status=$brand->delete();
            if($status){
                request()->session()->flash('success','Brand successfully deleted');
            }
            else{
                request()->session()->flash('error','Error, Please try again');
            }
            return redirect()->route('admin.brand.index');
        }
        else{
            request()->session()->flash('error','Brand not found');
            return redirect()->back();
        }
    }
}
