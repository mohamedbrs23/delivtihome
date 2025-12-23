@extends('layouts.app')

@section('content')
    <h1 class="text-3xl font-bold mb-4">{{ $blog->title }}</h1>
    @if($blog->image)
        <img src="{{ asset('storage/'.$blog->image) }}" alt="{{ $blog->title }}" class="mb-4 w-full h-64 object-cover rounded">
    @endif
    <p class="text-gray-700 mb-4">{{ $blog->content }}</p>
    <a href="{{ route('blog.index') }}" 
               class="inline-block px-6 py-3 bg-red-700 text-white font-semibold rounded-lg shadow-md hover:bg-red-800 hover:shadow-lg transition">
                ← Retour à la liste
            </a>
@endsection
