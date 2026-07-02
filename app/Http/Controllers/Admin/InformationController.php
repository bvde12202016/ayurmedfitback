<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Information;

class InformationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
   public function index()
    {
        $informations=Information::get();
       
        return view('backend.information.index')->with('informations',$informations);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
		 
        return view('backend.information.create');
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
			'description'=>'string|nullable',
            
        ]);

        $data=$request->except('photo');
		$data['help']=$request->input('help',0);  
		$data['company']=$request->input('company',0);
		$data['description']=urlencode($request->description);
        $slug=Str::slug($request->title);
        $count=Information::where('slug',$slug)->count();
        if($count>0){
            $slug=$slug.'-'.date('ymdis').'-'.rand(0,999);
        }
        $data['slug']=$slug;

        
        $status=Information::create($data);
		
		
		if( $request->file('photo')!=null && !empty($request->file('photo'))){
            $name = str_replace(array_merge(
                array_map('chr', range(0, 31)),
                array('<', '>', ':', '"', '/', '\\', '|', '?', '*',' ')
            ), '-',$status->title);
            
                $imageExtension = $request->file('photo')->extension();
            
                $fileName = $name.'.'.$imageExtension;  
                
                $request->file('photo')->move(public_path('/images/information/').$status->id, $fileName);
                
                Information::find($status->id)->update(array('photo'=>$fileName));
            }
			
        if($status){
            request()->session()->flash('success','Information Successfully added');
        }
        else{
            request()->session()->flash('error','Please try again!!');
        }
        return redirect()->route('admin.information.index');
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
		$information=Information::findOrFail($id);
	
        return view('backend.information.edit')->with('information',$information);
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
		 // dd($request->all());
		$information=Information::findOrFail($id);
		
         // return $request->all();
         $this->validate($request,[
            'title'=>'string|required',
           'description'=>'string|nullable',
            
        ]);
		
		 $data=$request->except('photo');
		 
		$data['help']=$request->input('help',0);  
		$data['company']=$request->input('company',0);
		$data['description']=urlencode($request->description);

        $status=$information->fill($data)->save();
		
		if( $request->file('photo')!=null && !empty($request->file('photo'))){
            $name = str_replace(array_merge(
                array_map('chr', range(0, 31)),
                array('<', '>', ':', '"', '/', '\\', '|', '?', '*',' ')
            ), '-',$request->title);
            
                $imageExtension = $request->file('photo')->extension();
            
                $fileName = $name.'.'.$imageExtension;  
                
                $request->file('photo')->move(public_path('/images/information/').$id, $fileName);
                
                Information::find($id)->update(array('photo'=>$fileName));
            }
			
			
			
			
        if($status){
            request()->session()->flash('success','Information Successfully updated');
        }
        else{
            request()->session()->flash('error','Please try again!!');
        }
        return redirect()->route('admin.information.index');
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
		$information=Information::findOrFail($id);
       
        $status=$information->delete();
        
        if($status){
            request()->session()->flash('success','information successfully deleted');
        }
        else{
            request()->session()->flash('error','Error while deleting information ');
        }
        return redirect()->route('admin.information.index');
    }
}
