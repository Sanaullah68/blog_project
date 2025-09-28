<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'My Blog') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-900">

    <!-- Navbar -->
    <nav class="bg-white shadow p-4 mb-6">
        <div class="container mx-auto flex justify-between">
            <a href="{{ url('/') }}" class="text-xl font-bold text-blue-600">My Blog</a>
            <a href="{{ route('posts.index') }}" class="text-gray-700 hover:text-blue-600">All Posts</a>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mx-auto px-4">
        @yield('content')
    </div>

</body>
</html>
