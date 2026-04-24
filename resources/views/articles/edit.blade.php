<div class="max-w-2xl mx-auto bg-white p-6 rounded-2xl shadow">

    <h2 class="text-2xl font-bold mb-6">
        {{ isset($article) ? 'Modifier l\'article' : 'Créer un article' }}
    </h2>

    <form method="POST" enctype="multipart/form-data">
        @csrf
        @if(isset($article)) @method('PUT') @endif

        <div class="mb-4">
            <label class="block mb-1 font-medium">Titre</label>
            <input type="text" name="title"
                   value="{{ $article->title ?? '' }}"
                   class="w-full border rounded-lg p-2 focus:ring focus:ring-blue-200">
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-medium">Contenu</label>
            <textarea name="content" rows="6"
                      class="w-full border rounded-lg p-2">{{ $article->content ?? '' }}</textarea>
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-medium">Image</label>
            <input type="file" name="image">
        </div>

        <button class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700">
            Enregistrer
        </button>

    </form>
</div>