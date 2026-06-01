<input type="text" name="nom" placeholder="nom du cours" value="{{ old('nom', isset($cours->nom) ? $cours->nom : null) }}">
<input type="text" name="description" placeholder="description" value="{{ old('description', isset($cours->description) ? $cours->description : null) }}">
<select name="filiere_id">
  @foreach($filieres as $filiere)
    <option value="{{ $filiere->id }}">{{ $filiere->nom }}</option>
  @endforeach
</select>
<button type="submit">Ajouter</button>

    
    