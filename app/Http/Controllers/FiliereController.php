<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Filiere;


class FiliereController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $filieres = Filiere::all(); //recupere les filieres
        return view('filieres.index', compact('filieres')); //affiche la vue
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('filieres.create'); //affiche la vue
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
        'nom' => 'required|unique:filieres|max:255']);

        \App\Models\Filiere::create($data);

        return redirect()->route('filieres.index')->with(['message' => 'Filiere créée avec succès']);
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
        $filiere = Filiere::find($id);
        return view('filieres.edit', compact('filiere'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $filieres = Filiere::findOrFail($id);
        $filieres->update($request->all());
        // dd($filieres, $request->all());
        return redirect()->route('filieres.index')->with(['message' => 'Filiere modifiée avec succès']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
