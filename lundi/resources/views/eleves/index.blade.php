<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Elèves</title>
</head>
<body>

    <h1>Liste des élèves</h1>

@forelse ($eleves as $eleve)
    <p> - {{ $eleve->nom }} {{ $eleve->prenom }} ( {{ $eleve->classe }} )</p>
@empty
    <p>Aucun élève pour le moment.</p>
@endforelse
    
</body>
</html>
