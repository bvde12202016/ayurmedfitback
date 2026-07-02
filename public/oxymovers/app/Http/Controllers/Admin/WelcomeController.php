<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\WelcomeModel;

class WelcomeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
		$welcome=WelcomeModel::first();
		// dd($privacy);
		if($welcome){
		return view('backend.module.welcome.edit')->with('welcome',$welcome);
		}
		else{
			return view('backend.module.welcome.index');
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
		$request->validate([
		
		'title'=>'required',
		'description_1'=>'string|max:60',
		'description_2'=>'string|max:60',
		'description_3'=>'string|max:60',
		'description_4'=>'string|max:60',
		'image'=>'nullable|dimensions:width=420,height=485',
		],[
		'image.dimensions'=>'Size Should be 420X485',
		]);
		
		$status=WelcomeModel::create($request->except('image'));
		
		if( $request->file('image')!=null && !empty($request->file('image'))){
            $name = str_replace(array_merge(
                array_map('chr', range(0, 31)),
                array('<', '>', ':', '"', '/', '\\', '|', '?', '*',' ')
            ), '-',$status->title);
            
                $imageExtension = $request->file('image')->extension();
            
                $fileName = $name.$status->id.'.'.$imageExtension;  
                
                $request->file('image')->move(public_path('/images/welcome/'), $fileName);
                
                WelcomeModel::find($status->id)->update(array('image'=>$fileName));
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
		'description_1'=>'string|max:60',
		'description_2'=>'string|max:60',
		'description_3'=>'string|max:60',
		'description_4'=>'string|max:60',
		'image'=>'nullable|dimensions:width=420,height=485',
		],[
		'image.dimensions'=>'Size Should be 420X485',
		]);
		
		
		$data=$request->all();
		$status=WelcomeModel::find($id)->update($data);
		if( $request->file('image')!=null && !empty($request->file('image'))){
            $name = str_replace(array_merge(
                array_map('chr', range(0, 31)),
                array('<', '>', ':', '"', '/', '\\', '|', '?', '*',' ')
            ), '-',$request->title);
            
                $imageExtension = $request->file('image')->extension();
            
                $fileName = $name.$id.'.'.$imageExtension;  
                
                $request->file('image')->move(public_path('/images/welcome/'), $fileName);
                
                WelcomeModel::find($id)->update(array('image'=>$fileName));
            }
		
		if($status){
            request()->session()->flash('success','successfully Updated');
        }
        else{
            request()->session()->flash('error','Error while updating');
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
		$welcome=WelcomeModel::findOrFail($id);
        $status=$welcome->delete();
        
        if($status){
            request()->session()->flash('success',' successfully deleted');
        }
        else{
            request()->session()->flash('error','Error while deleting ');
        }
        return back();
    }
}
