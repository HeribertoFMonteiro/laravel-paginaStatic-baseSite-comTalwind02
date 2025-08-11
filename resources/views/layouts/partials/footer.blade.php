<footer class="bg-gray-900 text-gray-300 py-12 mt-12">
    <div class="container mx-auto grid grid-cols-1 md:grid-cols-4 gap-8 px-6">

        {{-- Sobre a empresa --}}
        <div>
            <h3 class="text-white font-semibold mb-4">MinhaMarca</h3>
            <p class="text-sm leading-relaxed">
                Sua empresa confiável para soluções digitais modernas e eficientes. Transformamos ideias em realidade!
            </p>
        </div>

        {{-- Links importantes --}}
        <div>
            <h4 class="text-white font-semibold mb-4">Links úteis</h4>
            <ul class="space-y-2 text-sm">
                <li><a href="{{ url('/') }}" class="hover:text-indigo-400 transition">Home</a></li>
                <li><a href="{{ url('/about') }}" class="hover:text-indigo-400 transition">Sobre</a></li>
                <li><a href="{{ url('/contact') }}" class="hover:text-indigo-400 transition">Contato</a></li>
                <li><a href="{{ url('/privacy') }}" class="hover:text-indigo-400 transition">Política de Privacidade</a></li>
                <li><a href="{{ url('/terms') }}" class="hover:text-indigo-400 transition">Termos de Uso</a></li>
                <li><a href="{{ url('/cookies') }}" class="hover:text-indigo-400 transition">Cookies</a></li>
                <li><a href="{{ url('/sitemap.xml') }}" class="hover:text-indigo-400 transition">Sitemap</a></li>
            </ul>
        </div>

        {{-- Contato --}}
        <div>
            <h4 class="text-white font-semibold mb-4">Contato</h4>
            <address class="not-italic text-sm space-y-2">
                <p>Rua Exemplo, 123<br />Cidade, Estado, CEP</p>
                <p>Telefone: <a href="tel:+5511999999999" class="hover:text-indigo-400">+55 (11) 99999-9999</a></p>
                <p>Email: <a href="mailto:contato@minhamarca.com" class="hover:text-indigo-400">contato@minhamarca.com</a></p>
            </address>
        </div>

        {{-- Redes sociais --}}
        <div>
            <h4 class="text-white font-semibold mb-4">Siga-nos</h4>
            <div class="flex space-x-4 text-xl">
                <a href="#" aria-label="Facebook" class="hover:text-indigo-400 transition" target="_blank" rel="noopener">
                    <!-- ícone Facebook SVG -->
                </a>
                <a href="#" aria-label="Twitter" class="hover:text-indigo-400 transition" target="_blank" rel="noopener">
                    <!-- ícone Twitter SVG -->
                </a>
                <a href="#" aria-label="Instagram" class="hover:text-indigo-400 transition" target="_blank" rel="noopener">
                    <!-- ícone Instagram SVG -->
                </a>
            </div>
        </div>

    </div>

    <div class="mt-12 border-t border-gray-700 pt-6 text-center text-xs text-gray-500">
        © 2025 MinhaMarca. Todos os direitos reservados.
    </div>
</footer>
