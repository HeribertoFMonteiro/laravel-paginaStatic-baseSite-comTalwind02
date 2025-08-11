<header class="bg-gray-900 text-white shadow-md sticky top-0 z-50 dark:bg-gray-800 dark:text-gray-200 transition-colors duration-300">
    <div class="container mx-auto flex items-center justify-between p-4">
        <a href="{{ url('/') }}" class="text-2xl font-bold tracking-wide hover:text-indigo-400 transition-colors duration-200">
            MinhaMarca
        </a>

        {{-- Botão hambúrguer para mobile --}}
        <button id="menu-btn" aria-label="Abrir menu" aria-expanded="false"
            class="block md:hidden focus:outline-none focus:ring-2 focus:ring-indigo-400 rounded">
            <svg class="w-8 h-8 text-white dark:text-gray-200" fill="none" stroke="currentColor" stroke-width="2"
                viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M4 6h16M4 12h16M4 18h16"></path>
            </svg>
        </button>

        {{-- Menu desktop --}}
        <nav id="menu" class="hidden md:flex space-x-8 text-lg">
            <a href="{{ url('/') }}" class="hover:text-indigo-400 transition-colors duration-200">Home</a>
            <a href="{{ url('/about') }}" class="hover:text-indigo-400 transition-colors duration-200">Sobre</a>
            <a href="{{ url('/contact') }}" class="hover:text-indigo-400 transition-colors duration-200">Contato</a>
            <a href="{{ url('/privacy') }}" class="hover:text-indigo-400 transition-colors duration-200">Política de Privacidade</a>
            <a href="{{ url('/terms') }}" class="hover:text-indigo-400 transition-colors duration-200">Termos de Uso</a>
        </nav>
    </div>

    {{-- Menu mobile --}}
    <nav id="mobile-menu" class="hidden bg-gray-800 md:hidden dark:bg-gray-700 text-center transition-colors duration-300">
        <a href="{{ url('/') }}" class="block px-6 py-3 border-b border-gray-700 hover:bg-gray-700 dark:border-gray-600 dark:hover:bg-gray-600 transition-colors duration-200">Home</a>
        <a href="{{ url('/about') }}" class="block px-6 py-3 border-b border-gray-700 hover:bg-gray-700 dark:border-gray-600 dark:hover:bg-gray-600 transition-colors duration-200">Sobre</a>
        <a href="{{ url('/contact') }}" class="block px-6 py-3 border-b border-gray-700 hover:bg-gray-700 dark:border-gray-600 dark:hover:bg-gray-600 transition-colors duration-200">Contato</a>
        <a href="{{ url('/privacy') }}" class="block px-6 py-3 border-b border-gray-700 hover:bg-gray-700 dark:border-gray-600 dark:hover:bg-gray-600 transition-colors duration-200">Política de Privacidade</a>
        <a href="{{ url('/terms') }}" class="block px-6 py-3 border-b border-gray-700 hover:bg-gray-700 dark:border-gray-600 dark:hover:bg-gray-600 transition-colors duration-200">Termos de Uso</a>
    </nav>

    <script>
        // Toggle menu mobile com acessibilidade
        const menuBtn = document.getElementById('menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');

        menuBtn.addEventListener('click', () => {
            const expanded = menuBtn.getAttribute('aria-expanded') === 'true';
            menuBtn.setAttribute('aria-expanded', !expanded);
            mobileMenu.classList.toggle('hidden');
        });
    </script>
</header>
