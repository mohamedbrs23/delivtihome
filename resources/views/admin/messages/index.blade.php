@extends('layouts.admin')

@section('title', 'Messages Contact - Dashboard Admin')

@section('content')
<div class="max-w-7xl mx-auto mt-12">
    <h1 class="text-3xl font-bold mb-6">Messages reçus</h1>

    {{-- Message flash --}}
    @if(session('success'))
        <div class="bg-green-100 border border-green-500 text-green-700 px-4 py-3 rounded mb-6">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto bg-white shadow rounded-xl">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-800 text-white">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-medium">ID</th>
                    <th class="px-6 py-3 text-left text-sm font-medium">Nom</th>
                    <th class="px-6 py-3 text-left text-sm font-medium">Email</th>
                    <th class="px-6 py-3 text-left text-sm font-medium">Téléphone</th>
                    <th class="px-6 py-3 text-left text-sm font-medium">Date</th>
                    <th class="px-6 py-3 text-left text-sm font-medium">Actions</th>
                </tr>
            </thead>

            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($messages as $msg)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm text-gray-700">{{ $msg->id }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ $msg->name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ $msg->email }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ $msg->phone }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">
                            {{ $msg->created_at->format('d/m/Y H:i') }}
                        </td>

                        {{-- ACTIONS --}}
                        <td class="px-6 py-4 text-sm flex gap-2">

                            {{-- Voir message --}}
                            <a href="{{ route('admin.messages.show', $msg->id) }}"
                               class="inline-flex items-center px-3 py-1 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-semibold transition">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                Voir
                            </a>

                            {{-- Supprimer avec modal --}}
                            <div x-data="{ open: false }">

                                {{-- Bouton supprimer --}}
                                <button @click="open = true"
                                        class="inline-flex items-center px-3 py-1 rounded-lg bg-red-600 hover:bg-red-700 text-white font-semibold transition">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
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
                                            Êtes-vous sûr de vouloir supprimer ce message ?  
                                            Cette action est irréversible.
                                        </p>

                                        <div class="flex justify-center gap-4">
                                            {{-- Annuler --}}
                                            <button @click="open = false"
                                                    class="px-4 py-2 rounded-lg bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold transition">
                                                Annuler
                                            </button>

                                            {{-- Supprimer --}}
                                            <form action="{{ route('admin.messages.destroy', $msg->id) }}" method="POST">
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

                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                            Aucun message reçu
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="mt-6">
        {{ $messages->links() }}
    </div>
</div>
@endsection
