@extends('app.layout')

@section('title','Profile')

@section('content')

    <section class="w-full h-auto flex flex-col items-center justify-center">

            <form action="{{route('profil.store')}}" method="post" enctype="multipart/form-data" class="w-[60%] h-auto mx-auto my-4  shadow-lg">
                @csrf
              <div class="w-full h-auto flex flex-col justify-center gap-2 p-2">
                    <label for="image" class="font-medium">Image</label>
                    <input type="file" name="image" id="image" placeholder="image" class="text-gray-700 py-1 border-2 border-gray-700 rounded-lg px-4">
                </div>

                <div class="w-full h-auto flex flex-col justify-center gap-2 p-2">
                    <button type="submit" class="px-8 p-2 bg-gray-950 text-white font-medium rounded-lg">
                        Enregistrer
                    </button>
                </div>

            </form>
        </div>
    </section>



@endsection
