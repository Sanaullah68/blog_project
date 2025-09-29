<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'My Blog') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        function toggleMenu() {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        }
    </script>
</head>
<body class="bg-gray-100 text-gray-900">

    <!-- Navbar -->
    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-4">
            <div class="flex justify-between items-center h-16">

                <!-- Logo -->
                <a href="{{ url('/') }}" class="text-2xl font-bold text-indigo-600 hover:text-indigo-700 transition">
                    My Blog
                </a>

                <!-- Desktop Menu -->
                <div class="hidden md:flex space-x-6">
                    <a href="{{ route('posts.index') }}" class="text-gray-700 hover:text-indigo-600 transition">All Posts</a>
                    <a href="#" class="text-gray-700 hover:text-indigo-600 transition">About</a>
                    <a href="#" class="text-gray-700 hover:text-indigo-600 transition">Contact</a>
                </div>

                <!-- Create Post Button -->
                <div class="hidden md:block">
                    <a href="{{ route('posts.create') }}"
                       class="bg-indigo-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-indigo-700 transition shadow">
                        + Create Post
                    </a>
                </div>

                <!-- Mobile Hamburger -->
                <button class="md:hidden text-gray-700 focus:outline-none" onclick="toggleMenu()">
                    ☰
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-gray-50 border-t border-gray-200">
            <div class="px-4 py-3 space-y-2">
                <a href="{{ route('posts.index') }}" class="block text-gray-700 hover:text-indigo-600">All Posts</a>
                <a href="#" class="block text-gray-700 hover:text-indigo-600">About</a>
                <a href="#" class="block text-gray-700 hover:text-indigo-600">Contact</a>
                <a href="{{ route('posts.create') }}"
                   class="block bg-indigo-600 text-white px-4 py-2 rounded-lg font-medium text-center hover:bg-indigo-700 transition shadow">
                    + Create Post
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mx-auto px-4 py-6">
        @yield('content')
    </div>

</body>
</html>
