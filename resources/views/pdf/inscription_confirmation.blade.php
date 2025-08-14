<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Confirmation d'inscription</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; }
        .header { text-align: center; margin-bottom: 30px; }
        .info { margin-bottom: 10px; }
        .dossard { font-size: 22px; color: #2d3748; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Confirmation d'inscription</h2>
    </div>
    <div class="info">
        <strong>Nom :</strong> {{ $inscription->nom }}<br>
        <strong>Prénom :</strong> {{ $inscription->prenom }}<br>
        <strong>Email :</strong> {{ $inscription->email }}<br>
        <strong>Épreuve :</strong> {{ $epreuve->nom }}<br>
        <strong>Événement :</strong> {{ $event->nom }}<br>
        <strong>Date :</strong> {{ \Carbon\Carbon::parse($epreuve->date_debut)->format('d/m/Y H:i') }}<br>
        <span class="dossard">Numéro de dossard : {{ $inscription->dossard }}</span>
    </div>
</body>
</html>
