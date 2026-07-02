<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ServiceModel;

class ServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
		$services=ServiceModel::get();
		// dd($privacy);
		return view('backend.module.service.index')->with('services',$services);
        //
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
		
		'title'=>'required',
		'image'=>'nullable|dimensions:width=200,height=200',
		],[
		'image.dimensions'=>'Size Should be 200X200',
		]);
		$status=ServiceModel::create($request->except('image'));
		if( $request->file('image')!=null && !empty($request->file('image'))){
            $name = str_replace(array_merge(
                array_map('chr', range(0, 31)),
                array('<', '>', ':', '"', '/', '\\', '|', '?', '*',' ')
            ), '-',$status->title);
            
                $imageExtension = $request->file('image')->extension();
            
                $fileName = $name.$status->id.'.'.$imageExtension;  
                
                $request->file('image')->move(public_path('/images/service/'), $fileName);
                
                ServiceModel::find($status->id)->update(array('image'=>$fileName));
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
		$service=ServiceModel::findOrFail($id);
		 return view('backend.module.service.edit')->with('service',$service);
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
		
		'title'=>'required',
		'image'=>'nullable|dimensions:width=200,height=200',
		],[
		'image.dimensions'=>'Size Should be 200X200',
		]);
		$data=$request->except('image');
		$status=ServiceModel::find($id)->update($data);
		
		if( $request->file('image')!=null && !empty($request->file('image'))){
            $name = str_replace(array_merge(
                array_map('chr', range(0, 31)),
                array('<', '>', ':', '"', '/', '\\', '|', '?', '*',' ')
            ), '-',$request->title);
            
                $imageExtension = $request->file('image')->extension();
            
                $fileName = $name.$id.'.'.$imageExtension;  
                
                $request->file('image')->move(public_path('/images/service/'), $fileName);
                
                ServiceModel::find($id)->update(array('image'=>$fileName));
            }
		if($status){
            request()->session()->flash('success','Service successfully Updated');
        }
        else{
            request()->session()->flash('error','Error while updating Service');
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
		$service=ServiceModel::findOrFail($id);
        $status=$service->delete();
        
        if($status){
            request()->session()->flash('success','service successfully deleted');
        }
        else{
            request()->session()->flash('error','Error while deleting service');
        }
        return back();
    }
}
