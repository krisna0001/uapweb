<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'bankRut - Tempat Nghuthang!')</title>
    
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        blue: tailwind.colors.indigo,
                    }
                }
            }
        }
    </script>
    
    <style>
        /* Mengambil font-family dari main.css Anda */
        @import url('https://fonts.googleapis.com/css2?family=UnifrakturCook:wght@700&display=swap');
        .font-fraktur {
            font-family: 'UnifrakturCook', cursive;
        }
    </style>
</head>
<body class="bg-gray-900 text-gray-300 font-sans">

    @include('components.header')

    @if (session('success'))
    <div id="toast" class="fixed top-4 right-4 bg-green-600 text-white px-6 py-4 rounded-lg shadow-lg z-50 animate-pulse">
        {{ session('success') }}
    </div>
    @endif

    @if (session('error'))
    <div id="toast" class="fixed top-4 right-4 bg-red-600 text-white px-6 py-4 rounded-lg shadow-lg z-50 animate-pulse">
        {{ session('error') }}
    </div>
    @endif

    <main>
        @yield('content')
    </main>

    @include('components.footer')

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const hamburgerButton = document.getElementById('hamburger-button');
            const menuMobile = document.getElementById('menu-mobile');

            if (hamburgerButton && menuMobile) {
                hamburgerButton.addEventListener('click', () => {
                    menuMobile.classList.toggle('hidden');
                });
            }
        });

        setTimeout(() => {
            const toast = document.getElementById('toast');
            if (toast) toast.remove();
        }, 3000);
    </script>

    @stack('scripts')
</body>
</html>