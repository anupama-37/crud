<?php

namespace App\Http\Controllers;

use App\Models\crudmodel;
use Illuminate\Http\Request;

class crudcontroller extends Controller
{
    public function regpage(){
        return view('reg');
    }
    public function regadd(Request $request){

         $request->validate([
            'name'=>'required',
            'age'=>'required',
            'place'=>'required',
            'phone'=>'required',
            'email' => 'required',
            'password' => 'required'
    ]);

        $name=$request->input('name');
        $age=$request->input('age');
        $place=$request->input('place');
        $phone=$request->input('phone');
        $email=$request->input('email');
        $password=$request->input('password');
        $data=array('name'=>$name,'age'=>$age,'place'=>$place,'phone'=>$place,'phone'=>$phone,'email'=>$email,'password'=>$password);
        crudmodel::create($data);
        return redirect('reg');
    }
    public function login(){
        return view('log');
    }
    public function logadd(Request $request){

         $request->validate([
            'email' => 'required',
            'password' => 'required'
    ]);

    $email = $request->input('email');
    $password = $request->input('password');

    $user = crudmodel::where('email', $email)
                     ->where('password', $password)
                     ->first();

    if ($user) {
        
        return redirect('users'); 
    } else {
        return back()->with('error', 'Invalid email or password');
    }
}
public function usersget(){
    $data = crudmodel::all();
    return view('users', ['res' => $data]);
}
public function userdele($id){
    crudmodel::where('id',$id)->delete();
    return redirect('users');
}
public function editpage($id){
    $data=crudmodel::find($id);
    return view('useredit',['res'=>$data]);
}
public function upd($id,Request $request){
    $name=$request->input('name');
        $age=$request->input('age');
        $place=$request->input('place');
        $phone=$request->input('phone');
        $email=$request->input('email');
        $password=$request->input('password');
        $data=array('name'=>$name,'age'=>$age,'place'=>$place,'phone'=>$place,'phone'=>$phone,'email'=>$email,'password'=>$password);
        crudmodel::where('id',$id)->update($data);
        return redirect('users');
}


}
