@extends('layouts.app')

@section('title', 'Tous les articles')

@section('content')
<div class="max-w-6xl mx-auto py-10 px-4">

    <!-- HEADER -->
    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 mb-10">

        <h1 class="text-3xl font-extrabold text-gray-800 tracking-tight">
            📝 Tous les articles
        </h1>

        <a href="{{ route('articles.create') }}"
           class="inline-flex items-center gap-2 bg-gradient-to-r from-blue-600 to-blue-500 text-white px-5 py-2.5 rounded-xl shadow-md hover:shadow-xl hover:-translate-y-0.5 transition">
            <span class="text-lg font-bold">+</span> Nouvel article
        </a>

    </div>

    <!-- MESSAGE -->
    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-8 shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    <!-- LISTE -->
    <div class="space-y-5">

        @forelse($articles as $article)

        <div class="group flex flex-col sm:flex-row bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition border border-gray-100">

            <!-- IMAGE -->
            @if($article->image)
                <div class="sm:w-44 w-full h-48 overflow-hidden flex-shrink-0 bg-gray-100">
                    <img src="{{ asset('storage/' . $article->image) }}"
                         class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                </div>
            @else
                <div class="sm:w-44 w-full h-48 flex items-center justify-center bg-gray-200 text-gray-400 text-sm">
                    Pas d’image
                </div>
            @endif

            <!-- CONTENU -->
            <div class="flex-1 p-6 flex flex-col">

                <!-- INFO -->
                <div class="flex items-center justify-between text-xs text-gray-500 mb-3">

                    <span class="px-3 py-1 bg-blue-50 text-blue-600 rounded-full font-medium">
                        {{ $article->type->name }}
                    </span>

                    <span>{{ $article->created_at->format('d M Y') }}</span>

                </div>

                <!-- TITRE -->
                <h2 class="text-xl font-bold text-gray-800 group-hover:text-blue-600 transition">
                    {{ $article->title }}
                </h2>

                <!-- AUTEUR -->
                <p class="text-sm text-gray-500 mt-1">
                    Par <span class="font-semibold text-gray-700">{{ $article->user->name }}</span>
                </p>

                <!-- CONTENU -->
                <p class="text-gray-600 mt-3 text-sm leading-relaxed">
                    {{ Str::limit(strip_tags($article->content), 160) }}
                </p>

                <!-- FOOTER -->
                <div class="mt-auto pt-4 flex items-center justify-between">

                    <!-- LIRE -->
                    <a href="{{ route('articles.show', $article->id) }}"
                       class="text-blue-600 text-sm font-medium hover:underline">
                        Lire →
                    </a>

                    <!-- SUPPRIMER -->
                    <form action="{{ route('articles.destroy', $article->id) }}"
                          method="POST"
                          onsubmit="return confirm('Voulez-vous vraiment supprimer cet article ?')"
                          class="inline">

                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="px-3 py-1.5 text-xs font-medium rounded-lg bg-red-100 text-red-700 hover:bg-red-200 transition">
                            🗑 Supprimer
                        </button>

                    </form>

                </div>

            </div>
        </div>

        @empty

        <div class="bg-white rounded-xl shadow p-10 text-center text-gray-500">
            <div class="text-4xl mb-2">📭</div>
            Aucun article disponible pour le moment
        </div>

        @endforelse

    </div>

</div>
@endsection