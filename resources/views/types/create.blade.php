@extends('layouts.app')

@section('title', 'Créer un type')

@section('content')
<div class="max-w-md mx-auto py-6">
    <div class="bg-white shadow-sm rounded-lg p-6">

        <h1 class="text-2xl font-bold mb-6">Nouveau type</h1>

        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded mb-4">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('types.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Nom du type
                </label>
                <input type="text" name="name" value="{{ old('name') }}"
                       placeholder="Ex: Tutoriel, Actualité..."
                       class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                       required>
            </div>

            <div class="flex gap-4">
                <button type="submit" 
                        class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700">
                    Créer
                </button>
                <a href="{{ route('types.index') }}" 
                   class="text-gray-600 px-6 py-2 border border-gray-300 rounded-md hover:bg-gray-50">
                    Annuler
                </a>
            </div>
        </form>

    </div>
</div>
@endsection