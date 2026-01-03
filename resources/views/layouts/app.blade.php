<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Distance Matrix Tool</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body class="bg-gray-100 min-h-screen">
    <nav class="bg-indigo-600 text-white p-4 text-lg font-semibold">
        🚀 Distance Matrix Calculator
    </nav>

    <main class="p-6">
        @yield('content')
    </main>

    @stack('scripts')
</body>

</html>