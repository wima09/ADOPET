<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'ADOPET - Sahabat Terbaik Hewan')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/adopet.css') }}">

    <style>
        body {
            font-family: 'DM Sans', sans-serif;
            background: #FAF5EC;
            color: #26352d;
        }

        h1, h2, h3, h4 {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        * {
            scrollbar-width: thin;
            scrollbar-color: #b8c8ba #f5f5f0;
        }

        .adopet-container {
            width: min(1200px, 92%);
            margin-inline: auto;
        }

        .adopet-card {
            background: white;
            border: 1px solid #E9E0D0;
            border-radius: 20px;
            box-shadow: 0 5px 20px rgba(35, 55, 42, .04);
        }

        .adopet-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 22px;
            border-radius: 12px;
            background: #2F5D3A;
            color: white;
            font-weight: 700;
            transition: .2s ease;
        }

        .adopet-button:hover {
            background: #1F4128;
            transform: translateY(-2px);
        }

        .adopet-button-outline {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 11px 20px;
            border: 1px solid #2F5D3A;
            border-radius: 12px;
            color: #2F5D3A;
            font-weight: 700;
            transition: .2s ease;
        }

        .adopet-button-outline:hover {
            background: #edf3ed;
        }

        input, select, textarea {
            border-radius: 10px !important;
        }

        button, a {
            transition: all .2s ease;
        }
    </style>

    @stack('styles')
</head>

<body class="min-h-screen antialiased">

    @hasSection('content')
        @auth
            @unless (request()->routeIs('dashboard') || request()->is('pets'))
                <div class="bg-[#FAF5EC] pt-5">
                    <div class="adopet-container">
                        <a href="{{ route('dashboard') }}"
                            class="adopet-button-outline text-sm">
                            ← Kembali ke Dashboard
                        </a>
                    </div>
                </div>
            @endunless
        @endauth

        @yield('content')
    @else
        <div class="min-h-screen bg-[#FAF5EC]">
            @if (!request()->routeIs('payments.history'))
                @include('layouts.navigation')
            @endif

            @isset($header)
                <header class="bg-white border-b border-[#E9E0D0]">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <main>
                @auth
                    @unless (
                        request()->routeIs('dashboard') ||
                        request()->is('pets') ||
                        request()->is('adopsi')
                    )
                        <div class="adopet-container pt-5">
                            <a href="{{ route('dashboard') }}"
                                class="adopet-button-outline text-sm">
                                ← Kembali ke Dashboard
                            </a>
                        </div>
                    @endunless
                @endauth

                {{ $slot }}
            </main>
        </div>
        @endif

        {{-- FOOTER ADOPET --}}
        @include('components.footer')

        @stack('scripts')
    </body>
</html>