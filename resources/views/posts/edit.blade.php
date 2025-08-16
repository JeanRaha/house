@extends('app.layout')

@section('title','Ajout une maison')

@section('content')
<button>
    <a href="{{route('posts.index')}}">HOME</a>
</button>
    <section class="w-full h-auto flex flex-col items-center justify-center">
        <div class="container">
            <form action="{{route('posts.update',$post->id)}}" method="POST" enctype="multipart/form-data" class="w-[60%] h-auto mx-auto my-4  shadow-lg">
                @csrf
                @method('PUT')
                <div class="w-full py-2 bg-[#00c3f9] px-4">
                    <h1 class="text-2xl font-medium text-white">Modifier un posts</h1>
                </div>

                <div class="w-full h-auto flex flex-col justify-center gap-2 p-2">
                    <label for="image" class="font-medium text-[#00c3f9]">Image</label>
                    <input type="file" name="image" id="image" placeholder="image" class="text-[#00c3f9] py-1 border border-[#00c3f9] rounded-lg px-4">
                </div>
                
                <div class="w-full h-auto flex flex-col justify-center gap-2 p-2">
                    <label for="title" class="font-medium text-[#00c3f9]">Title</label>
 
                    <input type="text" value="{{$post->title}}" name="title" id="title" placeholder="Title"
                     class="text-[#00c3f9] py-1 border border-[#00c3f9] rounded-lg px-4">
                    @error('title')
                       <span class="text-red-500 font-medium">{{$message}}</span>
                    @enderror
                </div>
                                
                <div class="w-full h-auto flex flex-col justify-center gap-2 p-2">
                    <label for="prix" class="font-medium text-[#00c3f9]">prix</label>
 
                    <input type="text" value="{{$post->prix}}" name="prix" id="prix" placeholder="Prix"
                     class="text-[#00c3f9] py-1 border border-[#00c3f9] rounded-lg px-4">
                    @error('title')
                       <span class="text-red-500 font-medium">{{$message}}</span>
                    @enderror
                </div>
                
                <!-- <div class="w-full h-auto flex flex-col justify-center gap-2 p-2">
                    
                    <input type="hidden" value="{{auth()->id()}}" name="user_id" id="user_id" 
                     class="text-[#00c3f9] py-1 border border-[#00c3f9] rounded-lg px-4">

                </div> -->
                
                <div class="w-full h-auto flex flex-col justify-center gap-2 p-2">
                    <label for="quartier" class="font-medium text-[#00c3f9]">Quartier</label>
                    <input type="quartier"   value="{{$post->quartier}}" name="quartier" id="quartier" placeholder="quartier" class="text-[#00c3f9] py-1 border border-[#00c3f9] rounded-lg px-4">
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
                     
                     name="numero" 
                     id="numero"
                     value="{{$post->numero}}"
                    
                     class="text-[#00c3f9] py-1 border border-[#00c3f9] rounded-lg px-4">
                    @error('numero')
                       <span class="text-red-500 font-medium">{{$message}}</span>
                    @enderror
                </div>
                
                <div class="w-full h-auto flex flex-col justify-center gap-2 p-2">
                    <label for="content" class="font-medium text-[#00c3f9]">Description</label>
                    <textarea name="content" id="content" cols="30" rows="5" class="border border-[#00c3f9] rounded-lg p-4">{{$post->content}}</textarea>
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