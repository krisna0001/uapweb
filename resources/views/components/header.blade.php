<header class="bg-gray-900 shadow-lg shadow-indigo-500/10 sticky top-0 z-50">
    <nav class="container mx-auto px-6 py-4 flex justify-between items-center">
        <a href="{{ url('/') }}" class="text-2xl font-bold text-indigo-500">bankRut</a>
        
        <div id="menu-desktop" class="hidden md:flex space-x-6">
            <a href="#about" class="text-gray-300 hover:text-indigo-400">Tentang Kami</a>
            <a href="#products" class="text-gray-300 hover:text-indigo-400">Produk</a>
            <a href="#how-it-works" class="text-gray-300 hover:text-indigo-400">Cara Kerja</a>
            <a href="#testimonials" class="text-gray-300 hover:text-indigo-400">Testimoni</a>
            <a href="#contact" class="text-gray-300 hover:text-indigo-400">Kontak</a>
        </div>

        <div class="flex items-center space-x-4">
            <a href="{{ url('/login') }}" class="text-gray-300 hover:text-indigo-400 hidden md:block">Login</a>
            <a href="#how-it-works" class="hidden md:block bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">Ajukan Sekarang</a>
            
            <div class="md:hidden">
                <button id="hamburger-button" class="text-gray-300 focus:outline-none">
                    <span class="sr-only">Buka menu</span>
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
                    </svg>
                </button>
            </div>
        </div>
    </nav>

    <div id="menu-mobile" class="hidden md:hidden px-6 pb-4 space-y-2 bg-gray-900">
        <a href="#about" class="block text-gray-300 hover:text-indigo-400">Tentang Kami</a>
        <a href="#products" class="block text-gray-300 hover:text-indigo-400">Produk</a>
        <a href="#how-it-works" class="block text-gray-300 hover:text-indigo-400">Cara Kerja</a>
        <a href="#testimonials" class="block text-gray-300 hover:text-indigo-400">Testimoni</a>
        <a href="#contact" class="block text-gray-300 hover:text-indigo-400">Kontak</a>
        <a href="{{ url('/login') }}" class="block text-indigo-400 font-bold">Login</a>
        <a href="#how-it-works" class="block bg-indigo-600 text-white text-center mt-2 px-4 py-2 rounded-lg hover:bg-indigo-700">Ajukan Sekarang</a>
    </div>
</header>