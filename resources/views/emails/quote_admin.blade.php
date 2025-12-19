<h2>Nouvelle demande de devis</h2>
<ul>
    <li>Nom : {{ $quote->firstname }} {{ $quote->lastname }}</li>
    <li>Email : {{ $quote->email }}</li>
    <li>Téléphone : {{ $quote->phone }}</li>
    <li>Adresse de départ : {{ $quote->from_address }}</li>
    <li>Adresse d'arrivée : {{ $quote->to_address }}</li>
    <li>Date du déménagement : {{ $quote->move_date }}</li>
    <li>Volume estimé : {{ $quote->surface ?? 'Non précisé' }}</li>
    <li>Partenaire : {{ $partner ?? 'Aucun' }}</li>
    <li>Prix estimé : {{ $prix_estime ? number_format($prix_estime, 2, ',', ' ') . ' €' : 'Non estimé' }}</li>
</ul>
