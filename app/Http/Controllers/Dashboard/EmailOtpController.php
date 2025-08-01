<?php

namespace App\Http\Controllers\Dashboard;

use Carbon\Carbon;
use App\Models\User;
use App\Mail\EmailOtpMail;
use Illuminate\Http\Request;
use App\Models\EmailOtpModel;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class EmailOtpController extends Controller
{
    public function index()
    {
        return view('admin.login');
    }

    public function store(Request $request)
    {
        $request->validate([
            'email'=> ['required','string','email'],
            'password'=>['required','string']
        ]);

        $user = User::where('email',$request->email)->first();
        if (!$user || !Hash::check($request->password, $user->password)) {
            return redirect()->back()->with('error', 'Incorrect username or password !');
        }
        if($user->enable_two_factor_auth){
            $otp = rand(1000,9999);
            EmailOtpModel::updateOrCreate(['email'=>$request->email],[
                'otp' => $otp,
                'expire_at'=> Carbon::now()->addMinutes(5)
            ]);
            Mail::to($request->email)->send(new EmailOtpMail($otp));

            $request->session()->put('login_email', $request->email);
            $request->session()->put('login_password', $request->password);
            return redirect()->route('verify.otp');
            
        }else{
            if(Auth::attempt(['email'=>$request->email,'password'=>$request->password])){
                return redirect()->route('dashboard');
               }else{
                return redirect('login')->with('error', 'Incorrect username or password !');
               }
        }
    }

    public function verifyOtp(){
        return view('admin.verify-otp');
    }

    public function otpMatch(Request $request){
        $loginOtp = (string) implode("", $request->otp);
        $email = $request->session()->get('login_email');
        $password = $request->session()->get('login_password');
        $emailOtp = EmailOtpModel::where('email',$email)
        ->where('otp',$loginOtp)
        ->where('expire_at','>=',Carbon::now())
        ->first();
        if(!$emailOtp){
            return redirect()->back()->with('error','Invalid OTP. Please try again');
        }
        if(!Auth::attempt(['email'=>$email,'password'=>$password])){
            return redirect()->back()->with('error','you are not an autherize user');
        };
        $emailOtp->delete();
        $request->session()->forget('login_email');
        $request->session()->forget('login_password');
        return redirect()->route('dashboard');
    }
    public function logout(){
        Auth::logout();
         return redirect()->route('login');
        }
    }
