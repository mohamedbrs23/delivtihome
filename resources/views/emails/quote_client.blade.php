<h2>Bonjour {{ $quote->firstname }},</h2>
<p>Nous avons bien reçu votre demande de devis.</p>

<ul>
    <li>Adresse de départ : {{ $quote->from_address }}</li>
    <li>Adresse d'arrivée : {{ $quote->to_address }}</li>
    <li>Date du déménagement : {{ $quote->move_date }}</li>
    <li>Volume estimé : {{ $quote->surface ?? 'Non précisé' }}</li>
    <li>Formule choisie : {{ $quote->formule ?? 'Non précisée' }}</li>
    <li>Partenaire : {{ $partner ?? 'Aucun' }}</li>
    <li>Prix estimé : {{ $prix_estime ? number_format($prix_estime, 2, ',', ' ') . ' €' : 'Non estimé' }}</li>
</ul>

<p>Merci,</p>
<p>Deliv To Home</p>
