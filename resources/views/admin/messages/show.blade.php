@extends('layouts.admin')

@section('title', 'Détails du message')

@section('content')
<div class="max-w-3xl mx-auto mt-12 bg-white p-8 rounded-2xl shadow-lg">

    <h1 class="text-2xl font-bold mb-6 text-red-600">
        Message de {{ $message->name }}
    </h1>

    <p><strong>Email :</strong> {{ $message->email }}</p>
    <p><strong>Téléphone :</strong> {{ $message->phone }}</p>
    <p><strong>Reçu le :</strong> {{ $message->created_at->format('d/m/Y H:i') }}</p>

    <hr class="my-4">

    <p class="text-gray-700 whitespace-pre-line">
        {{ $message->message }}
    </p>

    {{-- Actions --}}
    <div class="mt-8 flex justify-end gap-3">

        {{-- Retour --}}
        <a href="{{ route('admin.messages.index') }}"
           class="px-4 py-2 bg-gray-200 rounded-lg hover:bg-gray-300 font-semibold transition">
            Retour
        </a>

        {{-- Supprimer avec modal --}}
        <div x-data="{ open: false }">

            {{-- Bouton supprimer --}}
            <button @click="open = true"
                    class="inline-flex items-center px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 font-semibold transition">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5-4h4a2 2 0 012 2v2H8V5a2 2 0 012-2z"/>
                </svg>
                Supprimer
            </button>

            {{-- MODAL --}}
            <div x-show="open"
                 x-transition
                 class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50">

                <div class="bg-white rounded-xl shadow-lg p-6 w-96 text-center">
                    <h2 class="text-xl font-bold mb-4 text-gray-800">
                        Confirmer la suppression
                    </h2>

                    <p class="mb-6 text-gray-600">
                        Voulez-vous vraiment supprimer ce message ?  
                        Cette action est irréversible.
                    </p>

                    <div class="flex justify-center gap-4">
                        {{-- Annuler --}}
                        <button @click="open = false"
                                class="px-4 py-2 rounded-lg bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold transition">
                            Annuler
                        </button>

                        {{-- Supprimer --}}
                        <form action="{{ route('admin.messages.destroy', $message->id) }}" method="POST">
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
@endsection
