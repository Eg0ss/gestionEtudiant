
    <input type="text" name="nom" placeholder="nom" value="{{ old('nom', isset($etudiants->nom) ? $etudiants->nom : null) }}">
    <input type="text" name="prenom" placeholder="prénom" value="{{ old('prenom', isset($etudiants->prenom) ? $etudiants->prenom : null) }}">
    <input type="text" name="email" placeholder="mail" value="{{ old('email', isset($etudiants->email) ? $etudiants->email : null) }}">
    <input type="number" name="telephone" placeholder="téléphone" value="{{ old('telephone', isset($etudiants->telephone) ? $etudiants->telephone : null) }}">
    <input type="text" name="date_naissance" placeholder="date de naissance" value="{{ old('date_naissance', isset($etudiants->date_naissance) ? $etudiants->date_naissance : null) }}">
    <select name="genre" value="{{ old('genre', isset($etudiants->genre) ? $etudiants->genre : null) }}">
        <option value="" placeholder="genre">Choisir un genre</option>
        <option value="M">M</option>
        <option value="F">F</option>
    </select>
    <select name="filiere_id">
        @foreach($filieres as $filiere)
        <option value="{{ $filiere->id }}">{{ $filiere->nom }}</option>
        @endforeach
    </select>
    <button type="submit">Ajouter</button>
