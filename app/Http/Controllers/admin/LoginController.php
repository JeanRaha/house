<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class LoginController extends Controller
{
        public function index() {
        return view('admin.login');
    }

       public function authenticate(Request $request)
   {
        $validator = Validator::make($request->all(),[
            'email'=>'required|email',
            'password'=>"required"
        ]);

        if ($validator->passes()) {

            $email =  $request->email;
            $password =  $request->password;
            if(Auth::guard('admin')->attempt(['email' =>$email, 'password' => $password])){
                if (Auth::guard('admin')->user()->role != 'admin') {
                    Auth::guard('admin')->logout();
                    return redirect()->route('admin.login')->with('error'.'You are not autorized to access page');
                }
                return redirect()->route('admin.users');
            } else {
                return redirect()->route('admin.login')->with('error'.'Ether Emal and password is incorrect');
            }
            
        } else{
            // return redirect->route('auth.login')->withInput()-withErrors($validator);
            return redirect()->route('admin.login')
            ->withInput()
            ->withErrors($validator);
        }

   }

   public function logout(){
     Auth::guard('admin')->logout();
      return redirect()->route('admin.login');
   }
}
