<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <!--<script src="https://cdn.tailwindcss.com"></script>-->

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gradient-to-br from-blue-100 to-indigo-200 min-h-screen flex items-center justify-center">
    <!-- Main Content -->
    <main class="flex-1 flex items-center justify-center p-6">
        <div class="bg-white rounded-xl shadow-lg p-8 max-w-md text-center">
            <h1 class="text-4xl font-bold text-gray-800 mb-4">Welcome to Our Voting System</h1>
            <p class="text-gray-600 mb-6">The School Online Voting System provides a secure and efficient platform for
                students to cast their votes for various positions. Designed with accessibility and transparency in
                mind, it ensures a fair election process for all departments.</p>
            <p class="text-sm text-gray-500 mb-6">Time: 03:57 PM WAT, Saturday, August 30, 2025</p>
            <div class="space-y-4">
                <a href="{{ route('login') }}"
                    class="w-full bg-blue-500 text-white px-6 py-3 rounded-lg hover:bg-blue-600 transition duration-200 block">Login
                    as Admin</a>
                <a href="{{ route('voter.login') }}"
                    class="w-full bg-green-500 text-white px-6 py-3 rounded-lg hover:bg-green-600 transition duration-200 block">Login
                    as Voter</a>
            </div>
        </div>
    </main>
</body>
<!-- Footer -->
<footer class="bg-gray-800 text-white text-center p-4 mt-auto">
    <p>&copy; 2025 School Online Voting System. All rights reserved.</p>
</footer>

</html>