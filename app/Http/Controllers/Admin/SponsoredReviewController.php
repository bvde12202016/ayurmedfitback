<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SponsoredReview;

use Illuminate\Support\Str;
use App\Http\Helper;
use Illuminate\Http\Request;

class SponsoredReviewController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
		 $reviews=SponsoredReview::orderBy('id','DESC')->paginate(10);
        return view('backend.sponsored_review.index')->with('reviews',$reviews);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
		 return view('backend.sponsored_review.create');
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
            'name'=>'string|required',
            'review'=>'string|nullable',
            
        ]);
        $data=$request->except('photo');
		
        $status=SponsoredReview::create($data);
		
		if( $request->file('photo')!=null && !empty($request->file('photo'))){
            $name = str_replace(array_merge(
                array_map('chr', range(0, 31)),
                array('<', '>', ':', '"', '/', '\\', '|', '?', '*',' ')
            ), '-',$status->title);
            
                $imageExtension = $request->file('photo')->extension();
            
                $fileName = $name.'.'.$imageExtension;  
                
                $request->file('photo')->move(public_path('/images/sponsored_review/').$status->id, $fileName);
                
                SponsoredReview::find($status->id)->update(array('photo'=>$fileName));
            }
		
		
		
		
        if($status){
            request()->session()->flash('success','Review successfully added');
        }
        else{
            request()->session()->flash('error','Error occurred while adding Review');
        }
        return redirect()->route('admin.sponsored_review.index');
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
		$review=SponsoredReview::findOrFail($id);
        return view('backend.sponsored_review.edit')->with('review',$review);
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
		 $review=SponsoredReview::findOrFail($id);
        $this->validate($request,[
            'name'=>'string|required',
            'review'=>'string|nullable',
            
        ]);
        $data=$request->except('photo');
        
        $status=$review->fill($data)->save();
		
		
		if( $request->file('photo')!=null && !empty($request->file('photo'))){
            $name = str_replace(array_merge(
                array_map('chr', range(0, 31)),
                array('<', '>', ':', '"', '/', '\\', '|', '?', '*',' ')
            ), '-',$request->title);
            
                $imageExtension = $request->file('photo')->extension();
            
                $fileName = $name.'.'.$imageExtension;  
                
                $request->file('photo')->move(public_path('/images/sponsored_review/').$id, $fileName);
                
                SponsoredReview::find($id)->update(array('photo'=>$fileName));
            }
        if($status){
            request()->session()->flash('success','Review successfully updated');
        }
        else{
            request()->session()->flash('error','Error occurred while updating Review');
        }
        return redirect()->route('admin.sponsored_review.index');
		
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
		$review=SponsoredReview::findOrFail($id);
        $status=$review->delete();
        if($status){
            request()->session()->flash('success','Review successfully deleted');
        }
        else{
            request()->session()->flash('error','Error occurred while deleting Review');
        }
        return redirect()->route('admin.sponsored_review.index');
    }
}
