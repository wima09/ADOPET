
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'ADOPET') }} - Login</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#FAF5EC] font-sans text-[#26352D] antialiased">

    <main class="flex min-h-screen flex-col items-center justify-center px-4 py-8 sm:px-6">

        <a href="/" class="mb-7 flex items-center gap-3">
            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#2F5D3A] text-2xl text-white shadow-lg">
                🐾
            </div>
            <div>
                <h1 class="text-2xl font-extrabold tracking-tight text-[#2F5D3A]">
                    ADOPET
                </h1>
                <p class="text-xs font-medium tracking-wide text-[#A67C52]">
                    Sahabat Terbaik Hewan
                </p>
            </div>
        </a>

        <div class="w-full max-w-md rounded-3xl border border-[#E8EDE6] bg-white p-6 shadow-[0_15px_50px_rgba(36,76,56,0.08)] sm:p-9">
            {{ $slot }}
        </div>

        <p class="mt-7 text-center text-xs text-[#89958B]">
            © {{ date('Y') }} ADOPET. Peduli, Sayangi, Adopsi.
        </p>

    </main>

</body>
</html>
