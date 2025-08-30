<x-app-layout>
   <!-- Hamburger Menu Button for Mobile -->
    <button class="md:hidden fixed top-4 left-4 z-50 p-2 bg-white rounded-lg shadow-md" aria-controls="mobileMenu"
        onclick="toggleMobileMenu()">
        <svg class="w-6 h-6 text-gray-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"
            xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
        </svg>
    </button>

    <!-- Sidebar for Mobile -->
    <div class="md:hidden fixed inset-0 bg-gray-800 bg-opacity-75 z-40 hidden" id="mobileMenuOverlay"
        onclick="closeMobileMenu()">
        <div id="mobileMenu"
            class="bg-white w-64 h-full p-4 shadow-lg transform -translate-x-full transition-transform duration-300 ease-in-out"
            onclick="event.stopPropagation()">
            <ul class="space-y-2 mt-10">
                <li><a href="#" class="text-blue-500 hover:text-blue-700" onclick="closeMobileMenu()">Welcome, {{ Auth::user()->name }}</a></li>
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
        <a href="{{ route('election.results') }}" class="text-xl font-bold text-gray-800">Voting Dashboard</a>
        <div class="flex items-center space-x-4">
            <span class="text-gray-600">Welcome, {{ Auth::user()->name }}</span>
            <form action="{{ route('voter.logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition duration-200">Logout</button>
            </form>
        </div>
    </nav>

    <!-- Main Content Area -->
    <div class="flex-1 pt-16 md:pt-0 flex flex-col">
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
        <!-- Main Content -->
        <main class="flex-1 p-6 ml-0 md:ml-0">
            <!-- Dashboard Container -->
            <div class="container mx-auto">
                <!-- Header -->
                <div class="text-center mb-6">
                    <h1 class="text-3xl font-bold text-gray-800">Voting Dashboard</h1>
                    <p class="text-gray-600 mt-2">Welcome! Cast your vote securely.</p>
                    <p class="text-sm text-gray-500">Time: {{ now()->format('h:i A T, l, F j, Y') }}</p>
                </div>

                @if ($hasVoted)
                <div class="bg-white rounded-xl shadow-lg p-6 mb-6 text-center">
                    <h2 class="text-xl font-semibold text-green-700 mb-4">Thank You for Voting!</h2>
                    <p class="text-gray-600">Your vote has been recorded. View live results below.</p>
                    <!-- Add live results logic here (e.g., fetch vote counts) -->
                </div>
                @endif

                <!-- Voting Form -->
                 
                <form id="voteForm" action="{{ route('vote.submit') }}" method="POST">
                    @csrf
                    @foreach ($positions as $position)
                        <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
                            <h2 class="text-xl font-semibold text-gray-700 mb-4">{{ $position }}</h2>
                            <div class="space-y-4">
                                @foreach ($candidates->where('position', $position) as $candidate)
                                    <div class="flex items-center p-3 bg-gray-50 rounded-lg">
                                        <input type="radio" id="candidate_{{ $candidate->id }}"
                                            name="vote[{{ $position }}]" value="{{ $candidate->id }}"
                                            class="mr-3 text-blue-500 focus:ring-blue-400" required>
                                        <label for="candidate_{{ $candidate->id }}" class="text-gray-700">
                                            {{ $candidate->name }} - {{ $candidate->department->department_name ?? 'No Department' }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach

                    <!-- Submit Vote Section -->
                    <div class="bg-white rounded-xl shadow-lg p-6 mt-6">
                        <h2 class="text-xl font-semibold text-gray-700 mb-4">Submit Your Vote</h2>
                        <button type="submit" id="submitVote"
                            class="w-full bg-green-500 text-white py-2 rounded-lg hover:bg-green-600 transition duration-200">Submit Vote</button>
                        <p class="text-center text-sm text-gray-500 mt-2">A confirmation will be displayed before
                            submission.</p>
                    </div>
                </form>

                <!-- Audio Support -->
                <div class="mt-6 text-center text-gray-500">
                    <span>Audio support for visually impaired users</span>
                    <span class="ml-2 cursor-pointer text-blue-500 hover:underline"
                        onclick="alert('Audio playback initiated')">Play Audio</span>
                </div>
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