<?php

namespace App\Http\Controllers;
use App\Models\User;
use Hash;
use Str;
use Auth;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function loginpost(Request $request){
        if(Auth::attempt(['email' => $request->email, 'password' =>  $request->password], true)){
            if(Auth::User()->is_role == '1'){
                return redirect('dash');
            }
            else{
                return redirect()->back()->with('error', 'Admin not Avaliables');
            }
        }else{
            return redirect()->back()->with('error', 'Verifica os dados correctamente');
        }
    }

public function login(){
    $data['meta_title'] = 'E-farma';
    return view('auth.hello', $data);
}
public function logout(){
    Auth::logout();
    return redirect('login');
}
}
