<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Type;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use App\Mail\ArticleCreated;

class ArticleController extends Controller
{
    use AuthorizesRequests;

    // Liste des articles
    public function index()
    {
        $articles = Article::with('user', 'type')->latest()->get();
        return view('articles.index', compact('articles'));
    }

    // Formulaire de création
    public function create()
    {
        $types = Type::all();
        return view('articles.create', compact('types'));
    }

    // Enregistrement avec upload
    public function store(Request $request)
    {
        $request->validate([
            'title'   => 'required|max:255',
            'content' => 'required',
            'type_id' => 'required|exists:types,id',
            'image'   => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('articles', 'public');
        }

        $article = auth()->user()->articles()->create([
            'title'   => $request->title,
            'content' => $request->content,
            'image'   => $imagePath,
            'type_id' => $request->type_id,
        ]);

        // Email
        Mail::to(auth()->user()->email)->send(new ArticleCreated($article));

        return redirect()->route('articles.index')
            ->with('success', 'Article créé avec succès !');
    }

    // Afficher un article
    public function show(Article $article)
    {
        return view('articles.show', compact('article'));
    }

    // Suppression d'un article
 public function destroy(Article $article)
{
    if ($article->image) {
        \Storage::disk('public')->delete($article->image);
    }

    $article->delete();

    return redirect()->route('articles.index')
        ->with('success', 'Article supprimé !');
}
}