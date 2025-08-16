<?php

namespace App\Http\Controllers\auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class LoginController extends Controller
{
    public function index()
    {
        
        return view('auth.login');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'email'=>'required|email',
            'password'=>'required'
        ]);

        if ($validator->passes()) {

           $email = $request->email;

           $password = $request->password;
           
           if (Auth::guard()->attempt(['email'=>$email,'password'=>$password])) {
            return to_route('posts.index');
           } else{
            return to_route('account.login');
           }

        } else {
            
            return redirect()
            ->route('account.login')
            ->withInput()
            ->withErrors($validator);
        }
    }
}
