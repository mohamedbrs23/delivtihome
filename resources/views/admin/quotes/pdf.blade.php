<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        h1 { text-align: center; margin-bottom: 20px; }
        .section { margin-top: 20px; font-weight: bold; }
        .box { border: 1px solid #777; padding: 10px; margin-top: 5px; }
    </style>
</head>
<body>

<h1>Devis - Demande #{{ $quote->id }}</h1>

<div class="section">Informations client</div>
<div class="box">
    Nom : {{ $quote->firstname }} {{ $quote->lastname }}<br>
    Email : {{ $quote->email }}<br>
    Téléphone : {{ $quote->phone }}<br>
    Date demande : {{ $quote->created_at }}<br>
    Statut : {{ $quote->status }}
</div>

<div class="section">Détails du déménagement</div>
<div class="box">
    Adresse départ : {{ $quote->from_address }}<br>
    Adresse arrivée : {{ $quote->to_address }}<br>
    Date : {{ $quote->move_date }}<br>
    Volume : {{ $quote->surface ?? '—' }}<br>
    Formule : {{ $quote->formule ?? '—' }}
</div>

</body>
</html>
