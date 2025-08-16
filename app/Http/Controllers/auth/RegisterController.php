<?php

namespace App\Http\Controllers\auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    public function index()
    {
        $users = User::all();
        return view('dash.dashboard',compact('users'));

    }


    public function register()
    {
        return view('auth.Register');
    }

    public function store(Request $request)
    {

        $validator = Validator::make($request->all(),[
            'name'=>'required|min:4|max:20',
            'email'=>'required|email|unique:users',
            'password'=>'required|confirmed|min:8',
            'password_confirmation'=>'required|',
            'image'=>'nullable|image|mimes:jpg,png,jpeg,gif|max:2048',
        ]);

        
        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath=$request->file('image')->store('images','public');
        }


        if ($validator->passes()) {
            $user = new User();
            $user->image = $imagePath;
            $user -> name = $request->name;
            $user -> email = $request->email;
            $user -> password = Hash::make($request->password);
            $user -> role = 'costomer'; 
            $user->save();
            return redirect()->route('posts.index')->with('sussess','passe end sussecc');
          
        } else{
            // return redirect->route('auth.login')->withInput()-withErrors($validator);
            return redirect()
            ->route('account.register')
            ->withInput()
            ->withErrors($validator);
        }       
    }

    
public function edit(User $user,string $id)
{
    $user = User::findOrFail($id);
    return view('auth.editUser', ['user'=>$user]);
}


public function update(Request $request, string $id)
{
    $user = User::findOrFail($id);

    $validator = Validator::make($request->all(), [
        'name' => 'required|min:4|max:20',
        'email' => 'required|email|unique:users,email,' . $id,
        'password' => 'nullable|confirmed|min:8',
        'password_confirmation' => 'nullable',
        'image' => 'nullable|image|mimes:jpg,png,jpeg,gif|max:2048',
    ]);

    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('images', 'public');
    } else {
        $imagePath = $user->image;
    }

    if ($validator->passes()) {
        $user->name = $request->name;
        $user->email = $request->email;
        $user->image = $imagePath;

        if (!empty($request->password)) {
            $user->password = Hash::make($request->password);
        }
        $user->role = $request->role;
        $user->save();

        return redirect()->route('posts.index')->with('success', 'Mise à jour réussie');
    } else {
        return redirect()
            ->route('account.update', ['id' => $id])
            ->withInput()
            ->withErrors($validator);
    }
}



    public function destroy(string $id)
    {
        $user = User::find($id);
        $user->delete();
        return redirect()->route('admin.users');
    }

    
    public function logout()
    {
        Auth::logout();
        return to_route('account.login');
    }
}
