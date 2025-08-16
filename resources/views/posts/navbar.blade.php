        <nav class="w-full h-auto flex justify-between items-center gap-5 px-2 fixed top-0  bg-[#e2e2e2] z-10 md:px-5 duration-500">
          <!-- div logo -->

          <!-- logo -->
          <!-- logo  -->
          <!-- <h1 class="lg:text-2xl text-sm font-semibold text-white"></h1> -->
          <a href="{{ route('account.profil') }}" class="lg:text-2xl text-sm font-semibold text-white">
          Stundent House Assistance
              </a>
          <!-- <a href="https://flowbite.com" class="flex items-center">
                    <img src="{{ asset('logo/1.png') }}" class="mr-3 h-24" alt="FlowBite Logo" />
                    <span class="self-center text-2xl font-semibold whitespace-nowrap dark:text-white">Flowbite</span>
        </a> -->
          <!-- <div class="min-w-[40%] h-10 overflow-hidden bg-center shadow-sm">
            <img src="{{ asset('logo/1.png') }}" alt="" class="w-full h-full object-cover object-center">
         </div> -->


          <!-- barre de recherche -->
          <form action="{{ route('posts.seacher') }}" method="get" class="hidden lg:block w-[40%] h-[2rem] ">
            <div class="w-[100%] h-[2rem] relative">
              <input type="search" name="seacher" id="search" placeholder="Search..." class="w-full h-full border rounded outline-none bg-blue-50 pl-11 pr-1">

              <label for="search" class="w-10 h-full absolute top-0 flex justify-center items-center ">
                <svg xmlns="http://www.w3.org/2000/svg" width="1.2rem" height="1.2rem" fill="currentColor" class="bi bi-search" viewBox="0 0 16 16">
                  <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0" />
                </svg>
              </label>

            </div>
          </form>
          <!-- name icons button -->
          <div class="flex items-center justify-center px-2">
            <!-- div icons profil -->
            <div class="px-2 py-2 flex items-center justify-center gap-2">
              <!-- btn add_posts -->
              <!-- @if (Auth::check() && (Auth::user()->role === 'admin' || Auth::user()->role === 'commiss'))
        <a href="{{route('posts.create')}}" class="px-6 py-2 bg-blue-600 font-medium ">Posts</a>
    @endif -->
              <!-- <a href="{{ route('account.profil') }}" class="text-gray-700 font-medium">
                Home 
              </a> -->

              @if (Auth::check() && Auth::user()->isRole())
              <a href="{{route('posts.create')}}" class="px-6 py-1 text-white bg-[#041214] font-medium rounded-sm">
                Posts
              </a>
              @endif

              <!-- div cotegories select -->

              <h1 class="font-medium text-white">{{Auth::user()->name}}</h1>

              <!-- div image -->
              <div class="btn_profile size-12 overflow-hidden border  border-gray-900 rounded-full  cursor-pointer">

                <img src="{{asset('storage/'.Auth::user()->image)}}" alt="" class="w-full h-full" />
                <!-- div info profile -->

                <!-- Profile menu -->

                <div class="hidden div_notif_profil w-full min-h-screen  absolute left-0 top-0 z-30">
                  <ul class="absolute right-8 w-56 p-2 mt-16 space-y-2 text-gray-600 bg-white border border-gray-100 rounded-md shadow-md dark:border-gray-700 dark:text-gray-300 dark:bg-gray-700" aria-label="submenu">
                    <li class="flex">
                      <a class="inline-flex items-center w-full px-2 py-1 text-sm font-semibold transition-colors duration-150 rounded-md hover:bg-gray-100 hover:text-gray-800 dark:hover:bg-gray-800 dark:hover:text-gray-200" href="{{ route('user.profil') }}">
                        <svg class="w-4 h-4 mr-3" aria-hidden="true" fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor">
                          <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                        <span>Profile</span>
                      </a>
                    </li>
                    <li class="flex">
                      <a class="inline-flex items-center w-full px-2 py-1 text-sm font-semibold transition-colors duration-150 rounded-md hover:bg-gray-100 hover:text-gray-800 dark:hover:bg-gray-800 dark:hover:text-gray-200" href="#">
                        <svg class="w-4 h-4 mr-3" aria-hidden="true" fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor">
                          <path d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                          <path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        <span>Settings</span>
                      </a>
                    </li>
                    <form action="{{route('account.logout')}}" method="post" class="flex">
                      @csrf
                      <button
                        type="submit"
                        name="submit"
                        class="inline-flex items-center w-full px-2 py-1 text-sm font-semibold transition-colors duration-150 rounded-md hover:bg-gray-100 hover:text-gray-800 dark:hover:bg-gray-800 dark:hover:text-gray-200">
                        <svg class="w-4 h-4 mr-3" aria-hidden="true" fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor">
                          <path d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                        </svg>
                        <span>Log out</span>
                      </button>
                    </form>
                  </ul>
                </div>
              </div>
            </div>
          </div>

        </nav>




        <style>
          .active_profil {
            display: block;
          }
        </style>


        <script>
          const bods = document.querySelector("body");

          const div_notif_profil = document.querySelector(".div_notif_profil");

          const btn_profile = document.querySelector(".btn_profile");


          btn_profile.addEventListener("click", () => {
            div_notif_profil.classList.add('active_profil');
            bods.style.overflow = "hidden";
          })


          function removePartage() {
            div_notif_profil.classList.remove('active_profil');
          }
          removePartage();

          div_notif_profil.addEventListener("click", remove_popop);

          function remove_popop(e) {
            if (e.target === e.currentTarget) {
              bods.style.overflow = "auto";
              removePartage();
            }
          }
        </script>