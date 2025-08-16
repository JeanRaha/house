@extends('app.layout')

@section('title','Page Home')

@section('content')
<div class="w-full h-screen flex items-center justify-center">
  <div class="container flex items-center justify-center">
    <div class=" bg-gray-600 min-w-[30%] lg:w-[30%]  min-h-auto  flex-col items-center gap-2 rounded-md " id="icon2">

      <div class="w-full h-[12vh] bg-[#533566] flex justify-center items-center relative gap-2">
        <!-- icons -->
        <div class="close_partager size-6 bg-red-300 flex items-center justify-center rounded-full ">
          <!-- icons  -->
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4 font-medium">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
          </svg>
        </div>
        <h1 class="font-medium text-white">{{Auth::user()->name}}</h1>
        <a href="{{route('user.edit',Auth::user()->id)}}" class="size-8 bg-[#212121] absolute right-2 bottom-2 flex items-center justify-center text-white rounded-full">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
            <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L6.832 19.82a4.5 4.5 0 0 1-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.863 4.487Zm0 0L19.5 7.125" />
          </svg>

        </a>
        <div class="size-16 bg-[#0092e7] overflow-hidden  absolute -bottom-8 rounded-full">
          <img src="{{asset('storage/'.Auth::user()->image)}}" alt="" class="w-full h-full">
        </div>
      </div>
      <!-- icons -->

      <div class="w-full min-h-[40vh] flex flex-col items-center justify-center">
        <div class="w-full py-8 flex flex-col justify-center items-center">
          <h1 class="font-medium text-sm text-white">{{Auth::user()->name}}</h1>
          <h1 class="font-medium  text-sm text-white">{{Auth::user()->email}}</h1>
        </div>
        <!-- div icons -->
        <div class="w-[50%] h-auto flex justify-center items-center py-2 gap-2">
          <a href="" class="size-8 bg-[#212121] flex items-center justify-center text-white rounded-full">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-">
              <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 0 1 3 3m3 0a6 6 0 0 1-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1 1 21.75 8.25Z" />
            </svg>

          </a>

          <a href="" class="size-8 bg-[#212121] flex items-center justify-center text-white  rounded-full">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
              <path stroke-linecap="round" stroke-linejoin="round" d="M3 8.25V18a2.25 2.25 0 0 0 2.25 2.25h13.5A2.25 2.25 0 0 0 21 18V8.25m-18 0V6a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 6v2.25m-18 0h18M5.25 6h.008v.008H5.25V6ZM7.5 6h.008v.008H7.5V6Zm2.25 0h.008v.008H9.75V6Z" />
            </svg>

          </a>


          <a href="" class="size-8 bg-[#212121] flex items-center justify-center text-white rounded-full">
            <svg
              xmlns="http://www.w3.org/2000/svg"
              width="1em"
              height="1em"
              viewBox="0 0 512 512">
              <rect width="512" height="512" fill="none" />
              <path
                fill="currentColor"
                d="M256 32C167.67 32 96 96.51 96 176c0 128 160 304 160 304s160-176 160-304c0-79.49-71.67-144-160-144m0 224a64 64 0 1 1 64-64a64.07 64.07 0 0 1-64 64" />
            </svg>
          </a>
        </div>
        <!-- 
                      <form action="{{route('account.logout')}}" method="post" class="py-4">
                      
                        @csrf
                    <button name="submit"
                    type="submit"
                     class="px-8 py-1  flex items-center p-4 font-semibold gap-2 hover:bg-white rounded-md">
                      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 9V5.25A2.25 2.25 0 0 1 10.5 3h6a2.25 2.25 0 0 1 2.25 2.25v13.5A2.25 2.25 0 0 1 16.5 21h-6a2.25 2.25 0 0 1-2.25-2.25V15M12 9l3 3m0 0-3 3m3-3H2.25" />
                      </svg> 
                        Log out
              
              
                    </button>
                    </form> -->
      </div>
    </div>
  </div>
</div>
@endsection