@extends('app.layout')

@section('title','Page Home')

@section('content')
    <!-- en tete -->
    <header class="w-full h-auto flex flex-col items-center justify-center md:pt-10 pt-14">
      <!-- div container -->
               <!-- nav bar -->
            @include('posts.navbar');
      <div class="container">

        <!--nav form recherch  -->
        <form
          action="{{route('posts.seacher')}}"
          method="get"
          class="lg:hidden px-1 flex items-center justify-between py-2"
          enctype="multipart/form-data"
        >
          <!-- div input seach -->
          <div class="w-full flex items-center">
            <!-- input -->
            <input

              type="search"
              name="seacher"
              id="seacher"
              class="w-full py-1 outline-none px-4 border-2 border-gray-950 rounded-l-lg"
              placeholder="Recherche..."
            />
          
          <!--div button seach  -->
          <div>
            <button
              type="submit"
              class="px-6 py-1.5 bg-gray-950 text-white font-medium rounded-r-lg"
            >
              Search
            </button>
          
        </form>
      </div>
    </header>
    <!-- premiere section para -->
    <section class="w-full h-auto flex items-center justify-center">
      <div class="container">
        <!-- nav bar links -->
        <div class="w-full h-auto grid grid-cols-4 px-2 py-2">

          <!-- dexieme div blog  -->
          <div class="col-span-4 h-auto px-2 ">
            <!-- div title para -->
            <div class="w-full flex items-center justify-between py-2">
              <!-- div title -->
              <div class="flex items-center justify-center">
                <!-- title -->
                <h2 class="font-medium text-gray-950">
                </h2>
              </div>
            </div>
            <!-- div blog para -->
            <div
              class="grid grid-cols-1 h-auto sm:grid-cols-2 lg:grid-cols-4 gap-2 py-2"
            >
              <!-- Blog Post 1 -->
               @foreach ( $posts as $post )

              <div
                class="bg-white rounded-lg shadow-lg overflow-hidden flex flex-col h-auto"
              >
                <div class="w-full h-48 overflow-hidden relative">
                  <img src="{{ Storage::url($post->image) }} "
                    alt=""
                    class="object-cover w-full h-full"
                  />
                  <div
                    class="absolute size-10 flex items-center justify-center bg-gray-100 right-2 top-2 rounded-full cursor-pointer"
                  >
                    <svg
                      xmlns="http://www.w3.org/2000/svg"
                      fill="none"
                      viewBox="0 0 24 24"
                      stroke-width="1.5"
                      stroke="currentColor"
                      class="w-6 h-6 text-gray-950"
                    >
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z"
                      />
                    </svg>
                  </div>
                </div>
                <div class="w-full h-auto flex flex-col gap-2 px-2 py-2">
                  <h2 class="text-2xl font-semibold text-gray-800">
                    {{$post->prix}}
                  </h2>
                  <h2 class=" font-semibold text-gray-800 uppercase">
                    {{$post->title}}
                  </h2>
                  <p class="text-gray-600 text-sm font-medium">
                    {{$post->quartier}}
                  </p>
                  <!-- <p class="text-gray-600">Rue : 15</p>
                  <p class="text-gray-600">Num de la maison : 70</p> -->
                  <p class="text-gray-600 text-sm font-medium">
                    Num de commissionaire : {{$post->numero}}
                  </p>

                  <div class="h-auto flex items-center justify-between py-2">
                    <a
                    
                      href="{{route('posts.show',$post->id)}}"
                      class="bg-[#28a2ff] text-white py-2 px-4 rounded duration-500 font-medium text-sm hover:bg-gray-900"
                      >Lire Plus</a
                    >
                    <div class="flex items-center justify-center gap-1">
                      <i class="flex items-center justify-center gap-1">
                        <p class="text-[0.7rem] font-medium text-gray-800">
                          3 bedroom
                        </p>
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
                      </i>
                      <i class="flex items-center justify-center">
                        <p class="text-gray-800 font-medium text-[0.7rem]">
                          2 bathroom
                        </p>
                        <svg
                          xmlns="http://www.w3.org/2000/svg"
                          width="1.5em"
                          height="1.5em"
                          viewBox="0 0 32 32"
                        >
                          <rect width="32" height="32" fill="none" />
                          <path
                            fill="currentColor"
                            d="M26.686 17H26V5.141A5.146 5.146 0 0 0 20.86 0c-2.441 0-4.481 1.714-5.002 4h-1.851A2.007 2.007 0 0 0 12 6.007c0 .548.446.993.994.993h7.013A.994.994 0 0 0 21 6.007A2.006 2.006 0 0 0 18.994 4h-1.052c.458-1.168 1.59-2 2.918-2A3.144 3.144 0 0 1 24 5.141V17H5.315a1.315 1.315 0 0 0 0 2.629H6v2.228a7.14 7.14 0 0 0 4 6.407V30a2 2 0 0 0 4 0v-1h4.858c.048 0 .095-.006.142-.007V30a2 2 0 0 0 4 0v-2.331a7.13 7.13 0 0 0 3-5.812v-2.228h.686a1.314 1.314 0 0 0 0-2.629"
                          />
                        </svg>
                      </i>
                    </div>
                  </div>
                </div>
              </div>
               
               @endforeach
            </div>
          </div>
        </div>
      </div>
    </section>


    <footer class="p-4 bg-white sm:p-6 dark:bg-gray-800 mb-4 shadow">
    <div class="mx-auto max-w-screen-xl">
        <div class="md:flex md:justify-between">
            <div class="mb-6 md:mb-0">
                <a href="https://flowbite.com" class="flex items-center">
                    <img src="{{ asset('logo/1.png') }}" class="mr-3 h-24" alt="FlowBite Logo" />
                    <span class="self-center text-2xl font-semibold whitespace-nowrap dark:text-white">Stundent House Assistance</span>
                </a>
            </div>
            <div class="grid grid-cols-2 gap-8 sm:gap-6 sm:grid-cols-3">
                <div>
                    <h2 class="mb-6 text-sm font-semibold text-gray-900 uppercase dark:text-white">Resources</h2>
                    <ul class="text-gray-600 dark:text-gray-400">
                        <li class="mb-4">
                            <a href="https://flowbite.com" class="hover:underline">Profile</a>
                        </li>
                        <li>
                            <a href="https://tailwindcss.com/" class="hover:underline">Settings</a>
                        </li>
                    </ul>
                </div>
                <div>
                    <h2 class="mb-6 text-sm font-semibold text-gray-900 uppercase dark:text-white">Follow us</h2>
                    <ul class="text-gray-600 dark:text-gray-400">
                        <li class="mb-4">
                            <a href="https://github.com/themesberg/flowbite" class="hover:underline ">Logout</a>
                        </li>
                        <li>
                            <a href="https://discord.gg/4eeurUVvTy" class="hover:underline">Discord</a>
                        </li>
                    </ul>
                </div>
                <div>
                    <h2 class="mb-6 text-sm font-semibold text-gray-900 uppercase dark:text-white">Legal</h2>
                    <ul class="text-gray-600 dark:text-gray-400">
                        <li class="mb-4">
                            <a href="#" class="hover:underline">Privacy Policy</a>
                        </li>
                        <li>
                            <a href="#" class="hover:underline">Terms &amp; Conditions</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <hr class="my-6 border-gray-200 sm:mx-auto dark:border-gray-700 lg:my-8" />
        <div class="sm:flex sm:items-center sm:justify-between">
            <span class="text-sm text-gray-500 sm:text-center dark:text-gray-400">© 2022 <a href="https://flowbite.com" class="hover:underline">Flowbite™</a>. All Rights Reserved.
            </span>
            <div class="flex mt-4 space-x-6 sm:justify-center sm:mt-0">
                <a href="#" class="text-gray-500 hover:text-gray-900 dark:hover:text-white">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path fill-rule="evenodd" d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z" clip-rule="evenodd" /></svg>
                </a>
                <a href="#" class="text-gray-500 hover:text-gray-900 dark:hover:text-white">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path fill-rule="evenodd" d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.067.06 1.407.06 4.123v.08c0 2.643-.012 2.987-.06 4.043-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.067.048-1.407.06-4.123.06h-.08c-2.643 0-2.987-.012-4.043-.06-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.047-1.024-.06-1.379-.06-3.808v-.63c0-2.43.013-2.784.06-3.808.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772A4.902 4.902 0 015.45 2.525c.636-.247 1.363-.416 2.427-.465C8.901 2.013 9.256 2 11.685 2h.63zm-.081 1.802h-.468c-2.456 0-2.784.011-3.807.058-.975.045-1.504.207-1.857.344-.467.182-.8.398-1.15.748-.35.35-.566.683-.748 1.15-.137.353-.3.882-.344 1.857-.047 1.023-.058 1.351-.058 3.807v.468c0 2.456.011 2.784.058 3.807.045.975.207 1.504.344 1.857.182.466.399.8.748 1.15.35.35.683.566 1.15.748.353.137.882.3 1.857.344 1.054.048 1.37.058 4.041.058h.08c2.597 0 2.917-.01 3.96-.058.976-.045 1.505-.207 1.858-.344.466-.182.8-.398 1.15-.748.35-.35.566-.683.748-1.15.137-.353.3-.882.344-1.857.048-1.055.058-1.37.058-4.041v-.08c0-2.597-.01-2.917-.058-3.96-.045-.976-.207-1.505-.344-1.858a3.097 3.097 0 00-.748-1.15 3.098 3.098 0 00-1.15-.748c-.353-.137-.882-.3-1.857-.344-1.023-.047-1.351-.058-3.807-.058zM12 6.865a5.135 5.135 0 110 10.27 5.135 5.135 0 010-10.27zm0 1.802a3.333 3.333 0 100 6.666 3.333 3.333 0 000-6.666zm5.338-3.205a1.2 1.2 0 110 2.4 1.2 1.2 0 010-2.4z" clip-rule="evenodd" /></svg>
                </a>
                <a href="#" class="text-gray-500 hover:text-gray-900 dark:hover:text-white">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M8.29 20.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0022 5.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.072 4.072 0 012.8 9.713v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 012 18.407a11.616 11.616 0 006.29 1.84" /></svg>
                </a>
                <a href="#" class="text-gray-500 hover:text-gray-900 dark:hover:text-white">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path fill-rule="evenodd" d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z" clip-rule="evenodd" /></svg>
                </a>
                <a href="#" class="text-gray-500 hover:text-gray-900 dark:hover:text-white">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path fill-rule="evenodd" d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10c5.51 0 10-4.48 10-10S17.51 2 12 2zm6.605 4.61a8.502 8.502 0 011.93 5.314c-.281-.054-3.101-.629-5.943-.271-.065-.141-.12-.293-.184-.445a25.416 25.416 0 00-.564-1.236c3.145-1.28 4.577-3.124 4.761-3.362zM12 3.475c2.17 0 4.154.813 5.662 2.148-.152.216-1.443 1.941-4.48 3.08-1.399-2.57-2.95-4.675-3.189-5A8.687 8.687 0 0112 3.475zm-3.633.803a53.896 53.896 0 013.167 4.935c-3.992 1.063-7.517 1.04-7.896 1.04a8.581 8.581 0 014.729-5.975zM3.453 12.01v-.26c.37.01 4.512.065 8.775-1.215.25.477.477.965.694 1.453-.109.033-.228.065-.336.098-4.404 1.42-6.747 5.303-6.942 5.629a8.522 8.522 0 01-2.19-5.705zM12 20.547a8.482 8.482 0 01-5.239-1.8c.152-.315 1.888-3.656 6.703-5.337.022-.01.033-.01.054-.022a35.318 35.318 0 011.823 6.475 8.4 8.4 0 01-3.341.684zm4.761-1.465c-.086-.52-.542-3.015-1.659-6.084 2.679-.423 5.022.271 5.314.369a8.468 8.468 0 01-3.655 5.715z" clip-rule="evenodd" /></svg>
                </a>
            </div>
        </div>
    </div>
</footer>




@endsection



