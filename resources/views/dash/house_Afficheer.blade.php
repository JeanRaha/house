    <section class="lg:w-full h-[100vh] fixed" id="page1">
            <!-- div tableaux evenement-->
            <div class="dashbord_div w-[100%] lg:w-[80%] h-[90vh] bg-gray-50 overflow-y-scroll  fixed right-0 bottom-0 flex flex-col " id="div4">
            <!-- div title -->
                <div class="w-full h-auto px-2 flex items-center justify-between bg-gray-100 md:flex-row py-2 fixed ">
                    <h1 class="text-lg font-semibold">House Posts</h1>

                    <a href="{{route('posts.create')}}" class="px-6 py-2 bg-[#00c3f9] font-medium text-white rounded-lg sticky right-8"><button>Add House</button></a>
                </div>
             
            <!-- div  -->
             <div class="lg:w-full h-[50vh] p-4 ">
               <div class="container mx-auto  my-20">
                  <!-- <h1 class="text-2xl font-bold mb-4">Tableau de Donataire</h1> -->
          
                  <div class="table overflow-x-auto bg-white shadow rounded-lg">
                      <table class="min-w-full divide-y divide-gray-200">
                          <thead class="bg-gray-50">
                              <tr>
                                  <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">N°</th>
                                  <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Title</th>
                                  <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">image</th>
                                  <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                                  <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quartier</th>
                                  <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Numero</>
                                  <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                              </tr>
                          </thead>
                          <tbody class="bg-white divide-y divide-gray-200">
                            <!-- Fetching data from database -->
                                @foreach ( $posts as $post)

                              <tr>
                                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $post->id }}</td>
                                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $post->title }}</td>
                                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <img src="{{ asset('storage/'.$post->image) }}" alt="" class="size-10 rounded-full border">
                                  </td>
                                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $post->content }}</td>
                                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $post->quartier }} </td>
                                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $post->numero }}</td>
                                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                      <button class="px-5 py-2 text-blue-200 hover:text-blue-900 bg-blue-500" onclick="editUser('Aide les orphelins', 'jean.jpg', 'Journee international des enfants')">Modifier</button>
                                      <button class="text-red-200 hover:text-red-900  bg-red-500 px-5 py-2" onclick="deleteUser('Aide les orphelins')">Supprimer</button>
                                  </td>
                              </tr>
                                                            
                                @endforeach

                          </tbody>
                      </table>
                  </div>
              </div>
             </div>
            </div>
    </section>
