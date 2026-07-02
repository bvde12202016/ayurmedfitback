<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Gallery;
use App\Models\SizeVariant;
use App\Models\Product;
use App\Models\Category;

class GalleryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($id)
    {
        //
		$product_id=$id;
		$gallery = Gallery::where('product_id',$id)->get();
    	return view('backend.gallery.index',compact('gallery'))->with('product_id',$product_id);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
		
		$this->validate($request, [
    		'title' => 'required',
            'image' => 'required|image|dimensions:width=600,height=600',
			
        ],[
		'image.dimensions' => 'Image Size should be 600X600',
		]);


        $input['image'] = time().'.'.$request->image->getClientOriginalExtension();
        $request->image->move(public_path('images/product/gallery'), $input['image']);


        $input['title'] = $request->title;
        $input['alt'] = $request->alt;
        $input['product_id'] = $request->product_id;
       
        Gallery::create($input);


    	return back()->with('tabName',"gallery")
    		->with('success','Image Uploaded successfully.');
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
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
		
		Gallery::find($id)->delete();
    	return back()
    		->with('success','Image removed successfully.');	
    }
}
