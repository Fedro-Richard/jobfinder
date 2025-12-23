<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>JobFinder - Lowongan Kerja</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800 font-sans flex flex-col min-h-screen">

    <header class="bg-blue-600 text-white p-4 mb-6">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-xl font-bold">JobFinder Kabupaten Bandung</h1>
            @include('partials.navbar')
        </div>
    </header>

    <main class="container mx-auto px-4 pb-12 flex-grow">
        @yield('content')
    </main>

    <footer class="bg-gray-200 text-center py-4 border-t border-gray-300">
        <div class="container mx-auto">
            <p class="text-sm text-gray-600">&copy; 2025 JobFinder Bandung</p>
        </div>
    </footer>

</body>
</html>
