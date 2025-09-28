<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Credentials;
class LoginController extends Controller
{
    //
    function loginvalidator(Request $req){
        $username=$req->UserName;
        $password=$req->Password;
        $Entry=DB::table('userdetails')->where('name','=',$username)->where('password','=',$password)->first();
        if($Entry == NULL){
            return view('LoginPage',['failed'=>1]);
        }
        else{
            if($Entry->status=='admin'){
                $req->session()->put('status',2);
            }
            if($Entry->status=='member'){
                $req->session()->put('status',1);
            }
            $req->session()->put('user',$Entry);
            $req->session()->put('Login',1);
        }
        if($req->rememberme==true){
            return redirect('/home')->cookie('RememberMe','abc',120);
        }
        return redirect('/home');
    }
    function registrationvalidator(Request $req){
        $name=$req->name;
        $email=$req->email;
        $password=$req->password;
        $confirmpassword=$req->confirmpassword;
        $phonenumber=$req->phonenumber;
        if($password!==$confirmpassword){
            return view("RegistrationPage",["confirmpassword"=>1]);
        }
        $datavalidation=$req->validate([
            'name'=>['required','max:255'],
            'email'=>['required','email','max:255'],
            'password'=>['required','alpha_num:ascii'],
            'phonenumber'=>['required','numeric','max_digits:15']
        ]
    );
        $credentials=new Credentials();
        $credentials->name=$name;
        $credentials->email=$email;
        $credentials->password=$password;
        $credentials->phonenumber=$phonenumber;
        $credentials->status='member';
        $credentials->joined_at=now()->format('d-M-Y');
        $credentials->save();
        $req->session()->put('status',1);
        $req->session()->put('user',$credentials);
        $req->session()->put('Login',1);
        return redirect('/profile');
    }
    function profileproducer(Request $req){
        if(null!==$req->session()->get('user')){
            $currentuser=$req->session()->get('user');
            return view('Profilepage',['profile'=>$currentuser]);
        }
            else{
            return view('Profilepage');
            }
    }
    function logout(Request $req){
        $req->session()->flush();
        return redirect('/home');
    }
}
