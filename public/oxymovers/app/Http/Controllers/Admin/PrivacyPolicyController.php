<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PrivacyPolicyModel;

class PrivacyPolicyController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
		$privacy=PrivacyPolicyModel::get();
		// dd($privacy);
		return view('backend.module.privacy_policy.index')->with('privacy',$privacy);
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
		$data['description']=urlencode($request->description);
		PrivacyPolicyModel::create($data);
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
		$policy=PrivacyPolicyModel::findOrFail($id);
		 return view('backend.module.privacy_policy.edit')->with('policy',$policy);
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
		$data['description']=urlencode($request->description);
		$data['id']=$id;
		
		$status=PrivacyPolicyModel::find($id)->update($data);
		
		
		if($status){
            request()->session()->flash('success','policy successfully Updated');
        }
        else{
            request()->session()->flash('error','Error while updating policy');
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
		
		$policy=PrivacyPolicyModel::findOrFail($id);
        $status=$policy->delete();
        
        if($status){
            request()->session()->flash('success','policy successfully deleted');
        }
        else{
            request()->session()->flash('error','Error while deleting policy');
        }
        return back();
        
    }
}
