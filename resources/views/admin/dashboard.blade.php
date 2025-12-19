@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

    {{-- Total visites --}}
    <div class="bg-white shadow rounded-lg p-5 flex flex-col">
        <div class="text-gray-400 text-sm">Visites totales</div>
        <div class="text-2xl font-bold mt-2">{{ $visits_total ?? 0 }}</div>
    </div>

    {{-- Visites aujourd'hui --}}
    <div class="bg-white shadow rounded-lg p-5 flex flex-col">
        <div class="text-gray-400 text-sm">Visites aujourd'hui</div>
        <div class="text-2xl font-bold mt-2">{{ $visits_today ?? 0 }}</div>
    </div>

    {{-- Total demandes de devis --}}
    <div class="bg-white shadow rounded-lg p-5 flex flex-col">
        <div class="text-gray-400 text-sm">Demandes de devis</div>
        <div class="text-2xl font-bold mt-2">{{ $quotes_total ?? 0 }}</div>
    </div>

    {{-- Nouvelles demandes --}}
    <div class="bg-white shadow rounded-lg p-5 flex flex-col">
        <div class="text-gray-400 text-sm">Demandes non traitées</div>
        <div class="text-2xl font-bold mt-2">{{ $quotes_new ?? 0 }}</div>
    </div>

</div>

{{-- Tableau des dernières demandes --}}
<div class="mt-10 bg-white shadow rounded-lg p-6">
    <h2 class="text-lg font-bold mb-4">Dernières demandes de devis</h2>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-500">ID</th>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-500">Nom</th>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-500">Email</th>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-500">Date déménagement</th>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-500">Statut</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($quotes as $quote)
                <tr>
                    <td class="px-4 py-2 text-sm">{{ $quote->id }}</td>
                    <td class="px-4 py-2 text-sm">{{ $quote->firstname }} {{ $quote->lastname }}</td>
                    <td class="px-4 py-2 text-sm">{{ $quote->email }}</td>
                    <td class="px-4 py-2 text-sm">{{ $quote->move_date }}</td>
                    <td class="px-4 py-2 text-sm">
                        @if($quote->processed)
                            <span class="text-green-600 font-semibold">Traitée</span>
                        @else
                            <span class="text-red-600 font-semibold">Non traitée</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
