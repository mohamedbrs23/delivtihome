@extends('layouts.admin')

@section('content')
<div class="max-w-3xl mx-auto p-8 bg-gray-900 text-white rounded-2xl shadow-lg">
    <h1 class="text-2xl font-bold mb-6 border-b border-red-700 pb-2">Ajouter un article</h1>

    @if($errors->any())
        <div class="bg-red-700 bg-opacity-20 text-red-700 p-3 mb-6 rounded">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('blogs.store') }}" enctype="multipart/form-data" class="space-y-4">
        @csrf

        <!-- Titre -->
        <input name="title" placeholder="Titre" value="{{ old('title') }}" 
               class="w-full p-3 rounded-lg border border-gray-700 bg-gray-800 text-white focus:ring-2 focus:ring-red-700 focus:outline-none">

        <!-- Résumé -->
        <textarea name="excerpt" placeholder="Résumé" 
                  class="w-full p-3 rounded-lg border border-gray-700 bg-gray-800 text-white focus:ring-2 focus:ring-red-700 focus:outline-none">{{ old('excerpt') }}</textarea>

        <!-- Contenu -->
        <textarea name="content" rows="8" placeholder="Contenu" 
                  class="w-full p-3 rounded-lg border border-gray-700 bg-gray-800 text-white focus:ring-2 focus:ring-red-700 focus:outline-none">{{ old('content') }}</textarea>

        <!-- Image -->
        <input type="file" name="image" class="w-full text-white mb-4">

        <!-- Statut -->
        <input type="hidden" name="status" value="0">
        <label class="inline-flex items-center mb-4">
            <input type="checkbox" name="status" value="1" class="form-checkbox text-red-700" {{ old('status', 1) ? 'checked' : '' }}>
            <span class="ml-2">Publié</span>
        </label>

        <!-- Bouton Publier -->
        <button class="w-full bg-red-700 hover:bg-red-800 text-white font-semibold px-6 py-3 rounded-lg shadow-lg transition duration-200">
            Publier
        </button>
    </form>
</div>
@endsection
