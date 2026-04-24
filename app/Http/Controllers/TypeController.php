<?php

namespace App\Http\Controllers;

use App\Models\Type;
use Illuminate\Http\Request;

class TypeController extends Controller
{
    // Liste des types
    public function index()
    {
        $types = Type::all();
        return view('types.index', compact('types'));
    }

    // Formulaire création
    public function create()
    {
        return view('types.create');
    }

    // Enregistrement
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:100|unique:types,name',
        ]);

        Type::create(['name' => $request->name]);

        return redirect()->route('types.index')->with('success', 'Type créé avec succès !');
    }

    // Suppression
    public function destroy(Type $type)
    {
        $type->delete();
        return redirect()->route('types.index')->with('success', 'Type supprimé !');
    }
}