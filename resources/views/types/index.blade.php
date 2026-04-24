@extends('layouts.app')

@section('title', 'Gérer les types')

@section('content')
<div class="max-w-2xl mx-auto py-6">
    <div class="bg-white shadow-sm rounded-lg p-6">

        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">Types d'articles</h1>
            <a href="{{ route('types.create') }}" 
               class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                + Nouveau type
            </a>
        </div>

        @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if($types->isEmpty())
            <p class="text-gray-500">Aucun type créé pour l'instant.</p>
        @else
            <ul class="divide-y divide-gray-200">
                @foreach($types as $type)
                    <li class="py-3 flex justify-between items-center">
                        <span class="font-medium">{{ $type->name }}</span>
                        <form method="POST" action="{{ route('types.destroy', $type) }}"
                              onsubmit="return confirm('Supprimer ce type ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:underline text-sm">
                                Supprimer
                            </button>
                        </form>
                    </li>
                @endforeach
            </ul>
        @endif

    </div>
</div>
@endsection