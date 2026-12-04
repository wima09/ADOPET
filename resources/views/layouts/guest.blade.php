<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'ADOPET') }} - Login</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600;700&family=Nunito:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" href="{{ asset('images/adopet-icon.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#F8F0E0] font-sans text-[#233738] antialiased">

    <main class="flex min-h-screen flex-col items-center justify-center px-4 py-8 sm:px-6">

        <a href="/" class="mb-6 flex items-center justify-center" aria-label="ADOPET">
            <img src="{{ asset('images/adopet-logo.png') }}" alt="ADOPET" class="h-32 w-auto">
        </a>

        <div class="w-full max-w-md rounded-3xl border border-[#E3EFF0] bg-white p-6 shadow-[0_15px_50px_rgba(0,103,109,0.08)] sm:p-9">
            {{ $slot }}
        </div>

        <p class="mt-7 text-center text-xs text-[#76A5A8]">
            © {{ date('Y') }} ADOPET. Peduli, Sayangi, Adopsi.
        </p>

    </main>

</body>
</html>