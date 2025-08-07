<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio - {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
    html {
        scroll-behavior: smooth;
    }
        body {
        font-family: 'Raleway', sans-serif;
    }

    h1, h2, h3 {
        font-family: 'Playfair Display', serif;
    }
</style>
<link href="https://fonts.googleapis.com/css2?family=Raleway:wght@400;600;700&family=Playfair+Display:wght@600&display=swap" rel="stylesheet">
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">


</head>
<body>
<!-- Navbar -->
<nav class="bg-white/80 backdrop-blur shadow-md fixed w-full top-0 z-50">
    <div class="container mx-auto px-6 py-4 flex justify-between items-center">
        <a href="{{ url('/') }}" class="text-2xl font-bold text-blue-600">Rania.dev</a>

        <ul class="hidden md:flex space-x-6 text-gray-700 font-medium">
            <li><a href="{{ url('/') }}" class="hover:text-fuchsia-600 transition duration-300 hover:underline underline-offset-4">Accueil</a></li>
            <li><a href="{{ url('/projets') }}" class="hover:text-fuchsia-600 transition duration-300 hover:underline underline-offset-4">Projets</a></li>
            <li><a href="#about" class="hover:text-fuchsia-600 transition duration-300 hover:underline underline-offset-4">À propos</a></li>
            <li><a href="{{ url('/contact') }}" class="hover:text-fuchsia-600 transition duration-300 hover:underline underline-offset-4">Contact</a></li>
        </ul>

        <!-- Menu burger (mobile) -->
        <div class="md:hidden">
            <button id="menuToggle" class="text-gray-700 focus:outline-none">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>
    </div>

    <!-- Menu mobile (optionnel) -->
    <div id="mobileMenu" class="md:hidden hidden px-6 pb-4">
        <ul class="flex flex-col space-y-2 text-gray-700">
            <li><a href="{{ url('/') }}">Accueil</a></li>
            <li><a href="#projets">Projets</a></li>
            <li><a href="#about">À propos</a></li>
            <li><a href="#contact">Contact</a></li>
        </ul>
    </div>
</nav>

<script>
    document.getElementById('menuToggle').addEventListener('click', function () {
        const menu = document.getElementById('mobileMenu');
        menu.classList.toggle('hidden');
    });
</script>

<div class="container py-4" style="margin-top:150px;">
    @yield('content')
    @yield('content2')
    
   
</div>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init();
</script>

</body>
<!-- Footer -->
<footer class="bg-gray-100 py-8 mt-20 text-center">
    <div class="container mx-auto px-6">
        <p class="text-gray-700 font-medium">© {{ date('Y') }} Rania.dev. Tous droits réservés.</p>
        <div class="mt-2 space-x-4 text-blue-600">
            <a href="https://www.linkedin.com" class="hover:underline">LinkedIn</a>
            <a href="https://github.com" class="hover:underline">GitHub</a>
            <a href="#contact" class="hover:underline">Contact</a>
        </div>
    </div>
</footer>

</html>

