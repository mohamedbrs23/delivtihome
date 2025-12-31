@extends('layouts.app')
@section('title','Nos Articles - Deliv To Home')

@section('content')

<div class="max-w-7xl mx-auto px-4 py-12">
    <h1 class="text-4xl font-bold mb-10 text-center text-gray-900">Nos articles
        <div class="mx-auto mt-2 w-20 h-1 bg-red-700 rounded-full"></div>
    </h1>

    @if($blogs->count())
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($blogs as $blog)
                <div class="bg-gray-900 rounded-2xl shadow-lg overflow-hidden transition transform hover:-translate-y-1 hover:shadow-2xl">
                    @if($blog->image)
                        <img src="{{ asset('storage/'.$blog->image) }}" alt="{{ $blog->title }}" class="w-full h-52 object-cover">
                    @endif
                    <div class="p-6">
                        <h2 class="text-2xl font-semibold text-white mb-3">{{ $blog->title }}</h2>
                        <p class="text-gray-300 mb-4 line-clamp-3">{{ $blog->excerpt }}</p>
                       <center> <a href="{{ route('blog.show', $blog->slug) }}" 
                           class="inline-block px-4 py-2 bg-red-700 text-white rounded-lg font-medium hover:bg-red-800 transition">
                            Lire l'article
                        </a></center>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-10 flex justify-center">
            {{ $blogs->links() }}
        </div>
    @else
        <p class="text-center text-gray-700 text-lg">Aucun article disponible pour le moment.</p>
    @endif
</div>
@endsection
