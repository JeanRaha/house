


    
    <section  class="lg:w-full h-[100vh] fixed" id="page1">
                    <!-- div tableaux Donataire-->
            <div class="dashbord_div w-[100%] lg:w-[80%] h-[90vh] bg-gray-50 overflow-y-scroll  fixed right-0 bottom-0 flex flex-col " id="div2">
            <!-- div title -->
            <div class="lg:w-full h-auto px-2 py-3 flex items-center justify-between  bg-gray-100 fixed z-10">

               <h1 class="text-lg font-semibold">Gestion des Utilisateurs</h1>
               <form method="post" action="" class="w-[50%] h-auto flex items-center justify-center sticky right-6">
                <label for="rechercher">
                  <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4 absolute lg:left-10 top-2 left-3">
                     <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                   </svg>
                </label>
                  <input type="search" name="rechercher" id="rechercher" placeholder="Search..." class="py-1 lg:w-[90%] w-[100%]  px-8 outline-none border rounded">
               </form>
               
            </div>
            <!-- div  -->
             <div class="lg:w-full h-[50vh] lg:p-10">
               <div class="lg:container mx-auto p-6">
                  <h1 class="lg:text-2xl font-bold mb-4">Tableau des Users</h1>
          
                  <div class="overflow-x-auto bg-white shadow rounded-lg">
                      <table class="min-w-full divide-y divide-gray-200">
                          <thead class="bg-gray-50">
                              <tr>
                                  <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">N°</th>
                                  <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Image</th>
                                  <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nom</th>
                                  <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                  <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">role</th>
                                  <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                              </tr>
                          </thead>
                          <tbody class="bg-white divide-y divide-gray-200 relative">
                            @foreach ( $users as $user )
                            
                       
                              <tr>
                                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{$user->id}}</td>
                                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 ">
                                     @if ($user->image != "")
                                    <img src="{{asset('images/'.$user->image)}}" alt="" class="size-10 rounded-full border border-gray-950">
                                    @endif
                                  </td>
                                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{$user->name}}</td>
                                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{$user->email}}</td>
                                  <!-- <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{$user->role}}</td> -->
                                   <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                  <select name="user_role" id="user_role" class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <option value="{{$user->role}}">{{$user->role}}</option>
                                  </select>
                                  </td>
                                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                      <!-- <button class="text-blue-600 hover:text-blue-900" onclick="editUser('Jean Raha', 'jeanraha@gmail.com', 'Administrateur')">Modifier</button> -->
                                      <a href="{{route('user.edit',$user->id)}}" class="text-red-200 hover:text-sky-100  bg-sky-500 px-5 py-2" onclick="deleteUser('Jean Raha')">Updater</a>
                                                                            <!-- <button class="text-blue-600 hover:text-blue-900" onclick="editUser('Jean Raha', 'jeanraha@gmail.com', 'Administrateur')">Modifier</button> -->
                                      <a href="{{route('user.destroy',$user->id)}}" class="text-red-200 hover:text-red-900  bg-red-500 px-5 py-2" onclick="deleteUser('Jean Raha')">Delete</a>
                                  </td>
                                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">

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



