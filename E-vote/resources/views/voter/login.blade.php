<x-guest-layout>
       <!-- Header -->
       <div class="text-center mb-6">
              <h1 class="text-3xl font-bold text-gray-800">NACOS Online Voting System Login for Voters
              </h1>
              <p class="text-gray-600 mt-2">Secure and accessible voting for NACOS elections</p>
              <p class="text-sm text-gray-500 mt-2">Time: 04:37 PM WAT, Saturday, August 30, 2025</p>
       </div>

       <!-- Login Form -->
       <form method="POST" action="{{ route('voter.login') }}"
              class="w-full max-w-md space-y-4 bg-white p-6 rounded-xl shadow-lg">
              @csrf
              <div>
                     <label for="registration_number"
                            class="item-left sblock text-sm font-medium text-gray-700">Registration
                            Number</label>
                     <input type="text" id="registration_number" name="registration_number"
                            placeholder="e.g., CST/21/SWE/00687"
                            class="mt-1 w-full p-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400"
                            required aria-label="Registration Number">
                     @error('registration_number')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                     @enderror
              </div>
              <div>
                     <label for="phone_number" class="block text-sm font-medium text-gray-700">Phone
                            Number</label>
                     <input type="tel" id="phone_number" name="phone_number" placeholder="e.g., +2348012345678"
                            class="mt-1 w-full p-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400"
                            required aria-label="Phone Number">
                     @error('phone_number')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                     @enderror
              </div>
              <div>
                     <input type="checkbox" id="remember" name="remember" aria-label="Remember Me">
                     <label for="remember" class="text-sm text-gray-700">Remember Me</label>
              </div>
              <button type="submit"
                     class="w-full bg-blue-500 text-white py-2 rounded-lg hover:bg-blue-600 transition duration-200">Login</button>
       </form>

       <!-- Error Messages -->
       @if ($errors->any())
              <div class="alert text-red-500 text-center mt-4">
                     @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                     @endforeach
              </div>
       @endif

       <!-- Audio Support -->
       <div class="mt-6 text-center text-gray-500">
              <span>Audio support for visually impaired users</span>
              <span class="ml-2 cursor-pointer text-blue-500 hover:underline"
                     onclick="responsiveVoice.speak('Enter your registration number and phone number to login.')">Play
                     Audio</span>
       </div>
       <script src="https://code.responsivevoice.org/responsivevoice.js"></script>
       <script>
              @if ($errors->any())
                     responsiveVoice.speak("Error: {{ $errors->first() }}");
              @endif
       </script>
</x-guest-layout>