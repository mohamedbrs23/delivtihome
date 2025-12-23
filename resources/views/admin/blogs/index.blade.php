@extends('layouts.admin')

@section('title', 'Articles - Dashboard Admin')

@section('content')
<div class="max-w-7xl mx-auto mt-12">
    <h1 class="text-3xl font-bold mb-6">Tous les articles</h1>

    {{-- Message flash --}}
    @if(session('success'))
        <div class="bg-green-100 border border-green-500 text-green-700 px-4 py-3 rounded mb-6">
            {{ session('success') }}
        </div>
    @endif

    {{-- Bouton ajouter --}}
    <div class="mb-6">
        <a href="{{ route('blogs.create') }}" class="px-4 py-2 rounded-lg bg-red-700 hover:bg-red-800 text-white font-semibold transition">
            + Nouvel article
        </a>
    </div>

    <div class="overflow-x-auto bg-white shadow rounded-xl">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-800 text-white">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-medium">ID</th>
                    <th class="px-6 py-3 text-left text-sm font-medium">Titre</th>
                    <th class="px-6 py-3 text-left text-sm font-medium">Statut</th>
                    <th class="px-6 py-3 text-left text-sm font-medium">Date</th>
                    <th class="px-6 py-3 text-left text-sm font-medium">Actions</th>
                </tr>
            </thead>

            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($blogs as $blog)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm text-gray-700">{{ $blog->id }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ $blog->title }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">
                            {{ $blog->status ? 'Publié' : 'Brouillon' }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-700">
                            {{ $blog->created_at->format('d/m/Y H:i') }}
                        </td>

                        {{-- ACTIONS --}}
                        <td class="px-6 py-4 text-sm flex gap-2">

                            {{-- Modifier --}}
                            <a href="{{ route('blogs.edit', $blog->id) }}"
                               class="inline-flex items-center px-3 py-1 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-semibold transition">
                                Modifier
                            </a>

                            {{-- Supprimer avec modal --}}
                            <div x-data="{ open: false }">

                                <button @click="open = true"
                                        class="inline-flex items-center px-3 py-1 rounded-lg bg-red-600 hover:bg-red-700 text-white font-semibold transition">
                                    Supprimer
                                </button>

                                {{-- Modal --}}
                                <div x-show="open" x-transition class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50">
                                    <div class="bg-white rounded-xl shadow-lg p-6 w-96 text-center">
                                        <h2 class="text-xl font-bold mb-4 text-gray-800">Confirmer la suppression</h2>
                                        <p class="mb-6 text-gray-600">
                                            Êtes-vous sûr de vouloir supprimer cet article ? Cette action est irréversible.
                                        </p>

                                        <div class="flex justify-center gap-4">
                                            {{-- Annuler --}}
                                            <button @click="open = false"
                                                    class="px-4 py-2 rounded-lg bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold transition">
                                                Annuler
                                            </button>

                                            {{-- Supprimer --}}
                                            <form action="{{ route('blogs.destroy', $blog->id) }}" method="POST">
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
                        <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                            Aucun article disponible
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="mt-6">
        {{ $blogs->links() }}
    </div>
</div>
@endsection
