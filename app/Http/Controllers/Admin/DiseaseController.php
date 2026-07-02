<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Disease;

class DiseaseController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
		$diseases=Disease::orderBy('id','DESC')->get();
        return view('backend.disease.index')->with('diseases',$diseases);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
		return view('backend.disease.create');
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
		
		$this->validate($request,[
            'title'=>'string|required',
            
        ]);
        $data=$request->except('image');
        $data['show_home']=$request->input('show_home', 0);
        $status=Disease::create($data);
        if( $request->file('image')!=null && !empty($request->file('image'))){
            $name = str_replace(array_merge(
                array_map('chr', range(0, 31)),
                array('<', '>', ':', '"', '/', '\\', '|', '?', '*',' ')
            ), '-',$status->title);
            
                $imageExtension = $request->file('image')->extension();
            
                $fileName = $name.'.'.$imageExtension;  
                
                $request->file('image')->move(public_path('/images/disease/').$status->id, $fileName);
                
                Disease::find($status->id)->update(array('image'=>$fileName));
            }
        if($status){
            request()->session()->flash('success','Successfully added');
        }
        else{
            request()->session()->flash('error','Please try again!!');
        }
        return redirect()->route('admin.disease.index');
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
		 $disease=Disease::find($id);
        if($disease){
            return view('backend.disease.edit')->with('disease',$disease);
        }
        else{
            return view('backend.disease.index')->with('error','Please try again!!');
        }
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
		$disease=Disease::find($id);
        $this->validate($request,[
            'title'=>'string|required',
            
        ]);
        $data=$request->except('image');
        $data['show_home']=$request->input('show_home', 0);
        
        $status=$disease->fill($data)->save();
		
        if( $request->file('image')!=null && !empty($request->file('image'))){
            $name = str_replace(array_merge(
                array_map('chr', range(0, 31)),
                array('<', '>', ':', '"', '/', '\\', '|', '?', '*',' ')
            ), '-',$request->title);
            
                $imageExtension = $request->file('image')->extension();
            
                $fileName = $name.'.'.$imageExtension;  
                
                $request->file('image')->move(public_path('/images/disease/').$id, $fileName);
                
                Disease::find($id)->update(array('image'=>$fileName));
            }
        if($status){
            request()->session()->flash('success','Successfully updated');
        }
        else{
            request()->session()->flash('error','Please try again!!');
        }
        return redirect()->route('admin.disease.index');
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
		
		 $disease=Disease::find($id);
        if($disease){
            $status=$disease->delete();
            if($status){
                request()->session()->flash('success','successfully deleted');
            }
            else{
                request()->session()->flash('error','Error, Please try again');
            }
            return redirect()->route('admin.disease.index');
        }
        else{
            request()->session()->flash('error','Not found');
            return redirect()->back();
        }
    }
}
