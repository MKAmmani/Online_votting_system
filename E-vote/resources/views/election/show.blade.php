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
              <div class="text-xl font-bold text-gray-800">Election Results</div>
              <div class="flex items-center space-x-4">
                     <span class="text-gray-600">Welcome, {{ Auth::user()->name }}</span>
                     <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type=" submit"
                            class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition duration-200">
                            Logout</button>
                     </form>
              </div>
       </nav>
       @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<!-- If you have validation errors from $request->validate() -->
@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

       <!-- Main Content Area -->
       <div class="flex-1 pt-20 md:pt-20 flex flex-col">
              <!-- Main Content -->
              <main class="flex-1 p-6 ml-0 md:ml-0">
                     <div class="bg-white rounded-xl shadow-lg p-6">
                            <h1 class="text-3xl font-bold text-gray-800 mb-4">Election Records</h1>
                            <p class="text-gray-600 mb-4">View and analyze election results.</p>
                            <p class="text-sm text-gray-500">Time: <span id="current-time"></span></p>

                            <!-- Election Results Table -->
                            <div class="mt-6 overflow-x-auto">
                                   <table class="w-full text-left border-collapse">
                                          <thead>
                                                 <tr class="bg-gray-200">
                                                        <th class="p-3 border-b">Role</th>
                                                        <th class="p-3 border-b">Candidate Name</th>
                                                        <th class="p-3 border-b">Department</th>
                                                        <th class="p-3 border-b">Votes</th>
                                                 </tr>
                                          </thead>
                                          <tbody>
                                                 @foreach ($positions as $position)
                                                                                            @foreach ($candidates->where('position', $position) as $candidate)
                                                                                                                                                                        <tr class="hover:bg-gray-100">
                                                                                                                                                                                              <td class="p-3 border-b">{{ $position }}</td>
                                                                                                                                                                                              <td class="p-3 border-b">{{ $candidate->name }}</td>
                                                                                                                                                                                              <td class="p-3 border-b">{{ $candidate->department->department_name ?? 'No Department' }}</td>
                                                                                                                                                                                              <td class="p-3 border-b">{{ $candidate->votes_count }}</td>
                                                                                                                                                                        </tr>
                                                                                                                                                           @endforeach
                                                                                     @endforeach
                                          </tbody>
                                   </table>
                            </div>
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

              function updateTime() {
                     const timeElement = document.getElementById('current-time');
                     const now = new Date().toLocaleString('en-US', {
                            timeZone: 'Africa/Lagos',
                            hour12: true,
                            hour: '2-digit',
                            minute: '2-digit',
                            weekday: 'long',
                            month: 'long',
                            day: 'numeric',
                            year: 'numeric'
                     });
                     // Format to match "05:26 PM WAT, Monday, August 25, 2025"
                     timeElement.textContent = now.replace(/,([^,]*)$/, ' WAT$1');
              }

              // Update time immediately and every minute
              updateTime();
              setInterval(updateTime, 60000);
       </script>
</x-app-layout>