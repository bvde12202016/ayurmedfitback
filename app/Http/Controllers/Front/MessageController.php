<?php

namespace App\Http\Controllers\Front;
use Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Events\MessageSent;
class MessageController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(){
        $messages=Message::paginate(20);
        return view('backend.message.index')->with('messages',$messages);
    }
    public function messageFive()
    {
        $message=Message::whereNull('read_at')->limit(5)->get();
        return response()->json($message);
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
		
        $this->validate($request, [
            'name' => 'required|string|min:2|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|numeric|digits:10',
            'subject' => 'required|string|min:2|max:255',
            'message' => 'required|string|min:5',
            'prescription' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120'
        ], [
            'name.required' => 'Please enter your name.',
            'name.min' => 'Your name must consist of at least 2 characters.',
            'name.max' => 'Your name cannot exceed 255 characters.',
            
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'email.max' => 'Your email cannot exceed 255 characters.',
            
            'phone.required' => 'Please enter your phone number.',
            'phone.numeric' => 'Please enter only digits.',
            'phone.digits' => 'Your phone number must be exactly 10 digits.',
            
            'subject.required' => 'Please enter a subject.',
            'subject.min' => 'Subject must consist of at least 2 characters.',
            'subject.max' => 'Subject cannot exceed 255 characters.',
            
            'message.required' => 'Please enter your message.',
            'message.min' => 'Your message must be at least 5 characters long.',
            
            'prescription.mimes' => 'Only JPG, JPEG, PNG, or PDF files are allowed.',
            'prescription.max' => 'File size must not exceed 5 MB.'
        ]);
		
		$data=$request->except('prescription');
        $message=Message::create($data);
		
        if($request->hasFile('prescription') && $request->file('prescription')->isValid()){
            $file = $request->file('prescription');
            $imageExtension = strtolower($file->getClientOriginalExtension());
            
            if (in_array($imageExtension, ['jpg', 'jpeg', 'png', 'pdf'])) {
                $fileName = md5(uniqid(microtime(), true) . mt_rand(1000, 9999)) . '.' . $imageExtension;  
                
                $file->storeAs('prescription/' . $message->id, $fileName, 'public');
                
                $message->update(array('prescription'=>$fileName));
            }
        }
       request()->session()->flash('success','Your message has been sent successfully.');
	   return back();
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request,$id)
    {
        $message=Message::find($id);
        if($message){
            $message->read_at=\Carbon\Carbon::now();
            $message->save();
            return view('backend.message.show')->with('message',$message);
        }
        else{
            return back();
        }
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
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $message=Message::find($id);
        $status=$message->delete();
        if($status){
            request()->session()->flash('success','Successfully deleted message');
        }
        else{
            request()->session()->flash('error','Error occurred please try again');
        }
        return back();
    }
}
