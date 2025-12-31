@extends('layouts.admin')

@section('title', 'Détail du devis')

@section('content')
<div class="max-w-4xl mx-auto py-10">

    {{-- Bouton retour --}}
    <a href="{{ route('admin.quote_requests.index') }}"
       class="inline-flex items-center gap-2 text-red-700 hover:text-red-800 font-semibold mb-6">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
        </svg>
        Retour à la liste
    </a>

    <h1 class="text-3xl font-bold text-gray-900 mb-8">Détail de la demande #{{ $quote->id }}</h1>

    <div class="bg-gray-900 text-white shadow-xl rounded-2xl p-8 space-y-6">

        {{-- Section Informations personnelles --}}
        <div class="border-b border-gray-700 pb-4">
            <h2 class="text-xl font-semibold mb-3 text-red-700">Informations personnelles</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <p><span class="font-semibold">Nom :</span> {{ $quote->firstname }} {{ $quote->lastname }}</p>
                <p><span class="font-semibold">Email :</span> {{ $quote->email }}</p>
                <p><span class="font-semibold">Téléphone :</span> {{ $quote->phone }}</p>
            </div>
        </div>

        {{-- Section Adresses --}}
        <div class="border-b border-gray-700 pb-4">
            <h2 class="text-xl font-semibold mb-3 text-red-700">Adresses</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <p><span class="font-semibold">Adresse départ :</span> {{ $quote->from_address }}</p>
                <p><span class="font-semibold">Adresse arrivée :</span> {{ $quote->to_address }}</p>
            </div>
        </div>

        {{-- Section Détails du déménagement --}}
        <div class="border-b border-gray-700 pb-4">
            <h2 class="text-xl font-semibold mb-3 text-red-700">Détails du déménagement</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <p><span class="font-semibold">Date :</span> {{ $quote->move_date }}</p>
                <p><span class="font-semibold">Volume :</span> {{ $quote->surface ?? '—' }}</p>
                <p><span class="font-semibold">Formule :</span> {{ $quote->formule ?? '—' }}</p>
                <p><span class="font-semibold">Statut :</span>
                    @if($quote->status === 'traite')
                        <span class="bg-red-700 px-3 py-1 rounded-full text-sm">Traité</span>
                    @else
                        <span class="bg-gray-800 px-3 py-1 rounded-full text-sm">Non traité</span>
                    @endif
                </p>
            </div>
        </div>
        {{-- Section Description --}}
<div class="border-b border-gray-700 pb-4">
    <h2 class="text-xl font-semibold mb-3 text-red-700">Description du client</h2>

    <div class="bg-gray-800 rounded-xl p-4 text-gray-200 whitespace-pre-line">
        {{ $quote->description ?? 'Aucune description fournie.' }}
    </div>
</div>


        {{-- Actions --}}
        <div class="mt-6 flex flex-wrap gap-3">
            {{-- Télécharger PDF --}}
            <a href="{{ route('admin.quotes.pdf', $quote->id) }}"
               class="inline-flex items-center gap-2 px-5 py-2 rounded-lg bg-red-700 hover:bg-red-800 text-white font-semibold transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M12 3v12m0 0l3-3m-3 3l-3-3m9 9H6a2 2 0 01-2-2V7a2 2 0 012-2h7"/>
                </svg>
                Télécharger PDF
            </a>

            {{-- Changer statut --}}
            <form action="{{ route('admin.quotes.status', $quote->id) }}" method="POST">
                @csrf
                <button type="submit"
                        class="inline-flex items-center gap-2 px-5 py-2 rounded-lg {{ $quote->status === 'traite' ? 'bg-gray-700 hover:bg-gray-800' : 'bg-red-700 hover:bg-red-800' }} text-white font-semibold transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M5 13l4 4L19 7"/>
                    </svg>
                    {{ $quote->status === 'traite' ? 'Marquer Non traité' : 'Marquer Traité' }}
                </button>
            </form>
            <div x-data="{ open: false }">
    {{-- Bouton supprimer --}}
    <button @click="open = true"
            class="inline-flex items-center gap-2 px-5 py-2 rounded-lg bg-gray-800 hover:bg-gray-900 text-white font-semibold transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
        </svg>
        Supprimer
    </button>

    {{-- Modale --}}
    <div x-show="open" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50">
        <div class="bg-white rounded-xl shadow-lg p-6 w-96 text-center">
            <h2 class="text-xl font-bold mb-4 text-gray-800">Confirmer la suppression</h2>
            <p class="mb-6 text-gray-600">Êtes-vous sûr de vouloir supprimer ce devis ? Cette action est irréversible.</p>

            <div class="flex justify-center gap-4">
                {{-- Annuler --}}
                <button @click="open = false"
                        class="px-4 py-2 rounded-lg bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold transition">
                    Annuler
                </button>

                {{-- Supprimer --}}
                <form action="{{ route('admin.quote_requests.destroy', $quote->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="px-4 py-2 rounded-lg bg-red-700 hover:bg-red-800 text-white font-semibold transition">
                        Supprimer
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

        </div>
    </div>
</div>
@endsection
