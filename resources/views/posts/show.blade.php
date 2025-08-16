   @extends('app.layout')

@section('title','Page Home')

@section('content')
   <section class="w-full h-auto flex flex-col items-center justify-center bg-gray-100 py-16">
    
      <!-- nav bar -->
      @include('posts.navbar');
    <div class="container">
      @if (Auth::check() && Auth::user()->isRole())
        <a href="{{route('posts.edit',$post->id)}}" class="px-6 py-1 md:ml-0 ml-5 text-white bg-[#28a2ff] font-medium rounded-sm">
          <button>
              Modifier
          </button>
         </a>
      @endif

    <!-- section -->
      <div class="w-full min-h-auto lg:grid grid-cols-4 py-4 gap-2 md:px-0 px-4">
        <!--   Parte One div -->
        <div class="col-span-3 flex flex-col items-center justify-center py-2 gap-2 ">
            <!--PREMIERE dv image -->
             <div class=" h-auto flex flex-col items-center justify-center bg-gray-50 p-2 rounded-lg">
                <!-- div image -->
                <div class="w-full h-[60vh] rounded-lg relative">
                    <img src="{{asset('/storage/'.$post->image)}}" alt="" class="w-full h-full object-cover absolute rounded-lg">
                </div>
             <!-- title -->
             <div class="w-full h-auto  py-2">
                <h1 class="lg:text-xl font-bold py-2">
                    Prix : {{$post->prix}}
                </h1>
                <h1 class="lg:text-sm font-bold uppercase py-2">
                   Title : {{$post->title}}
                </h1>
                <h1 class="lg:text-sm font-bold uppercase py-2">
                   Quartier : {{$post->quartier}}
                </h1>
                <!-- detail -->
                <div class="w-full h-auto text-gray-500 lg:text-[14px] text-[12px] font-medium ">
                    <details class="">
                        <summary>Lorem ipsum dolor sit amet consectetur adipisicing elit. Culpa blanditiis quisquam utCulpa blanditiis quisquam utCulpa blanditiis quisquam utCulpa blanditiis quisquam ut.</summary>
                        <p>{{$post->content}} </p>
                    </details>
                </div>
             </div>
             <!-- diiv profile,comment -->
              <div class="w-full lg:h-auto  grid md:grid-cols-4 grid-cols-2  items-center lg:justify-center py-2 gap-2">

                 <!-- div,comment,j'aime -->
                
                    <!-- div icons -->
                     <button class=" px-4 py-2  bg-[#28a2ff] flex items-center justify-center rounded-lg gap-2">
                        <svg
                          xmlns="http://www.w3.org/2000/svg"
                          width="1.5em"
                          height="1.5em"
                          viewBox="0 0 32 32"
                        >
                          <rect width="32" height="32" fill="none" class="" />
                          <g fill="none">
                            <path
                              fill="#635994"
                              d="M3.99 27H7v3H3.99zM25 27h3.02v3H25z"
                            />
                            <path
                              fill="#533566"
                              d="M4 21v-9a1 1 0 1 0-2 0v15h28v-6z"
                            />
                            <path fill="#a17fd5" d="M30 17H4v4h26z" />
                            <path
                              fill="#007acf"
                              d="m10.34 14.915l-4.76-1.12c-.81-.19-1.58.42-1.58 1.25v1.88c0 .04.04.08.08.08h7.25v-.84c0-.6-.41-1.11-.99-1.25"
                            />
                            <path
                              fill="#0092e7"
                              d="M11 14a1 1 0 0 1 1-1h15a3 3 0 0 1 3 3v6H11z"
                            />
                            <path
                              fill="#ffd7c2"
                              d="M12.58 14.37c-.52.67-1.68 1.47-2.71 1.16l-1.28-.55l-1.37-.54a1.88 1.88 0 0 1-.33-2.64l.75-.96a1.88 1.88 0 0 1 2.64-.33l.596.458l.014.002c.337.06.542.067.684.071c.165.006.244.008.346.089c.19.15.18.48.03.67l-.002.002c.935.76 1.506 1.443.632 2.568"
                            />
                            <path
                              fill="#212121"
                              d="M8.68 11.44c-.98 1.26-.21 1.85-.21 1.85s-.53.42 1.01 1.62c.8.62.15 1.09-.07 1.37c-.35.47-1.21-.08-.72-.7c0 0-.63.78-2.8-.92c-1.59-1.23-.65-2.82.4-3.59c.75-.56.43-.73 1.08-1.57c.22-.28.77-.67 1.4-.17c.61.47.74 1.04-.09 2.11"
                            />
                            <path
                              fill="#f4c6ad"
                              d="M8.47 13.29a.763.763 0 0 0 1.2.94"
                            />
                            <path
                              fill="#990839"
                              fill-rule="evenodd"
                              d="M12.142 12.362c.066.023.1.095.076.16a.68.68 0 0 1-.873.406a.126.126 0 0 1 .09-.236a.427.427 0 0 0 .546-.254a.126.126 0 0 1 .161-.077"
                              clip-rule="evenodd"
                            />
                            <path
                              fill="#e9a885"
                              d="M10.57 11.97c-.19.23-.52.29-.78.14c-.05-.03-.07-.09-.04-.14s.09-.07.14-.04c.17.1.39.06.52-.09s.14-.36.03-.51c-.03-.05-.02-.12.02-.15c.05-.03.11-.02.14.02c.17.24.16.56-.03.77"
                            />
                            <path
                              fill="#212121"
                              d="M9.855 10.765a.134.134 0 0 1 0 .19a1.08 1.08 0 0 0-.31.654c-.004.076-.053.145-.135.145a.134.134 0 0 1-.134-.134c0-.08.01-.16.049-.287a1.35 1.35 0 0 1 .34-.568a.134.134 0 0 1 .19 0"
                            />
                          </g>
                        </svg>
                          <span class="font-medium text-white">3 bedroom</span>
                     </button>
                    <!-- div icons -->
                     <button class=" px-4 py-2 bg-[#28a2ff] text-white rounded-lg flex items-center justify-center gap-2">
                        <svg
                          xmlns="http://www.w3.org/2000/svg"
                          width="1.5em"
                          height="1.5em"
                          viewBox="0 0 32 32"
                        >
                          <rect width="32" height="32" fill="none" class="" />
                          <path
                            fill="currentColor"
                            d="M26.686 17H26V5.141A5.146 5.146 0 0 0 20.86 0c-2.441 0-4.481 1.714-5.002 4h-1.851A2.007 2.007 0 0 0 12 6.007c0 .548.446.993.994.993h7.013A.994.994 0 0 0 21 6.007A2.006 2.006 0 0 0 18.994 4h-1.052c.458-1.168 1.59-2 2.918-2A3.144 3.144 0 0 1 24 5.141V17H5.315a1.315 1.315 0 0 0 0 2.629H6v2.228a7.14 7.14 0 0 0 4 6.407V30a2 2 0 0 0 4 0v-1h4.858c.048 0 .095-.006.142-.007V30a2 2 0 0 0 4 0v-2.331a7.13 7.13 0 0 0 3-5.812v-2.228h.686a1.314 1.314 0 0 0 0-2.629"
                          />
                        </svg>
                          <span class="font-medium ">2 bathroom</span>
                     </button>

                    <!-- button -->
                <button class="lg:px-6 px-4 py-2 bg-[#28a2ff] text-white flex items-center gap-1 rounded-lg btn_partage">
                           <svg
                          xmlns="http://www.w3.org/2000/svg"
                          width="1.5em"
                          height="1.5em"
                          viewBox="0 0 24 24"
                        >
                          <rect width="24" height="24" fill="none" />
                          <path
                            fill="currentColor"
                            d="m3.9 21.5l-1.4-1.4L5.6 17H3v-2h6v6H7v-2.6zm16.2 0L17 18.4V21h-2v-6h6v2h-2.6l3.1 3.1zM3 9V7h2.6L2.5 3.9l1.4-1.4L7 5.6V3h2v6zm12 0V3h2v2.6l3.1-3.1l1.4 1.4L18.4 7H21v2zm-3 5q-.825 0-1.412-.587T10 12t.588-1.412T12 10t1.413.588T14 12t-.587 1.413T12 14"
                          />
                        </svg>
                      
                    <span class="font-medium">10.200 mettre</span>
                </button>

            

                </div>
                </div>
        </div>

        
        <!-- Partie two div -->
         <div class="h-auto flex flex-col py-2">
          <div class="container">

          <div class="w-full h-auto bg-[#28a2ff] flex flex-col px-4 py-4  gap-2 rounded-t-lg mb-4">
              <h1 class="text-xl font-medium text-white">Property Details</h1>
              <p class="text-sm font-medium text-gray-200">Information of Property</p>
          </div>
            
            <div class="w-full min-h-auto bg-white   flex-col items-center justify-center gap-2 rounded-md py-4"   id="icon2">


                  <div class="size-28 bg-slate-500 mx-auto rounded-xl overflow-hidden">
                      <img src="{{asset('storage/'.$post->user->image)}}" alt="" class="w-full h-full">
                  </div>
                  <!-- icons -->

                 
                  <div class="w-full py-2 flex flex-col justify-center items-center">
                        <h1 class="font-medium  text-lg  text-gray-900">{{$post->user->name}}</h1>
                        <h1 class="font-medium   text-lg text-gray-900">{{$post->user->email}}</h1>
                  </div>

                  <!-- desctrpt -->
                   <p class="px-4 py-2 text-center font-medium text-sm text-gray-400">
                    Lorem ipsum, dolor sit amet consectetur adipisicing elit.
                   </p>
                  <!-- div icons -->
                    <div class="w-full h-auto flex justify-center items-center py-2 gap-2">
                          <a href="https://www.facebook.com/{{$post->user->email}}" class="size-8 bg-[#212121] flex items-center justify-center text-white rounded-full">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24">
	                            <path fill="currentColor" d="M9.602 21.026v-7.274H6.818a.545.545 0 0 1-.545-.545V10.33a.545.545 0 0 1 .545-.545h2.773V7a4.547 4.547 0 0 1 4.86-4.989h2.32a.556.556 0 0 1 .557.546v2.436a.557.557 0 0 1-.557.545h-1.45c-1.566 0-1.867.742-1.867 1.833v2.413h3.723a.533.533 0 0 1 .546.603l-.337 2.888a.545.545 0 0 1-.545.476h-3.364v7.274a.96.96 0 0 1-.975.974h-1.937a.96.96 0 0 1-.963-.974" />
                            </svg>
                          </a>

                          <a href="{{'mailto:'.$post->user->email}}" class="size-8 bg-[#212121] flex items-center justify-center text-white  rounded-full">
                        <svg
                          xmlns="http://www.w3.org/2000/svg"
                          width="1em"
                          height="1em"
                          viewBox="0 0 24 24"
                        >
                          <rect width="24" height="24" fill="none" />
                          <path
                            fill="currentColor"
                            d="m16.484 11.976l6.151-5.344v10.627zm-7.926.905l2.16 1.875c.339.288.781.462 1.264.462h.017h-.001h.014c.484 0 .926-.175 1.269-.465l-.003.002l2.16-1.875l6.566 5.639H1.995zM1.986 5.365h20.03l-9.621 8.356a.6.6 0 0 1-.38.132h-.014h.001h-.014a.6.6 0 0 1-.381-.133l.001.001zm-.621 1.266l6.15 5.344l-6.15 5.28zm21.6-2.441c-.24-.12-.522-.19-.821-.19H1.859a1.9 1.9 0 0 0-.835.197l.011-.005A1.86 1.86 0 0 0 0 5.855v12.172a1.86 1.86 0 0 0 1.858 1.858h20.283a1.86 1.86 0 0 0 1.858-1.858V5.855c0-.727-.419-1.357-1.029-1.66l-.011-.005z"
                          />
                        </svg>

                          </a>


                        <a href="https://www.instagram.com/{{$post->user->email}}" class="size-8 bg-[#212121] flex items-center justify-center text-white rounded-full">
                          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24">
	                            <g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" color="currentColor">
		                          <path d="M2.5 12c0-4.478 0-6.718 1.391-8.109S7.521 2.5 12 2.5c4.478 0 6.718 0 8.109 1.391S21.5 7.521 21.5 12c0 4.478 0 6.718-1.391 8.109S16.479 21.5 12 21.5c-4.478 0-6.718 0-8.109-1.391S2.5 16.479 2.5 12" />
		                          <path d="M16.5 12a4.5 4.5 0 1 1-9 0a4.5 4.5 0 0 1 9 0m1.008-5.5h-.01" />
	                          </g>
                          </svg>
                      </a>
                    </div>
                  <div class="w-[50%] mx-auto my-2">
                    <a href="{{'https://wa.me/'.$post->numero}}"  name="submit"
                    type="submit"
                     class=" py-1 px-2 flex items-center font-semibold text-sm text-white gap-2 bg-sky-500 rounded-md">
                    
                        <svg
                          xmlns="http://www.w3.org/2000/svg"
                          width="1.5em"
                          height="1.5em"
                          viewBox="0 0 24 24"
                        >
                          <rect width="24" height="24" fill="none" />
                          <path
                            fill="currentColor"
                            d="M19 17.47c-.88-.07-1.75-.22-2.6-.45l-1.19 1.19c1.2.41 2.48.67 3.8.75v-1.49zM6.54 5h-1.5c.09 1.32.35 2.59.75 3.8l1.2-1.2c-.24-.84-.39-1.71-.45-2.6"
                            opacity="0.3"
                          />
                          <path
                            fill="currentColor"
                            d="M20 21c.55 0 1-.45 1-1v-3.49c0-.55-.45-1-1-1c-1.24 0-2.45-.2-3.57-.57a.8.8 0 0 0-.31-.05c-.26 0-.51.1-.71.29l-2.2 2.2a15.15 15.15 0 0 1-6.59-6.59l2.2-2.2c.28-.28.36-.67.25-1.02A11.4 11.4 0 0 1 8.5 4c0-.55-.45-1-1-1H4c-.55 0-1 .45-1 1c0 9.39 7.61 17 17 17m-3.6-3.98c.85.24 1.72.39 2.6.45v1.49c-1.32-.09-2.59-.35-3.8-.75zM5.03 5h1.5a13 13 0 0 0 .46 2.59l-1.2 1.2c-.41-1.2-.67-2.47-.76-3.79"
                          />
                        </svg>
                    
                      <!-- para -->
                     {{$post->numero}}
              
              
                    </a>
               </div>
            </div>

         </div>

        </div>
      </div>
    </div>
    </section>




 @endsection