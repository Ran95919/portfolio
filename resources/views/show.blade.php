@extends('layouts.app')

@section('content')
<div class="container mx-auto max-w-5xl py-10 px-4">
    <div class="bg-white rounded-2xl shadow-lg p-6">
        <h1 class="text-4xl font-bold text-gray-800 mb-4">{{ $projet['titre'] }}</h1>
        <p class="text-lg text-gray-600 mb-6">{{ $projet['description'] }}</p>

        @if($projet['demo'] !== '#')
            <a href="{{ $projet['demo'] }}" target="_blank" class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2 rounded-lg transition">
                🚀 Voir la démo
            </a>
        @endif

        <div class="mt-10 space-y-6 text-gray-700 text-base leading-relaxed">
            @if($projet['image'] === 'images/maquette-parc-info.png')
                <div class="bg-gray-50 p-6 rounded-xl shadow-inner">
                    <p><strong>📂 Type de projet :</strong> Application web interne pour entreprise</p>
                    <p><strong>🛠 Technologies :</strong> Laravel 9, PHP 8, MySQL, Blade, Bootstrap</p>

                    <p class="mt-4 font-semibold text-lg">🎯 Objectifs :</p>
                    <ul class="list-disc list-inside ml-4 space-y-1">
                        <li>Suivre tous les équipements informatiques de l’entreprise</li>
                        <li>Gérer les affectations aux utilisateurs</li>
                        <li>Suivre les interventions et les historiques</li>
                    </ul>

                    <p class="mt-4 font-semibold text-lg">🧩 Fonctionnalités :</p>
                    <ul class="list-disc list-inside ml-4 space-y-1">
                        <li>Ajout/modification/suppression des équipements</li>
                        <li>Attribution des postes aux employés</li>
                        <li>Historique des affectations et pannes</li>
                        <li>Gestion des interventions (maintenance, remplacement...)</li>
                    </ul>

                    <p class="mt-4"><strong>🎓 Mon rôle :</strong> Conception et développement complet – base de données, logique Laravel, interface utilisateur</p>
                </div>

                <div class="mt-6">
                    <p class="font-semibold mb-2">🖼️ Maquette du projet :</p>
                    <img src="{{ asset('images/maquette-parc-info.png') }}" alt="Maquette gestion parc informatique" class="rounded-lg shadow-lg w-full">
                </div>

            @elseif($projet['image'] === 'images/maquette-carburant.png')
                <div class="bg-gray-50 p-6 rounded-xl shadow-inner">
                    <p><strong>📂 Type de projet :</strong> Application web interne</p>
                    <p><strong>🛠 Technologies :</strong> Laravel 9, PHP 8, MySQL, Blade, Bootstrap, Charts.js</p>

                    <p class="mt-4 font-semibold text-lg">🎯 Objectifs :</p>
                    <ul class="list-disc list-inside ml-4 space-y-1">
                        <li>Suivre la consommation de carburant par véhicule</li>
                        <li>Générer des statistiques filtrables</li>
                        <li>Optimiser les dépenses en carburant</li>
                    </ul>

                    <p class="mt-4 font-semibold text-lg">🧩 Fonctionnalités :</p>
                    <ul class="list-disc list-inside ml-4 space-y-1">
                        <li>Ajout/modification/suppression de consommations</li>
                        <li>Filtrage par période et par véhicule</li>
                        <li>Graphiques dynamiques (barres, camemberts)</li>
                        <li>Vue globale + statistiques par véhicule</li>
                    </ul>

                    <p class="mt-4"><strong>🎓 Mon rôle :</strong> Développement complet en Laravel – backend et front-end</p>
                </div>

                <div class="mt-6">
                    <p class="font-semibold mb-2">🖼️ Maquette du projet :</p>
                    <img src="{{ asset('images/maquette-carburant.png') }}" alt="Maquette consommation carburant" class="rounded-lg shadow-lg w-full">
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
