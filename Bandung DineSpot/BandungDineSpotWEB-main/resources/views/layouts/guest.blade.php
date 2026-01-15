<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ config('app.name', 'BandungDinespot') }}</title>

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;700;800&display=swap" rel="stylesheet">

    {{-- Icons --}}
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">

    {{-- Tailwind CDN (SAMA PERSIS DENGAN layouts/app) --}}
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: '#13ec13',
                        'primary-dark': '#0fb80f',
                        'background-light': '#f8fcf8',
                        'background-dark': '#102210',
                        'surface-light': '#ffffff',
                        'surface-dark': '#1a331a',
                        'text-main-light': '#0d1b0d',
                        'text-main-dark': '#e7f3e7',
                        'text-secondary-light': '#4c9a4c',
                        'text-secondary-dark': '#8ac68a',
                    },
                    fontFamily: {
                        display: ['Plus Jakarta Sans', 'sans-serif'],
                    },
                }
            }
        }
    </script>
</head>

<body
    class="bg-background-light dark:bg-background-dark
           text-text-main-light dark:text-text-main-dark
           font-display antialiased transition-colors duration-300">

<div class="relative flex min-h-screen flex-col">

    {{-- NAVBAR --}}
    @include('partials.navbar')

    {{-- CONTENT --}}
    <main class="flex-grow">
        @yield('content')
    </main>

    {{-- FOOTER --}}
    @include('partials.footer')

</div>

</body>
</html>
