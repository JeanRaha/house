@extends('app.layout')

@section('title','Login')

@section('content')

    <form method="post" action="{{route('login.store')}}"  class="flex items-center min-h-screen p-6 bg-gray-100">
      @csrf
      <div class="flex-1 h-full max-w-4xl mx-auto overflow-hidden bg-white rounded-lg shadow-xl">
        <div class="flex flex-col overflow-y-auto md:flex-row">
          <!-- div image -->
          <div class="h-32 md:h-auto md:w-1/2">
            <!-- one image -->
            <img aria-hidden="true" class="object-cover w-full h-full dark:hidden" src="{{asset('ilistraction/login.gif')}}"  alt="illistraction" />
          </div>
          <!-- div input -->
          <div class="flex items-center justify-center p-6 sm:p-12 md:w-1/2">
            <!-- div login -->
            <div class="w-full">
              <h1 class="mb-4 text-2xl font-semibold text-sky-600 ">
                Login
              </h1>
              <!-- div Email -->
              <div class=" text-sm">
                <label for="email" class="text-sky-600 dark:text-gray-400 ">Email</label>
                <input name="email" type="email" class="form-input w-full outline-none border py-2 px-2 rounded-md hover:borger-2 hover:border-sky-600" placeholder="jeanraha@gmail.com"
                />
              </div>
              <!-- div password -->
              <div class="block mt-4 text-sm">
                <label for="password" class="text-sky-600 dark:text-gray-400">Password</label>
                <input name="password" class="block w-full outline-none border py-2 px-2 rounded-md hover:borger-2 hover:border-sky-600" placeholder="***************" type="password"/>
              </div>
              <!-- link dashboard -->
            
              <button type="submit" name="submit"  class="block w-full px-4 py-2 mt-4 text-sm font-medium leading-5 text-center text-white transition-colors bg-sky-600 hover:bg-sky-400 duration-500 border border-transparent rounded-lg"
                 >Log in </button>
              <!-- ligne -->
              <hr class="my-8" />
              
              <p class="mt-1">
                <a class="text-sm font-medium text-sky-600  hover:underline"
                  href="{{route('account.register')}}"> Créer un compte</a>
              </p>
            </div>
          </div>
        </div>
      </div>
    </form>



@endsection