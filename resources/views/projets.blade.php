@extends('layouts.app')

@section('content')
<div class="container mx-auto max-w-7xl py-10 px-4">
    <h1 class="text-4xl font-bold text-gray-800 mb-10 text-center flex items-center justify-center gap-2">
   <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
     <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 18l6-6-6-6M8 6l-6 6 6 6" />
   </svg>
   Mes projets
</h1>


    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach($projets as $projet)
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition duration-300 group">
            <img src="{{ asset($projet['image']) }}" alt="{{ $projet['titre'] }}" class="w-full h-48 object-cover group-hover:scale-105 transition-transform duration-300">
            <div class="p-5">
                <h2 class="text-xl font-semibold text-gray-800 mb-2">{{ $projet['titre'] }}</h2>
                <p class="text-gray-600 text-sm mb-4">{{ Str::limit($projet['description'], 100) }}</p>
               <a href="{{ route('projets.show', ['slug' => $projet['slug']]) }}" 
   class="inline-flex items-center bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-4 py-2 rounded-lg shadow transition duration-300">
   Voir plus
   <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
       <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
   </svg>
</a>

            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
