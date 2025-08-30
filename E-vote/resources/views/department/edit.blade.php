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
       <div class="flex-1 pt-20 md:pt-20 flex flex-col"> <!-- Small margin below navbar -->
              <!-- Main Content -->
              <main class="flex-1 p-6 ml-0 md:ml-0">
                     <div class="bg-white rounded-xl shadow-lg p-6">
                            <h1 class="text-3xl font-bold text-gray-800 mb-4">Edit Department</h1>
                            <p class="text-gray-600 mb-4">Update details for the department.</p>
                            <p class="text-sm text-gray-500">Time: {{ now()->format('h:i A T, l, F j, Y') }}</p>

                            <!-- Edit Department Form -->
                            <form class="mt-6 space-y-4" action="{{ route('department.update', $department->id) }}"
                                   method="POST">
                                   @csrf
                                   @method('PUT')
                                   <div>
                                          <label for="department_name"
                                                 class="block text-sm font-medium text-gray-700">Department Name</label>
                                          <input type="text" id="department_name" name="department_name"
                                                 value="{{ $department->department_name }}"
                                                 class="mt-1 w-full p-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400"
                                                 placeholder="e.g., Electrical Engineering" required>
                                   </div>
                                   <button type="submit"
                                          class="w-full bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition duration-200">Update
                                          Department</button>
                            </form>
                     </div>

                     <!-- Audio Support -->
                     <div class="mt-6 text-center text-gray-500">
                            <span>Audio support for visually impaired users</span>
                            <span class="ml-2 cursor-pointer text-blue-500 hover:underline"
                                   onclick="alert('Audio playback initiated')">Play Audio</span>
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