<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Blog</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

    <!-- Navbar -->
    <nav class="bg-white shadow p-4 mb-6">
        <div class="max-w-5xl mx-auto flex justify-between items-center">
            <a href="{{ route('posts.index') }}">
                <h1 class="text-xl font-bold text-gray-800">My Blog</h1>
            </a>
            <div class="space-x-4">
                @auth
                    <span class="text-gray-700">Hi, {{ auth()->user()->name }}</span>
                    <a href="{{ route('dashboard') }}" class="text-gray-700 hover:text-indigo-600">Dashboard</a>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="text-red-600 hover:text-red-800">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-gray-700 hover:text-indigo-600">Login</a>
                    <a href="{{ route('register') }}" class="text-gray-700 hover:text-indigo-600">Register</a>
                @endauth
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-4">
        @yield('content')
    </div>

</body>
</html>
