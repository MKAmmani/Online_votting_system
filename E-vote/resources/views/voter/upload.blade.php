<x-app-layout>
       <!-- Hamburger Menu Button for Mobile -->
       <button class="md:hidden fixed top-4 left-4 z-50 p-2 bg-white rounded-lg shadow-md" aria-controls="mobileMenu"
              onclick="toggleMobileMenu()">
              <svg class="w-6 h-6 text-gray-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                     xmlns="http://www.w3.org/2000/svg">
                     <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7">
                     </path>
              </svg>
       </button>

       <!-- Sidebar for Mobile -->
       <div class="md:hidden fixed inset-0 bg-gray-800 bg-opacity-75 z-40 hidden" id="mobileMenuOverlay"
              onclick="closeMobileMenu()">
              <div id="mobileMenu"
                     class="bg-white w-64 h-full p-4 shadow-lg transform -translate-x-full transition-transform duration-300 ease-in-out"
                     onclick="event.stopPropagation()">
                     <ul class="space-y-2 mt-10">
                            <li><a href="#" class="text-blue-500 hover:text-blue-700"
                                          onclick="closeMobileMenu()">Welcome, {{ Auth::user()->name }}</a></li>
                            <li>
                                   <form action="{{ route('logout') }}" method="POST">
                                          @csrf
                                          <button type="submit" class="text-red-500 hover:text-red-700">Logout</button>
                                   </form>
                            </li>
                     </ul>
              </div>
       </div>

       <!-- Navigation Bar for Desktop -->
       <nav class="bg-white shadow-md p-4 hidden md:flex justify-between items-center w-full fixed top-0 z-40">
              <a href="{{ route('admin.dashboard') }}" class="text-xl font-bold text-gray-800">Voting Dashboard</a>
              <div class="flex items-center space-x-4">
                     <span class="text-gray-600">Welcome, {{ Auth::user()->name }}</span>
                     <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit"
                                   class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition duration-200">Logout</button>
                     </form>
              </div>
       </nav>


       <!-- Main Content Area -->
       <div class="flex-1 pt-20 md:pt-20 flex flex-col">
              <!-- Main Content -->
              <main class="flex-1 p-6 ml-0 md:ml-0">
                     <div class="bg-white rounded-xl shadow-lg p-6">
                            <h1 class="text-3xl font-bold text-gray-800 mb-4">Voter Upload</h1>
                            <p class="text-gray-600 mb-4">Upload an Excel file to add voter data.</p>
                            <p class="text-sm text-gray-500">Time: {{ now()->format('h:i A T, l, F j, Y') }}</p>

                            <!-- Error Messages -->
                            @if ($errors->any())
                                   <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
                                          <ul>
                                                 @foreach ($errors->all() as $error)
                                                        <li>{{ $error }}</li>
                                                 @endforeach
                                          </ul>
                                   </div>
                            @endif

                            <!-- Success Message -->
                            @if (session('success'))
                                   <div
                                          class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
                                          {{ session('success') }}
                                   </div>
                            @endif

                            <!-- Voter Upload Form -->
                            <form class="mt-6 space-y-4" action="{{ route('voter.store') }}" method="POST"
                                   enctype="multipart/form-data">
                                   @csrf
                                   <div>
                                          <label for="voter_file" class="block text-sm font-medium text-gray-700">Upload
                                                 Excel File</label>
                                          <input type="file" id="voter_file" name="voter_file" accept=".xlsx,.xls"
                                                 class="mt-1 w-full p-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400"
                                                 required>
                                          <p class="text-xs text-gray-500 mt-1">Supported formats: .xlsx, .xls</p>
                                   </div>
                                   <button type="submit"
                                          class="w-full bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600 transition duration-200"
                                          onclick="responsiveVoice.speak('Uploading voter data')">Upload Voters</button>
                            </form>
                     </div>

                     <!-- Audio Support -->
                     <div class="mt-6 text-center text-gray-500">
                            <span>Audio support for visually impaired users</span>
                            <span class="ml-2 cursor-pointer text-blue-500 hover:underline"
                                   onclick="responsiveVoice.speak('Upload an Excel file to add voter data.')">Play
                                   Audio</span>
                     </div>
              </main>
       </div>
       <script>
              function toggleMobileMenu() {
                     const overlay = document.getElementById('mobileMenuOverlay');
                     const menu = document.getElementById('mobileMenu');
                     overlay.classList.toggle('hidden');
                     menu.classList.toggle('-translate-x-full');
              }

              function closeMobileMenu() {
                     const overlay = document.getElementById('mobileMenuOverlay');
                     const menu = document.getElementById('mobileMenu');
                     overlay.classList.add('hidden');
                     menu.classList.add('-translate-x-full');
              }

              document.getElementById('voteForm').addEventListener('submit', function (event) {
                     if (!confirm('Please confirm your vote submission.')) {
                            event.preventDefault();
                     }
              });

       </script>
</x-app-layout>