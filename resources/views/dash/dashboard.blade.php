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
    
                <div class="w-full h-auto px-2 flex items-center bg-white md:flex-row py-2">
                    <h1 class="text-lg font-semibold">Dashboard</h1>
                </div>

                

                <div class="w-full h-full p-2 bg-white flex flex-col">
                    
                    <!-- Ajouter vos informations ici -->
                     @include('dash.posts')
                </div>

            </section>

        </section>
    </main>
@endsection


