@extends('layouts.app')

@section('content')
<div class="bg-gray-100 min-h-screen font-sans">

    <!-- Héros -->
    <section class="bg-white py-20">
        <div class="container mx-auto px-6 text-center">
            <h1 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">
                Bonjour, je suis <span class="text-blue-600">Développeuse Web Laravel</span>
            </h1>
            <p class="text-gray-600 text-lg mb-8 max-w-2xl mx-auto">
                Je crée des sites web performants et des applications sur mesure pour les entreprises et les particuliers.
            </p>
            <a href="{{ route('projets') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg text-lg font-semibold shadow transition">
                Voir mes projets
            </a>
        </div>
    </section>

    <!-- Services -->
    <section class="py-16">
        <div class="container mx-auto px-6">
            <h2 class="text-3xl font-bold text-center text-gray-800 mb-12">Mes services</h2>
            <div class="grid md:grid-cols-3 gap-8">
                @php
                    $services = [
                        ['title' => 'Création de site web', 'desc' => 'Des sites modernes, responsives et optimisés pour vos besoins.'],
                        ['title' => 'Applications Laravel', 'desc' => 'Développement d\'applications puissantes avec Laravel et MySQL.'],
                        ['title' => 'Maintenance & Optimisation', 'desc' => 'Amélioration des performances, sécurité et assistance technique.'],
                    ];
                @endphp
                @foreach($services as $service)
                <div class="bg-white p-6 rounded-2xl shadow-md hover:shadow-xl transition hover:scale-105">
                    <h3 class="text-xl font-semibold text-blue-600 mb-3">{{ $service['title'] }}</h3>
                    <p class="text-gray-600">{{ $service['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    
    <!-- Section À propos -->
<section id="about"class="py-20 bg-gray-50">
    <div class="container mx-auto px-6 flex flex-col items-center text-center">
        <!-- Image -->
        <img src="{{ asset('images/moi.jpg') }}"
             alt="Photo de profil"
             class="w-40 h-40 md:w-48 md:h-48 rounded-full object-cover border-4 border-blue-300 shadow-lg mb-6 hover:scale-105 transition duration-300">

        <!-- Texte -->
        <h2 class="text-3xl font-bold text-gray-800 mb-2">Kh. Rania</h2>
        <p class="text-lg text-blue-600 font-medium mb-4">Développeuse Laravel</p>
        <p class="max-w-2xl text-gray-600 text-base">
            Passionnée par le développement web, je crée des applications modernes et efficaces avec Laravel,
            centrées sur les besoins de mes clients. Mon objectif est de transformer les idées en solutions concrètes et performantes.
        </p>
    </div>
</section>
    
    <!-- Projets récents -->
    <section class="bg-white py-16" id="projets">
        <div class="container mx-auto px-6">
            <h2 class="text-3xl font-bold text-center text-gray-800 mb-12">Projets récents</h2>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($projets as $projet)
                <div class="bg-gray-50 rounded-2xl shadow hover:shadow-md overflow-hidden transition hover:scale-105">
                    <img src="{{ asset($projet['image']) }}" alt="{{ $projet['titre'] }}" class="w-full h-40 object-cover">
                    <div class="p-5">
                        <h3 class="text-lg font-semibold text-gray-800">{{ $projet['titre'] }}</h3>
                        <p class="text-gray-600 text-sm mb-3">{{ Str::limit($projet['description'], 80) }}</p>
                        <a href="{{ route('projets.show', $projet['slug']) }}" class="text-blue-600 hover:underline text-sm font-semibold">
                            Voir le projet →
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    </section>

    

    <!-- Contact -->
    <section class="bg-blue-600 py-16 text-white text-center">
        <div class="container mx-auto px-6">
            <h2 class="text-3xl font-bold mb-4">Un projet en tête ?</h2>
            <p class="mb-6">N’hésitez pas à me contacter pour discuter de vos idées !</p>
            <a href="{{ route('contact') }}" class="bg-white text-blue-600 px-6 py-3 rounded-full font-semibold hover:bg-gray-100 transition">
                Me contacter
            </a>
        </div>
    </section>

</div>
@endsection
