<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Auth;

class AuthController extends Controller
{
    public function index(){
        return view('admin.login');
    } 
    public function dashboard(){
        return view('admin.dashboard');
    }

    public function register(){

        return view('admin.register');
        
    }
    // public function login(){
    //     return view('admin.login');
       
    // }
    public function registerSave(Request $request){
        // dd($request->all());

        $validateData = $request->validate([
            'name'=> 'required',
            'email'=>'email|unique:users|required',
            'password'=> 'required|min:6|confirmed',
            // 'role'=>'required',
        ]);
        
        $user = User::create($validateData);
        $user->syncRoles($request->role);
        if($user){
            return redirect()->route('users.index')->with('success','user created successfully');
        }
    }

    public function loginCheck(Request $request){
       if(Auth::attempt(['email'=>$request->email,'password'=>$request->password])){
        return redirect()->route('dashboard');
       }else{
        return redirect()->route('otp-login')->with('error', '! Credentials does not match');
       }
    }

    public function logout(){
        Auth::logout();
         return redirect()->route('otp-login');
     }


}
