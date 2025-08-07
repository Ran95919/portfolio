<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProjetController extends Controller
{
    // Liste des projets
    public function getProjets()
{
   $projets = [
            [
                'slug' => 'gestion-carburant',
                'titre' => 'Application de gestion de consommation de carburant',
                'description' => 'Suivi des consommations par véhicule avec statistiques',
                'image' => 'images/maquette-carburant.png',
                'demo' => '#',
            ],
            [
                'slug' => 'gestion-parc-informatique',
                'titre' => 'Création et gestion d’un parc informatique',
                'description' => 'Suivi des équipements informatiques et affectations',
                'image' => 'images/maquette-parc-info.png',
                'demo' => '#',
            ],
        ];

    return view('welcome', compact('projets'));
}

    public function index()
    {
        $projets = [
            [
                'slug' => 'gestion-carburant',
                'titre' => 'Application de gestion de consommation de carburant',
                'description' => 'Suivi des consommations par véhicule avec statistiques',
                'image' => 'images/maquette-carburant.png',
                'demo' => '#',
            ],
            [
                'slug' => 'gestion-parc-informatique',
                'titre' => 'Création et gestion d’un parc informatique',
                'description' => 'Suivi des équipements informatiques et affectations',
                'image' => 'images/maquette-parc-info.png',
                'demo' => '#',
            ],
        ];

        return view('projets', compact('projets'));
    }

    // Détails d’un projet
    public function show($slug)
    {
        $projets = [
            'gestion-carburant' => [
                'slug' => 'gestion-carburant',
                'titre' => 'Application de gestion de consommation de carburant',
                'description' => 'Application interne pour suivre les dépenses en carburant',
                'image' => 'images/maquette-carburant.png',
                'demo' => '#',
            ],
            'gestion-parc-informatique' => [
                'slug' => 'gestion-parc-informatique',
                'titre' => 'Création et gestion d’un parc informatique',
                'description' => 'Application interne pour suivre les équipements informatiques',
                'image' => 'images/maquette-parc-info.png',
                'demo' => '#',
            ],
        ];

        if (!isset($projets[$slug])) {
            abort(404); // si le slug est invalide
        }

        $projet = $projets[$slug];

        return view('show', compact('projet'));
    }
}
