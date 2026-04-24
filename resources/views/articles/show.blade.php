@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto py-10 px-4">

    <!-- IMAGE -->
    @if($article->image)
        <div class="rounded-2xl overflow-hidden mb-6 shadow">
            <img src="{{ asset('storage/' . $article->image) }}"
                 class="w-full h-80 object-cover">
        </div>
    @endif

    <!-- TYPE -->
    <div class="mb-3">
        <span class="px-3 py-1 bg-blue-100 text-blue-600 rounded-full text-sm font-medium">
            {{ $article->type->name }}
        </span>
    </div>

    <!-- TITRE -->
    <h1 class="text-3xl font-bold mb-2 leading-tight">
        {{ $article->title }}
    </h1>

    <!-- META -->
    <div class="text-sm text-gray-500 mb-6">
        Par <strong>{{ $article->user->name }}</strong> •
        {{ $article->created_at->format('d/m/Y') }}
    </div>

    <!-- CONTENU -->
    <div class="prose max-w-none text-gray-700 leading-relaxed">
        {!! nl2br(e($article->content)) !!}
    </div>

    <!-- BACK -->
    <div class="mt-10">
        <a href="{{ route('articles.index') }}"
           class="text-blue-600 hover:underline">
            ← Retour aux articles
        </a>
    </div>

</div>
@endsection