<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\PostTag;
use App\User;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $posts=Post::getAllPost();
        // return $posts;
        return view('backend.post.index')->with('posts',$posts);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $categories=PostCategory::get();
        $tags=PostTag::get();
        $users=User::get();
        return view('backend.post.create')->with('users',$users)->with('categories',$categories)->with('tags',$tags);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
	
        // return $request->all();
        $this->validate($request,[
            'title'=>'string|required',
            'quote'=>'string|nullable',
            'summary'=>'string|required',
            'description'=>'string|nullable',
           
            'tags'=>'nullable',
            'added_by'=>'nullable',
            'post_cat_id'=>'required',
            'status'=>'required|in:active,inactive',
            'photo' => 'dimensions:width=350,height=270',
        ],[
		'photo.dimensions' => 'Photo Dimension should be 350X270',
		
		]);

        $data=$request->except('photo','featured_photo');
		$data['summary']=urlencode($request->summary);
		$data['description']=urlencode($request->description);
        $slug=Str::slug($request->title);
        $count=Post::where('slug',$slug)->count();
        if($count>0){
            $slug=$slug.'-'.date('ymdis').'-'.rand(0,999);
        }
        $data['slug']=$slug;

        $tags=$request->input('tags');
		
        if($tags){
            $data['tags']=implode(',',$tags);
        }
        else{
            $data['tags']='';
        }
        // return $data;

        $status=Post::create($data);
		
		
		if( $request->file('photo')!=null && !empty($request->file('photo'))){
            $name = str_replace(array_merge(
                array_map('chr', range(0, 31)),
                array('<', '>', ':', '"', '/', '\\', '|', '?', '*',' ')
            ), '-',$status->title);
            
                $imageExtension = $request->file('photo')->extension();
            
                $fileName = $name.'.'.$imageExtension;  
                
                $request->file('photo')->move(public_path('/images/post/').$status->id, $fileName);
                
                Post::find($status->id)->update(array('photo'=>$fileName));
            }
			if( $request->file('featured_photo')!=null && !empty($request->file('featured_photo'))){
            $name = str_replace(array_merge(
                array_map('chr', range(0, 31)),
                array('<', '>', ':', '"', '/', '\\', '|', '?', '*',' ')
            ), '-',$status->title);
            
                $imageExtension = $request->file('featured_photo')->extension();
            
                $fileName = $name.'-featured.'.$imageExtension;  
                
                $request->file('featured_photo')->move(public_path('/images/post/').$status->id, $fileName);
                
                Post::find($status->id)->update(array('featured_photo'=>$fileName));
            }
        if($status){
            request()->session()->flash('success','Post Successfully added');
        }
        else{
            request()->session()->flash('error','Please try again!!');
        }
        return redirect()->route('admin.post.index');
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
        $post=Post::findOrFail($id);
        $categories=PostCategory::get();
        $tags=PostTag::get();
        $users=User::get();
        return view('backend.post.edit')->with('categories',$categories)->with('users',$users)->with('tags',$tags)->with('post',$post);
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
        $post=Post::findOrFail($id);
		
         // return $request->all();
         $this->validate($request,[
            'title'=>'string|required',
            'quote'=>'string|nullable',
            'summary'=>'string|required',
            'description'=>'string|nullable',
            
            'tags'=>'nullable',
            'added_by'=>'nullable',
            'post_cat_id'=>'required',
            'status'=>'required|in:active,inactive',
        'photo' => 'dimensions:width=350,height=270',
        ],[
		'photo.dimensions' => 'Photo Dimension should be 350X270',
		
		]);

        $data=$request->except('photo','featured_photo');
		
		$data['summary']=urlencode($request->summary);
		$data['description']=urlencode($request->description);
        $tags=$request->input('tags');
      // dd( json_encode($tags));
        if($tags){
            // $data['tags']=implode(',',$tags);
            $data['tags']=json_encode($tags);
        }
        else{
            $data['tags']='';
        }
        // return $data;

        $status=$post->fill($data)->save();
		
		if( $request->file('photo')!=null && !empty($request->file('photo'))){
            $name = str_replace(array_merge(
                array_map('chr', range(0, 31)),
                array('<', '>', ':', '"', '/', '\\', '|', '?', '*',' ')
            ), '-',$request->title);
            
                $imageExtension = $request->file('photo')->extension();
            
                $fileName = $name.'.'.$imageExtension;  
                
                $request->file('photo')->move(public_path('/images/post/').$id, $fileName);
                
                Post::find($id)->update(array('photo'=>$fileName));
            }
			
			
			
			if( $request->file('featured_photo')!=null && !empty($request->file('featured_photo'))){
            $name = str_replace(array_merge(
                array_map('chr', range(0, 31)),
                array('<', '>', ':', '"', '/', '\\', '|', '?', '*',' ')
            ), '-',$request->title);
            
                $imageExtension = $request->file('featured_photo')->extension();
            
                $fileName = $name.'-featured.'.$imageExtension;  
                
                $request->file('featured_photo')->move(public_path('/images/post/').$id, $fileName);
                
                Post::find($id)->update(array('featured_photo'=>$fileName));
            }
        if($status){
            request()->session()->flash('success','Post Successfully updated');
        }
        else{
            request()->session()->flash('error','Please try again!!');
        }
        return redirect()->route('admin.post.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $post=Post::findOrFail($id);
       
        $status=$post->delete();
        
        if($status){
            request()->session()->flash('success','Post successfully deleted');
        }
        else{
            request()->session()->flash('error','Error while deleting post ');
        }
        return redirect()->route('admin.post.index');
    }
}
