@extends('app.layout')

@section('title', 'Login')

@section('content')

    <div class="flex items-center justify-center min-h-screen">  
        <div class="w-full max-w-md p-6 bg-white rounded-lg shadow-md">  

            <h2 class="mb-6 text-2xl font-bold text-center text-gray-800">Connexion Admin</h2>  


            <form method="POST" action="{{route('admin.authenticate')}}">  

                @csrf  
                <div class="mb-4">  
                    <label for="email" class="block mb-2 text-sm text-gray-600 ">Email</label>  
                    <input type="text" value="{{old('email')}}" name="email" id="email" 
                        class="@error('email') is-invalid @enderror w-full p-2 border border-gray-300 rounded focus:outline-none focus:ring focus:ring-blue-300"  
                        placeholder="Votre email">  
                    @error('email')  
                    <span class="text-red-500 text-sm">{{ $message }}</span>  
                    @enderror  
                </div>  
                <div class="mb-6">  
                    <label for="password" class="block mb-2 text-sm text-gray-600">Mot de passe</label>  
                    <input type="password" name="password" id="password"  
                        class="@error('password') is-invalid @enderror w-full p-2 border border-gray-300 rounded focus:outline-none focus:ring focus:ring-blue-300"  
                        placeholder="Votre mot de passe">  
                    @error('password')  
                    <span class="text-red-500 text-sm">{{ $message }}</span>  
                    @enderror  
                </div>  
                <button type="submit"  
                    class="w-full px-4 py-2 text-white bg-blue-600 rounded hover:bg-blue-500 focus:outline-none">Se connecter</button>  
            </form>  
        </div>  
    </div>  
@endsection


