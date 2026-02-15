<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class LoginController extends Controller
{
    public function show(){
        return view('login.show');
    }
    public function login(Request $request){
          
        $email=$request->email;
        $password=$request->password;
        $credentials=['email'=>$email,'password'=>$password];
       
        if(Auth::attempt($credentials)){
            //connecté
            $request->session()->regenerate();
            $user = Auth::user();
            if ($user->admin == 1) {
                return view('admin'); // Si l'utilisateur est un admin, redirigez vers la vue admin
            } else {
                return redirect()->route('publications'); // Sinon, redirigez vers une autre vue
            }
        }else{
            return back()->withErrors(['email'=>'email ou mot passe incorrect.'])->onlyInput('email');
        }  
    }
    public function logout(){
        Session::flush();
        Auth::logout();
        return to_route('login')->with('success','vous étes bien déconnecté');
    }
}
