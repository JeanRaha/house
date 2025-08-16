@extends('app.layout')

@section('title','Dashboard')

@section('content')

    <main class="w-full h-auto">
        <!-- navbar require  -->
         
               @include('dash.navbar')

        <!-- section1 sidebar et content -->
        <section class="w-full h-auto flex bg-[whitesmoke] relative">
            <!-- sidebar require -->
            
            @include('dash.sidebar')

            <!-- dashbord -->    
            <section class="w-full min-h-[90vh] flex flex-col space-y-4 p-2 lg:w-[80%] lg:ml-auto">
    
                <div class="w-full h-auto px-2 flex items-center justify-between bg-white md:flex-row py-2 relative ">
                    <h1 class="text-lg font-semibold">House Posts</h1>

                    <a href="{{route('posts.create')}}" class="px-6 py-2 bg-[#00c3f9] font-medium text-white rounded-lg"><button>Add House</button></a>
                </div>

                <div class="w-full h-full p-2 bg-white flex flex-col">
                    
                    <!-- Ajouter vos informations ici -->
                      @include('dash.house_Afficheer')
                </div>

            </section>

        </section>
    </main>
@endsection


