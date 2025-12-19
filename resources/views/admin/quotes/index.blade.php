@extends('layouts.admin')

@section('title', 'Demandes de devis - Dashboard Admin')

@section('content')
@if(session('success'))
    <div id="success-msg" class="mb-4 px-4 py-3 rounded-xl bg-green-600 text-white text-center font-semibold shadow-md">
        {{ session('success') }}
    </div>

    <script>
        setTimeout(() => {
            const msg = document.getElementById('success-msg');
            if (msg) msg.remove();
        }, 5000); // 5000 ms = 5 secondes
    </script>
@endif



<div class="max-w-7xl mx-auto py-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Demandes de devis</h1>

    <div class="overflow-x-auto bg-white shadow rounded-xl">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-800 text-white">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-medium">#ID</th>
                    <th class="px-6 py-3 text-left text-sm font-medium">Nom</th>
                    <th class="px-6 py-3 text-left text-sm font-medium">Email</th>
                    <th class="px-6 py-3 text-left text-sm font-medium">Téléphone</th>
                    <th class="px-6 py-3 text-left text-sm font-medium">Adresse départ</th>
                    <th class="px-6 py-3 text-left text-sm font-medium">Adresse arrivée</th>
                    <th class="px-6 py-3 text-left text-sm font-medium">Date déménagement</th>
              
                    <th class="px-6 py-3 text-left text-sm font-medium">Statut</th>
                    <th class="px-6 py-3 text-left text-sm font-medium">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($quotes as $quote)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm text-gray-700">{{ $quote->id }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ $quote->firstname }} {{ $quote->lastname }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ $quote->email }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ $quote->phone }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ $quote->from_address }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ $quote->to_address }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ $quote->move_date }}</td>
                        
                        <td class="px-6 py-4 text-sm">
                            @if($quote->status === 'traite')
                                <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs">Traité</span>
                            @else
                                <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs">Non traité</span>
                            @endif
                        </td>
                       <td class="px-6 py-4 text-sm flex gap-2 items-center">

   {{-- Voir détail --}}
<a href="{{ route('admin.quotes.show', $quote->id) }}"
   class="inline-flex items-center px-3 py-1 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-semibold transition">
    {{-- Icône œil --}}
    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
    </svg>
    Voir
</a>

{{-- Télécharger PDF --}}
<a href="{{ route('admin.quotes.pdf', $quote->id) }}"
   class="inline-flex items-center px-3 py-1 rounded-lg bg-gray-600 hover:bg-gray-700 text-white font-semibold transition">
    {{-- Icône PDF --}}
    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 24 24">
        <path d="M6 2a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8l-6-6H6zm7 1.5L18.5 9H13V3.5zM8 13h2v4H8v-4zm4 0h2v4h-2v-4zm4 0h2v4h-2v-4z"/>
    </svg>
    PDF
</a>


    {{-- Changer statut --}}
<form action="{{ route('admin.quotes.status', $quote->id) }}" method="POST">
    @csrf
    <button type="submit"
            class="inline-flex items-center px-3 py-1 rounded-lg 
            {{ $quote->status === 'traite' ? 'bg-green-600 hover:bg-green-700' : 'bg-red-600 hover:bg-red-700' }} 
            text-white font-semibold transition">
        
        @if($quote->status === 'traite')
            {{-- Icône "check" pour Traité --}}
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
            </svg>
            Traité
        @else
            {{-- Icône "x" pour Non traité --}}
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
            Non traité
        @endif
    </button>
</form>


</td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="11" class="px-6 py-4 text-center text-gray-500">
                            Aucune demande de devis pour le moment.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $quotes->links() }} {{-- Pagination Laravel --}}
    </div>
</div>
@endsection
