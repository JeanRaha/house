<?php

namespace App\Http\Controllers\auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;


class EditUserController extends Controller
{
    public function Edit()
    {
        // $user = User::find($id);
        return view('auth.editUser');
    }

    // public function update(Request $request)
    // {
    //      $validator = Validator::make($request->all(),[
    //         'name'=>'required|min:4|max:20',
    //         'email'=>'required|email|unique:users',
    //         'password'=>'required|confirmed|min:8',
    //         'password_confirmation'=>'required|',
    //         'image'=>'nullable|image|mimes:jpg,png,jpeg,gif|max:2048',
    //     ]);

        
    //     $imagePath = null;

    //     if ($request->hasFile('image')) {
    //         $imagePath=$request->file('image')->store('images','public');
    //     }


    //     if ($validator->passes()) {
    //         $user = new User();
    //         $user->image = $imagePath;
    //         $user -> name = $request->name;
    //         $user -> email = $request->email;
    //         // $user -> password = Hash::make($request->password);
    //         $user -> role = 'costomer'; 
    //         $user->update();
    //         return redirect()->route('posts.index')->with('sussess','passe end sussecc');
          
    //     } else{
    //         // return redirect->route('auth.login')->withInput()-withErrors($validator);
    //         return redirect()
    //         ->route('account.register')
    //         ->withInput()
    //         ->withErrors($validator);
    //     }       
    // }
}
