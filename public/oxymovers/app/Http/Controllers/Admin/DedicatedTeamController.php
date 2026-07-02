<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DedicatedTeamModel;

class DedicatedTeamController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
		$team=DedicatedTeamModel::get();
		// dd($privacy);
		return view('backend.module.dedicated_team.index')->with('team',$team);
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
		
		'name'=>'required',
		'position'=>'required',
		'image'=>'nullable|dimensions:width=263',
		
		
		],[
		'image.dimensions'=>'Width Should be 263',
		]);
		$status=DedicatedTeamModel::create($request->except('image'));
		
		
		// ServiceModel::create($request->except('image'));
		if( $request->file('image')!=null && !empty($request->file('image'))){
            $name = str_replace(array_merge(
                array_map('chr', range(0, 31)),
                array('<', '>', ':', '"', '/', '\\', '|', '?', '*',' ')
            ), '-',$status->name);
            
                $imageExtension = $request->file('image')->extension();
            
                $fileName = $name.$status->id.'.'.$imageExtension;  
                
                $request->file('image')->move(public_path('/images/dedicated/'), $fileName);
                
                DedicatedTeamModel::find($status->id)->update(array('image'=>$fileName));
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
		$employee=DedicatedTeamModel::findOrFail($id);
		 return view('backend.module.dedicated_team.edit')->with('employee',$employee);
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
		$request->validate([
		'name'=>'required',
		'position'=>'required',
		'image'=>'nullable|dimensions:width=263',
		],[
		'image.dimensions'=>'Width Should be 263',
		]);
		$data=$request->except('image');
		$status=DedicatedTeamModel::find($id)->update($data);
		
		if( $request->file('image')!=null && !empty($request->file('image'))){
            $name = str_replace(array_merge(
                array_map('chr', range(0, 31)),
                array('<', '>', ':', '"', '/', '\\', '|', '?', '*',' ')
            ), '-',$request->name);
            
                $imageExtension = $request->file('image')->extension();
            
                $fileName = $name.$id.'.'.$imageExtension;  
                
                $request->file('image')->move(public_path('/images/dedicated/'), $fileName);
                
                DedicatedTeamModel::find($id)->update(array('image'=>$fileName));
            }
		
		if($status){
            request()->session()->flash('success','Team successfully Updated');
        }
        else{
            request()->session()->flash('error','Error while updating Team');
        }
		return back();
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
		$team=DedicatedTeamModel::findOrFail($id);
        $status=$team->delete();
        
        if($status){
            request()->session()->flash('success','team successfully deleted');
        }
        else{
            request()->session()->flash('error','Error while deleting team');
        }
        return back();
    }
}
