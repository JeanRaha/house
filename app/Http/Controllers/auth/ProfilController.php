<?php

namespace App\Http\Controllers\auth;

use App\Http\Controllers\Controller;
use App\Models\Profil;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProfilController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('auth.profil');
    }


    public function profil()
    {
        
        return view('auth.profile');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // return view('auth.profil');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'image'=>'image|mimes:jpeg,jpn,jpg,gif|max:2048'
        ]);

        // if ($validator->passes()) {
            
        // }

    if ($request->image != "") {
        $profil = new Profil();
        $image = $request->image;
        $ext = $image->getClientOriginalExtension();
        $imageName = time().'.'.$ext;

        $image->move(public_path('images/'),$imageName);
        $profil->image = $imageName;
        $profil->save();
        }
       return redirect()->route('posts.index')->with('success','Add profils success'); 


               // $inputArr = $request->all();
        //   $imagePath = '';

        // if ($request->hasFile('image')) {
        //     $image = $request->file('image');
        //     $imagePath = $image->getClientOriginalName();
        //     $image->move('images_T',$imagePath);
        // }

        // User::create([
        //     'name'=> $inputArr['name'],
        //     'email'=>$inputArr['email'],
        //     'role'=> 'costomer',
        //     'password'=>Hash::make($request->password),
        //     'image'=>$imagePath,
        // ]);

        // return redirect()->route('posts.index')->with('success','Inscription reussi');
    }

    /**
     * Display the specified resource.
     */
    public function show(Profil $profil)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Profil $profil)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Profil $profil)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Profil $profil)
    {
        //
    }
}
