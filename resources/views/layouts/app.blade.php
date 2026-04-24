<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Blog TP')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen">

    {{-- Navbar --}}
    <nav class="bg-white shadow-sm py-4 px-6 flex justify-between items-center mb-6">
        <a href="{{ route('articles.index') }}" class="text-xl font-bold text-blue-600">Blog TP</a>
        <a href="{{ route('types.index') }}" class="text-sm text-green-600 hover:underline">Types</a>
        <div class="flex gap-4">
            @auth
                <a href="{{ route('articles.create') }}" class="text-sm text-blue-600 hover:underline">Nouvel article</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-sm text-red-500 hover:underline">Déconnexion</button>
                </form>
            @endauth
        </div>
    </nav>

    {{-- Contenu --}}
    <main class="container mx-auto px-4">
        @yield('content')
    </main>

</body>
</html>