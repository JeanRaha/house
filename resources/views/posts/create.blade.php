@extends('app.layout')

@section('title','Ajout une maison')

@section('content')
    <section class="w-full h-auto flex flex-col items-center justify-center">
        <div class="container">
            <form action="{{route('posts.store')}}" method="post" enctype="multipart/form-data" class="lg:w-[60%] lg:px-0 px-4 py-4 h-auto mx-auto my-4  shadow-lg">
                @csrf
                <div class="w-full py-2 bg-[#00c3f9] px-4">
                    <h1 class="text-2xl font-medium text-white">Ajout une maison</h1>
                </div>

                <div class="w-full h-auto flex flex-col justify-center gap-2 p-2">
                    <label for="image" class="font-medium text-[#00c3f9]">Image</label>
                    <input type="file" name="image" id="image" placeholder="image" class="text-[#00c3f9] py-1 border border-[#00c3f9] rounded-lg px-4">
                </div>
                
                <div class="w-full h-auto flex flex-col justify-center gap-2 p-2">
                    <label for="title" class="font-medium text-[#00c3f9]">Title</label>
                    <input type="text" value="{{old('title')}}" name="title" id="title" placeholder="Title"
                     class="text-[#00c3f9] py-1 border border-[#00c3f9] rounded-lg px-4">
                    @error('title')
                       <span class="text-red-500 font-medium">{{$message}}</span>
                    @enderror
                </div>
                
                <div class="w-full h-auto flex flex-col justify-center gap-2 p-2">
                    <label for="prix" class="font-medium text-[#00c3f9]">Title</label>
                    <input type="text" value="{{old('prix')}}" name="prix" id="prix" placeholder="Prix"
                     class="text-[#00c3f9] py-1 border border-[#00c3f9] rounded-lg px-4">
                    @error('prix')
                       <span class="text-red-500 font-medium">{{$message}}</span>
                    @enderror
                </div>
                
                <!-- <div class="w-full h-auto flex flex-col justify-center gap-2 p-2">
                    
                    <input type="hidden" value="{{auth()->id()}}" name="user_id" id="user_id" 
                     class="text-[#00c3f9] py-1 border border-[#00c3f9] rounded-lg px-4">

                </div> -->
                
                <div class="w-full h-auto flex flex-col justify-center gap-2 p-2">
                    <label for="quartier" class="font-medium text-[#00c3f9]">Quartier</label>
                    <input type="quartier"  value="{{old('quartier')}}" name="quartier" id="quartier" placeholder="quartier" class="text-[#00c3f9] py-1 border border-[#00c3f9] rounded-lg px-4">
                    @error('quartier')
                       <span class="text-red-500 font-medium">{{$message}}</span>
                    @enderror
                </div>
                
                <div class="w-full h-auto flex flex-col justify-center gap-2 p-2">
                    <label for="numero"
                     class="  
                    font-medium text-[#00c3f9]">Numero de Telephone</label>
                    <input
                     type="tel"  
                     value="{{old('numero')}}" 
                     name="numero" 
                     id="numero"
                    placeholder="numero" class="text-[#00c3f9] py-1 border border-[#00c3f9] rounded-lg px-4">
                    @error('numero')
                       <span class="text-red-500 font-medium">{{$message}}</span>
                    @enderror
                </div>
                
                <div class="w-full h-auto flex flex-col justify-center gap-2 p-2">
                    <label for="content" class="font-medium text-[#00c3f9]">Description</label>
                    <textarea name="content" id="content" cols="30" rows="5" class="border border-[#00c3f9] rounded-lg p-4">{{old('content')}}</textarea>
                    @error('content')
                       <span class="text-red-500 font-medium">{{$message}}</span>
                    @enderror
                </div>

                <div class="w-full h-auto flex flex-col justify-center gap-2 p-2">
                    <button type="submit" class="px-8 p-2 bg-[#00c3f9] text-white font-medium rounded-lg">
                        Enregistrer
                    </button>
                </div>

            </form>

@endsection