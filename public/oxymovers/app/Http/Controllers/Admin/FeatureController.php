<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\FeatureModel;

class FeatureController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
		$feature=FeatureModel::first();
		// dd($privacy);
		if($feature){
		return view('backend.module.feature.edit')->with('feature',$feature);
		}
		else{
			return view('backend.module.feature.index');
		}
		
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
		// dd($request);
		FeatureModel::create($request->all());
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
		$data=$request->all();
		$status=FeatureModel::find($id)->update($data);
		
		
		if($status){
            request()->session()->flash('success','Feature successfully Updated');
        }
        else{
            request()->session()->flash('error','Error while updating Feature');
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
		$feature=FeatureModel::findOrFail($id);
        $status=$feature->delete();
        
        if($status){
            request()->session()->flash('success',' successfully deleted');
        }
        else{
            request()->session()->flash('error','Error while deleting ');
        }
        return back();
    }
}
