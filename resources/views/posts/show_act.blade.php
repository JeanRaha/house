   @extends('app.layout')

@section('title','Page Home')

@section('content')
   
   <section class="w-full h-auto flex items-center justify-center p-4">
      <!-- div container -->
      <div class="container">
        <!-- div para -->
        <div class="w-full h-auto flex flex-col">
          <!-- ddiv blog -->
          <div class="w-full h-auto grid grid-cols-5">
            <!-- blog image -->
            <div class="w-full h-auto col-span-3">
              <!-- blog one -->
              <div
                class="w-full h-[70vh] col-span-3 overflow-hidden rounded-lg"
              >
                <img
                  src="./images/maison_2.jpg"
                  alt=""
                  class="w-full rounded-lg hover:filter hover:brightness-75 hover:contrast-125 duration-500"
                />
              </div>
              <!-- blog two -->
              <div class="w-full h-auto">
                <!-- div title description -->
                <div class="w-full h-[40vh] flex flex-col gap-4 mt-4">
                  <!-- title -->
                  <h1 class="uppercase font-medium">{{$post->title}}</h1>
                  <!-- dexcription -->
                  <div class="w-full h-[20vh] flex flex-col gap-2 p-2">
                    <!-- title -->
                    <h1 class="text-3xl font-medium">numero commisssionnaire : {{$post->numero}}</h1>
                    <!-- paragraphe -->
                    <p class="font-medium text-sm text-gray-700">
                        {{$post->content}}
                    </p>
                  </div>
                  <!-- details -->
                  <div class="w-full h-[10vh] grid grid-cols-5 gap-2 p-2">
                    <!-- blog icons one -->
                    <div
                      class="w-full h-[8vh] flex items-center gap-4 p-4 border border-sky-500 rounded-lg bg-gray-200"
                    >
                      <i>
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
                      <!-- paragrape -->
                      <p class="text-sm font-medium text-gray-800">3 bedroom</p>
                    </div>
                    <!-- blog icons one -->
                    <div
                      class="w-full h-[8vh] flex items-center gap-2 border rounded-lg bg-gray-200 border-sky-500"
                    >
                      <i>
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
                      <!-- para -->
                      <p class="text-gray-800 font-medium">2 bathroom</p>
                    </div>
                    <!-- blog icons one -->
                    <div
                      class="w-full h-[8vh] flex items-center gap-2 p-2 border rounded-lg bg-gray-200 border-sky-500"
                    >
                      <i>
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
                      </i>
                      <!-- para -->
                      <p class="font-medium text-sm text-gray-800">
                        10.200 mettre
                      </p>
                    </div>
                    <!-- blog icons one -->
                    <div
                      class="col-span-2 h-[8vh] border border-sky-500 flex items-center justify-items-start gap-1 pl-2 rounded-lg bg-gray-200"
                    >
                      <i>
                        <svg
                          xmlns="http://www.w3.org/2000/svg"
                          width="1.5em"
                          height="1.5em"
                          viewBox="0 0 512 512"
                        >
                          <rect width="512" height="512" fill="none" />
                          <path
                            fill="currentColor"
                            d="M256 32C167.67 32 96 96.51 96 176c0 128 160 304 160 304s160-176 160-304c0-79.49-71.67-144-160-144m0 224a64 64 0 1 1 64-64a64.07 64.07 0 0 1-64 64"
                          />
                        </svg>
                      </i>
                      <!-- para -->
                      <p class="text-sm text-gray-800 font-medium">
                        Nyakabiga 1, 15e Rue, Num 28
                      </p>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!--  inage details -->
            <div class="w-full h-auto flex flex-col gap-4 col-span-2">
              <!-- blog des image -->
              <div class="w-full h-auto grid grid-cols-2 p-2 gap-2">
                <!-- one blogs -->
                <div class="w-full h-[33vh] overflow-hidden rounded-lg">
                  <img
                    src="./images/maison_13.jpg"
                    alt=""
                    class="w-full h-full object-cover rounded-lg filter hover:brightness-50 duration-500"
                  />
                </div>
                <!-- one blogs -->
                <div class="w-full h-[33vh] overflow-hidden rounded-lg">
                  <img
                    src="./images/maison_12.jpg"
                    alt=""
                    class="w-full h-full object-cover rounded-lg filter hover:sepia"
                  />
                </div>
                <!-- one blogs -->
                <div class="w-full h-[33vh] overflow-hidden rounded-lg">
                  <img
                    src="./images/maison_11.jpg"
                    alt=""
                    class="w-full h-full object-cover rounded-lg filter hover:grayscale"
                  />
                </div>
                <!-- one blogs -->
                <div class="w-full h-[33vh] overflow-hidden rounded-lg">
                  <img
                    src="./images/maison_14.jpg"
                    alt=""
                    class="w-full h-full object-cover rounded-lg"
                  />
                </div>
              </div>
              <!-- blog des img two -->
              <div
                class="w-full h-[40vh] bg-gray-50 flex flex-col rounded-lg p-2"
              >
                <!-- title -->
                <h1 class="text-sm uppercase text-gray-800 font-medium p-2">
                  Lorem ipsum dolor sit amet consectetur.
                </h1>
                <div
                  class="w-full h-[10vh] flex items-center gap-4 p-4 border rounded-lg"
                >
                  <!-- profile -->
                  <div
                    class="size-14 rounded-full bg-yellow-50 overflow-hidden"
                  >
                    <img
                      src="./images/maison_4.jpg"
                      alt=""
                      class="w-full h-full object-cover"
                    />
                  </div>
                  <div>
                    <h1 class="text-gray-900 font-medium">{{Auth::user()->name}}</h1>
                    <p class="text-sm text-gray-800 font-medium">Lorem</p>
                  </div>
                </div>
                <!-- two div -->
                <div class="w-full h-[25vh] p-2">
                  <!-- descripton -->
                  <p class="text-gray-800 font-medium text-sm">
                    Lorem ipsum dolor, sit amet consectetur adipisicing elit.
                    Hic iure corrupti nostrum dolores cumque. Nostrum! Lorem
                    ipsum dolor sit amet consectetur adipisicing elit.
                  </p>
                  <!-- blog contact -->
                  <div class="w-full h-[8vh] grid grid-cols-3 p-2 gap-2">
                    <!-- contact one -->
                    <div
                      class="w-full border border-sky-400 flex items-center p-2 rounded-lg bg-gray-200"
                    >
                      <i>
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
                      </i>
                      <!-- para -->
                      <a href="{{'https://wa.me/'.$post->numero}}" class="text-gray-900 font-medium">Cal</a>
                    </div>
                    <!-- contact one -->
                    <div
                      class="w-full border border-sky-400 flex items-center p-2 gap-2 rounded-lg bg-gray-200"
                    >
                      <i>
                        <svg
                          xmlns="http://www.w3.org/2000/svg"
                          width="1.5em"
                          height="1.5em"
                          viewBox="0 0 24 24"
                        >
                          <rect width="24" height="24" fill="none" />
                          <path
                            fill="currentColor"
                            d="m16.484 11.976l6.151-5.344v10.627zm-7.926.905l2.16 1.875c.339.288.781.462 1.264.462h.017h-.001h.014c.484 0 .926-.175 1.269-.465l-.003.002l2.16-1.875l6.566 5.639H1.995zM1.986 5.365h20.03l-9.621 8.356a.6.6 0 0 1-.38.132h-.014h.001h-.014a.6.6 0 0 1-.381-.133l.001.001zm-.621 1.266l6.15 5.344l-6.15 5.28zm21.6-2.441c-.24-.12-.522-.19-.821-.19H1.859a1.9 1.9 0 0 0-.835.197l.011-.005A1.86 1.86 0 0 0 0 5.855v12.172a1.86 1.86 0 0 0 1.858 1.858h20.283a1.86 1.86 0 0 0 1.858-1.858V5.855c0-.727-.419-1.357-1.029-1.66l-.011-.005z"
                          />
                        </svg>
                      </i>
                      <!-- para -->
                      <a href="{{'mailto:'.auth()->user()->email}}" class="text-gray-900 font-medium">Email</a>
                    </div>
                    <!-- contact one -->
                    <div
                      class="w-full border border-sky-400 flex items-center p-2 gap-2 rounded-lg bg-gray-200"
                    >
                      <i>
                        <svg
                          xmlns="http://www.w3.org/2000/svg"
                          width="1.5em"
                          height="1.5em"
                          viewBox="0 0 20 20"
                        >
                          <rect width="20" height="20" fill="none" />
                          <path
                            fill="currentColor"
                            d="M10 0c5.342 0 10 4.41 10 9.5c0 5.004-4.553 8.942-10 8.942a11 11 0 0 1-3.43-.546c-.464.45-.623.603-1.608 1.553c-.71.536-1.378.718-1.975.38c-.602-.34-.783-1.002-.66-1.874l.4-2.319C.99 14.002 0 11.842 0 9.5C0 4.41 4.657 0 10 0m0 1.4c-4.586 0-8.6 3.8-8.6 8.1c0 2.045.912 3.928 2.52 5.33l.02.017l.297.258l-.067.39l-.138.804l-.037.214l-.285 1.658a3 3 0 0 0-.03.337v.095q0 .007-.002.008c.007-.01.143-.053.376-.223l2.17-2.106l.414.156a9.6 9.6 0 0 0 3.362.605c4.716 0 8.6-3.36 8.6-7.543c0-4.299-4.014-8.1-8.6-8.1M5.227 7.813a1.5 1.5 0 1 1 0 2.998a1.5 1.5 0 0 1 0-2.998m4.998 0a1.5 1.5 0 1 1 0 2.998a1.5 1.5 0 0 1 0-2.998m4.997 0a1.5 1.5 0 1 1 0 2.998a1.5 1.5 0 0 1 0-2.998"
                          />
                        </svg>
                      </i>
                      <!-- para -->
                      <p class="text-gray-900 font-medium">Messager</p>
                    </div>
                  </div>

                  <button>
                    <a href="{{route('posts.edit',$post->id)}}">Modifier</a>
                  </button>
                </div>
              </div>
            </div>

            <!-- div description -->
            <div class=""></div>
          </div>
        </div>
      </div>
    </section>

    @endsection