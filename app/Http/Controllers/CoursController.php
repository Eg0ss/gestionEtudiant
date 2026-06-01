<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cours;

class CoursController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cours = Cours::with(['filiere'])->get();
        return view('cours.index', compact('cours'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $filieres = \App\Models\Filiere::all();
        return view('cours.create', compact('filieres'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nom' => 'required|max:255',
            'description' => 'required|max:255',
            'filiere_id' => 'required|exists:filieres,id',
        ]);
        \App\Models\Cours::create($data);
        return redirect()->route('cours.index')->with(['message' => 'Cours créé avec succès']);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $cours = Cours::findorFail($id); //recupere le cours
        $filieres = \App\Models\Filiere::all(); //recupere les filieres
        return view('cours.edit', compact('cours', 'filieres'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $cours = Cours::findOrFail($id);
        $cours->update($request->all());
        return redirect()->route('cours.index')->with(['message' => 'Cours modifié avec succès']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
