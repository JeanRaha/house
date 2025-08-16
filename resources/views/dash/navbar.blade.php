


<!-- navbar -->
    <!-- navbar -->
    <nav class="w-full h-[10vh] flex justify-between items-center gap-5 px-2 sticky top-0 bg-[#00c3f9] z-10 md:px-5">
        <!-- logo  -->
        <h1 class="text-2xl font-semibold text-white">Stundent House Assistance</h1> 

        <!-- barre de recherche -->
        <div class="w-[40%] h-[2rem] relative">
            <input type="search" name="search" id="search" placeholder="Search..."  class="w-full h-full border rounded outline-none bg-blue-50 pl-11 pr-1">

            <label for="search" class="w-10 h-full absolute top-0 flex justify-center items-center ">
                <svg xmlns="http://www.w3.org/2000/svg" width="1.2rem" height="1.2rem" fill="currentColor" class="bi bi-search" viewBox="0 0 16 16">
                    <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0"/>
                </svg>
            </label>
            
        </div>
        

        <!-- notification et profile -->
        <div class="w-auto h-auto flex justify-between gap-6">
            <!-- notification -->
            <div class="w-auto h-12 flex justify-center items-center relative">
                <svg xmlns="http://www.w3.org/2000/svg" width="2rem" height="2rem" fill="currentColor" class="bi bi-bell-fill text-white" viewBox="0 0 16 16">
                    <path d="M8 16a2 2 0 0 0 2-2H6a2 2 0 0 0 2 2m.995-14.901a1 1 0 1 0-1.99 0A5 5 0 0 0 3 6c0 1.098-.5 6-2 7h14c-1.5-1-2-5.902-2-7 0-2.42-1.72-4.44-4.005-4.901"/>
                </svg>
                <!-- lorsque rouwCount sera superieur a zero le point rouge s'affichera sinon rien -->
                <p class="w-3 h-3 bg-red-400 rounded-full absolute top-2 right-1 border border-red-400"></p>
            </div>
            <!-- c'est aussi un lien vers le profile -->
            <a href="{{route('admin.profil')}}" class="admin flex items-center justify-center h-auto cursor-pointer">
                <div class="border w-12 h-12 rounded-full"></div>
            </a>
        </div>
        
    </nav>



