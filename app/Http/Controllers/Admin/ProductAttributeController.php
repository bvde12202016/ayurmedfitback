<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProductAttribute;

class ProductAttributeController extends Controller
{
    
    public function index($id)
    {
		// dd($id);
		$attributes = ProductAttribute::where('product_id',$id)->get();
		$product_id=$id;
		 return view('backend.product.attribute.index')->with('attributes',$attributes)->with('product_id',$product_id);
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
		$data=$request->all();
		$data['value']=urlencode($request->value);
		ProductAttribute::create($data);
		return back();
		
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
        //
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
		$attribute=ProductAttribute::findOrFail($id);
        $status=$attribute->delete();
        
        if($status){
            request()->session()->flash('success','attribute successfully deleted');
        }
        else{
            request()->session()->flash('error','Error while deleting attribute');
        }
        return back();
    }
}
