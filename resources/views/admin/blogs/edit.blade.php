@extends('layouts.admin')

@section('content')
<div class="max-w-3xl mx-auto p-8 bg-gray-900 text-white rounded-2xl shadow-lg">
    <h1 class="text-2xl font-bold mb-6 border-b border-red-700 pb-2">Modifier l'article</h1>

    @if($errors->any())
        <div class="bg-red-700 bg-opacity-20 text-red-700 p-4 mb-6 rounded-lg shadow">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('blogs.update', $blog) }}" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')

        <!-- Titre -->
        <input name="title" value="{{ old('title', $blog->title) }}" placeholder="Titre"
               class="w-full p-3 rounded-lg border border-gray-700 bg-gray-800 text-white focus:ring-2 focus:ring-red-700 focus:outline-none">

        <!-- Résumé -->
        <textarea name="excerpt" placeholder="Résumé"
                  class="w-full p-3 rounded-lg border border-gray-700 bg-gray-800 text-white focus:ring-2 focus:ring-red-700 focus:outline-none">{{ old('excerpt', $blog->excerpt) }}</textarea>

        <!-- Contenu -->
        <textarea name="content" rows="8" placeholder="Contenu"
                  class="w-full p-3 rounded-lg border border-gray-700 bg-gray-800 text-white focus:ring-2 focus:ring-red-700 focus:outline-none">{{ old('content', $blog->content) }}</textarea>

        <!-- Image actuelle -->
        @if($blog->image)
            <div class="mb-4">
                <img src="{{ asset('storage/'.$blog->image) }}" alt="Image actuelle" class="w-48 h-auto rounded shadow">
            </div>
        @endif

        <!-- Nouvelle image -->
        <input type="file" name="image" class="w-full text-white mb-4">

        <!-- Statut -->
        <input type="hidden" name="status" value="0">
        <label class="inline-flex items-center mb-4 cursor-pointer">
            <input type="checkbox" name="status" value="1" class="form-checkbox h-5 w-5 text-red-700" {{ old('status', $blog->status) ? 'checked' : '' }}>
            <span class="ml-2 font-medium">Publié</span>
        </label>

        <!-- Boutons -->
        <div class="flex gap-4">
            <button type="submit" class="bg-red-700 hover:bg-red-800 text-white px-6 py-3 rounded-lg shadow transition duration-200">
                Mettre à jour
            </button>
            <a href="{{ route('admin.blogs.index') }}" class="bg-gray-700 hover:bg-gray-800 text-white px-6 py-3 rounded-lg shadow transition duration-200">
                Annuler
            </a>
        </div>
    </form>
</div>
@endsection
