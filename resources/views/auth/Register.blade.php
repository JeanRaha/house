@extends('app.layout')

@section('title','Register')

@section('content')

    <form method="post" action="{{route('register.store')}}"  enctype="multipart/form-data" class="flex items-center min-h-screen p-6 bg-gray-50">
      @csrf
      <div
        class="flex-1 h-full max-w-4xl mx-auto overflow-hidden bg-white rounded-lg shadow-xl"
      >
        <div class="flex flex-col overflow-y-auto md:flex-row">
          <!-- div image -->
        <div class="h-32 md:h-auto md:w-1/2">
            <img
              class="object-cover w-full h-full"
              src="{{asset('./ilistraction/Sign up.gif')}}"
              alt="illistraction"
            />
          </div>
          <!-- div inscri[tion] -->
          <div class="flex items-center justify-center p-6 sm:p-12 md:w-1/2">
            <div class="w-full">
              <!-- title -->
              <h1 class="mb-4 text-2xl font-semibold text-sky-600 ">
                Créer un compte
              </h1>
              <!-- div Name -->

            <div class="w-full h-auto flex flex-col justify-center gap-2">
                    <label for="image" class=" text-sky-600 ">Profile Image</label>
                    <input type="file" name="image" id="image" placeholder="image" class="text-gray-700 text-sm py-1 border border-gray-300 hover:border-blue-700 rounded-lg px-4">
                </div>
              <div class="block text-sm">
                <label for="name" class="text-blue-600">Name</label>
                <input
                  name="name"
                  id="name"
                  value="{{old('name')}}"
                  class="block w-full mt-1 text-sm border py-2 rounded-lg px-3 outline-none hover:borger-2 hover:border-sky-600"
                  placeholder="Jean Raha"
                />
                @error('name')
                    <span class="text-red-500">{{$message}}</span>
                @enderror
              </div>
              <!-- div Email -->
              <div class="block text-sm">
                <label name="email" class=" text-sky-600 ">Email</label>
                <input
                  type="email"
                  name="email"
                  id="email"
                  value="{{old('email')}}"
                  class="block w-full mt-1 text-sm border py-2 rounded-lg px-3 outline-none hover:borger-2 hover:border-sky-600"
                  placeholder="jeanraha@gmail.com"
                />
                @error('email')
                    <span class="text-red-500">{{$message}}</span>
                @enderror
              </div>
              <!-- div password -->
              <div class="block mt-4 text-sm">
                <label for="password" class=" text-sky-600 ">Password</label>

                <input
                  type="password"
                  name="password"
                  id="password"
                  value="{{old('password')}}"
                  class="block w-full mt-1 text-sm border py-2 rounded-lg px-3 outline-none hover:borger-2 hover:border-sky-600"
                  placeholder="***************"
                 
                />

                @error('password')
                    <span class="text-red-500">{{$message}}</span>
                @enderror
              </div>
              <!-- div conf_password -->
              <div class="block mt-4 text-sm">
                <label for="conf_password" class=" text-sky-600"
                  >Confirmation Password</label
                >

                <input
                  name="password_confirmation"
                  id="password_confirmation"
                  value="{{old('password_confirmation')}}"
                  class="block w-full mt-1 text-sm border py-2 rounded-lg px-3 outline-none hover:borger-2 hover:border-sky-600"
                  placeholder="*******"
                  type="password"
                />

                @error('password_confirmation')
                    <span class="text-red-500">{{$message}}</span>
                @enderror
              </div>
              <!-- input checkbox -->
              <!-- <div class="flex mt-6 text-sm">
                <div class="flex items-center">
                  <input
                    for="checkbox"
                    type="checkbox"
                    id=""
                    class="text-green-900"
                  />
                  <label name="checkbox" class="ml-2 cursor-pointer">
                    I agree to the
                    <span class="underline">privacy policy</span>
                  </label>
                </div>
              </div> -->

              <button type="submit" name="submit"
                  class="block w-full px-4 py-2 mt-4 text-sm font-medium leading-5 text-center text-white transition-colors duration-150 bg-sky-600 rounded-lg"
               
              >
                Créer un compte
              </button>
            </div>
          </div>
        </div>
      </div>
    </form>

@endsection
