<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PinCode;
use App\Models\Coupon;

class PincodeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
		$pincode=PinCode::orderBy('id','DESC')->get();
        return view('backend.pincode.index')->with('pincodes',$pincode);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
		return view('backend.pincode.create');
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
            'type'=>'numeric|required|digits:6',
            'price'=>'nullable|numeric',
            'status'=>'required|in:active,inactive'
        ]);
        $data=$request->all();
        // return $data;
        $status=PinCode::create($data);
        if($status){
            request()->session()->flash('success','PinCode successfully created');
        }
        else{
            request()->session()->flash('error','Error, Please try again');
        }
        return redirect()->route('admin.pincode.index');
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
		
		 $pincode=PinCode::find($id);
        if(!$pincode){
            request()->session()->flash('error','pincode not found');
        }
        return view('backend.pincode.edit')->with('pincode',$pincode);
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
		$pincode=PinCode::find($id);
        $this->validate($request,[
            'type'=>'numeric|required|digits:6',
            'price'=>'nullable|numeric',
            'status'=>'required|in:active,inactive'
        ]);
        $data=$request->all();
        // return $data;
        $status=$pincode->fill($data)->save();
        if($status){
            request()->session()->flash('success','pincode successfully updated');
        }
        else{
            request()->session()->flash('error','Error, Please try again');
        }
        return redirect()->route('admin.pincode.index');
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
		
		 $pincode=PinCode::find($id);
        if($pincode){
            $status=$pincode->delete();
            if($status){
                request()->session()->flash('success','PinCode successfully deleted');
            }
            else{
                request()->session()->flash('error','Error, Please try again');
            }
            return redirect()->route('admin.pincode.index');
        }
        else{
            request()->session()->flash('error','PinCode not found');
            return redirect()->back();
        }
    }
}
