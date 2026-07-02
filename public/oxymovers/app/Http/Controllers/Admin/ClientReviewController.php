<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ClientReviewModel;

class ClientReviewController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
		$reviews=ClientReviewModel::get();
		// dd($privacy);
		return view('backend.module.client_review.index')->with('reviews',$reviews);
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
		$request->validate([
		'description'=>'required|max:130',
		'name'=>'required',
		'image'=>'nullable|dimensions:width=200,height=244',
		],[
		'image.dimensions'=>'Size Should be 200X244',
		]);
		$status=ClientReviewModel::create($request->except('image'));
		
		
		if( $request->file('image')!=null && !empty($request->file('image'))){
            $name = str_replace(array_merge(
                array_map('chr', range(0, 31)),
                array('<', '>', ':', '"', '/', '\\', '|', '?', '*',' ')
            ), '-',$status->name);
            
                $imageExtension = $request->file('image')->extension();
            
                $fileName = $name.$status->id.'.'.$imageExtension;  
                
                $request->file('image')->move(public_path('/images/review/'), $fileName);
                
                ClientReviewModel::find($status->id)->update(array('image'=>$fileName));
            }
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
		$review=ClientReviewModel::findOrFail($id);
		 return view('backend.module.client_review.edit')->with('review',$review);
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
		$request->validate([
		'description'=>'required|max:130',
		'name'=>'required',
		'image'=>'nullable|dimensions:width=200,height=244',
		],[
		'image.dimensions'=>'Size Should be 200X244',
		]);
		$data=$request->except('image');
		$status=ClientReviewModel::find($id)->update($data);
		
		if( $request->file('image')!=null && !empty($request->file('image'))){
            $name = str_replace(array_merge(
                array_map('chr', range(0, 31)),
                array('<', '>', ':', '"', '/', '\\', '|', '?', '*',' ')
            ), '-',$request->name);
            
                $imageExtension = $request->file('image')->extension();
            
                $fileName = $name.$id.'.'.$imageExtension;  
                
                $request->file('image')->move(public_path('/images/review/'), $fileName);
                
                ClientReviewModel::find($id)->update(array('image'=>$fileName));
            }
		
		if($status){
            request()->session()->flash('success','Reviews successfully Updated');
        }
        else{
            request()->session()->flash('error','Error while updating Reviews');
        }
		return back();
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
		$review=ClientReviewModel::findOrFail($id);
        $status=$review->delete();
        
        if($status){
            request()->session()->flash('success','review successfully deleted');
        }
        else{
            request()->session()->flash('error','Error while deleting review');
        }
        return back();
    }
}
