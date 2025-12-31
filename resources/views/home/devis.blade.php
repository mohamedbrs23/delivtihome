@extends('layouts.app')

@section('title', 'Devis de déménagement en 1h - Deliv To Home')

@section('content')
    <div class="mt-6 flex justify-center">
    <div class="flex items-center gap-3 bg-blue-50 border border-blue-200 px-6 py-3 rounded-full shadow">
        <img src="https://upload.wikimedia.org/wikipedia/en/c/c3/Flag_of_France.svg"
             alt="France"
             class="w-6 h-4 rounded-sm">
        <span class="font-semibold text-blue-900">
            Entreprise française • Déménagement partout en France & Europe
        </span>
    </div>
</div>

<div class="max-w-7xl mx-auto my-8">
  <div class="grid grid-cols-1 lg:grid-cols-2 bg-white rounded-2xl overflow-hidden shadow-lg">

    {{-- Image gauche --}}
    <div class="w-full h-full lg:h-auto">
      <img src="{{ asset('images/dlv.jpg') }}" alt="Camions"
           class="w-full h-full object-cover">
    </div>

    {{-- Formulaire droite --}}
    <div class="p-6 lg:p-10 bg-gray-900 text-gray-100 flex flex-col justify-center">
      <h2 class="text-2xl lg:text-3xl font-semibold mb-3">Votre devis de déménagement en ligne gratuit</h2>
      <p class="text-gray-300 mb-6">Votre agence vous rappelle</p>
      @if(session('success'))
  <div id="success-msg" class="mb-4 px-4 py-3 rounded-xl bg-green-600 text-white text-center font-semibold shadow-md">
      {{ session('success') }}
  </div>

  <script>
      // Faire disparaître le message après 5 secondes
      setTimeout(() => {
          const msg = document.getElementById('success-msg');
          if (msg) msg.style.transition = 'opacity 0.5s';
          if (msg) msg.style.opacity = '0';
          setTimeout(() => msg.remove(), 500); // supprime l'élément après la transition
      }, 5000);
  </script>
@endif


      <form action="{{ route('quote.store') }}" method="POST">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mb-3">
          <input name="from_address" value="{{ old('from_address') }}" placeholder="Adresse de départ"
                 class="w-full rounded-xl px-4 py-3 bg-gray-800 border border-gray-700 placeholder-gray-400" />
          <input name="to_address" value="{{ old('to_address') }}" placeholder="Adresse d'arrivée"
                 class="w-full rounded-xl px-4 py-3 bg-gray-800 border border-gray-700 placeholder-gray-400" />
        </div>

        <div class="mb-3">
          <input type="date" name="move_date" value="{{ old('move_date') }}"
                 class="w-full rounded-xl px-4 py-3 bg-gray-800 border border-gray-700 placeholder-gray-400" />
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-3 mb-3">
          <input name="firstname" value="{{ old('firstname') }}" placeholder="Prénom"
                 class="rounded-xl px-4 py-3 bg-gray-800 border border-gray-700 placeholder-gray-400" />
          <input name="lastname" value="{{ old('lastname') }}" placeholder="Nom"
                 class="rounded-xl px-4 py-3 bg-gray-800 border border-gray-700 placeholder-gray-400" />
          <input name="phone" value="{{ old('phone') }}" placeholder="Téléphone" type="tel"
                 class="rounded-xl px-4 py-3 bg-gray-800 border border-gray-700 placeholder-gray-400" />
        </div>

        <div class="mb-3">
          <input name="email" value="{{ old('email') }}" placeholder="Adresse e-mail" type="email"
                 class="w-full rounded-xl px-4 py-3 bg-gray-800 border border-gray-700 placeholder-gray-400" />
        </div>

       <div class="mb-3">
    <label class="block text-sm text-gray-300 mb-2">
        Description
    </label>

    <textarea
        name="description"
        rows="4"
        placeholder="Décrivez votre demande ici..."
        class="w-full rounded-xl px-4 py-3 bg-gray-800 border border-gray-700 text-gray-100 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-600"
    ></textarea>
</div>


        <div class="flex items-start gap-3 text-sm mb-3">
          <input id="accept_terms" name="accept_terms" type="checkbox" class="mt-1" {{ old('accept_terms') ? 'checked' : '' }}>
          <label for="accept_terms" class="text-gray-300">
            J'accepte les Termes et Conditions ainsi que la politique de confidentialité.
          </label>
        </div>

        <button type="submit" class="w-full rounded-xl py-3 bg-red-600 hover:bg-red-700 text-white font-semibold shadow-md">
          Obtenir un devis
        </button>

        @if($errors->any())
          <div class="mt-3 text-sm text-red-400">
            <ul class="list-disc list-inside">
              @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

      </form>
    </div>
  </div>
</div>



<section class="max-w-7xl mx-auto mt-20 px-4">

    {{-- Titre --}}
    <div class="text-center mb-14">
        <h2 class="text-4xl font-extrabold text-red-700 tracking-wide">
            Votre devis de déménagement – Deliv To Home
        </h2>
        <p class="text-black-900 max-w-3xl mx-auto mt-4 text-lg">
            Nous vous accompagnons à chaque étape pour garantir un déménagement simple, rapide et sécurisé. 
            Recevez votre devis personnalisé en seulement quelques étapes.
        </p>
    </div>

    {{-- Conteneur étapes --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-10">

        {{-- Étape 1 --}}
        <div class="bg-black border border-red-700 rounded-2xl p-8 shadow-xl hover:scale-105 transition-transform">
            <div class="flex justify-center mb-6">
                <div class="w-16 h-16 flex items-center justify-center bg-red-700 rounded-full text-white text-3xl font-bold">
                    1
                </div>
            </div>

            <h3 class="text-xl font-semibold text-white mb-4">Remplissez notre formulaire</h3>

            <p class="text-gray-300">
                L’agence la plus proche de votre lieu de départ vous contacte immédiatement pour confirmer votre demande.
            </p>

            <p class="text-gray-300 mt-3">
                Une visite peut être planifiée (sur place ou en visio-visite).
            </p>
        </div>

        {{-- Étape 2 --}}
        <div class="bg-black border border-red-700 rounded-2xl p-8 shadow-xl hover:scale-105 transition-transform">
            <div class="flex justify-center mb-6">
                <div class="w-16 h-16 flex items-center justify-center bg-red-700 rounded-full text-white text-3xl font-bold">
                    2
                </div>
            </div>

            <h3 class="text-xl font-semibold text-white mb-4">Estimation du volume</h3>

            <p class="text-gray-300">
                Notre expert estime le volume à déménager grâce à la visite ou la visio-visite.
            </p>

            <p class="text-gray-300 mt-3">
                Vous exprimez vos besoins, contraintes, et services souhaités.
            </p>
        </div>

        {{-- Étape 3 --}}
        <div class="bg-black border border-red-700 rounded-2xl p-8 shadow-xl hover:scale-105 transition-transform">
            <div class="flex justify-center mb-6">
                <div class="w-16 h-16 flex items-center justify-center bg-red-700 rounded-full text-white text-3xl font-bold">
                    3
                </div>
            </div>

            <h3 class="text-xl font-semibold text-white mb-4">Votre devis Deliv To Home</h3>

            <p class="text-gray-300">
                Vous recevez un devis ferme sous 48h après l'analyse technique.
            </p>

            <p class="text-gray-300 mt-3">
                Prêt à planifier votre déménagement en toute sérénité.
            </p>
        </div>

    </div>

</section>
<br>
<br> 


   <div class="w-full min-h-screen rounded-2xl bg-black text-gray-200 p-8">
    <div class="w-full rounded-2xl shadow-lg p-8">
        <h2 class="text-2xl font-bold text-white mb-6 text-center">Calculez votre devis déménagement</h2>
        <p class="text-gray-400 mb-8 text-center">
            Estimez le coût de votre déménagement et découvrez vos économies potentielles !
        </p>

        <form id="estimateForm" class="space-y-6">

            <!-- Superficie -->
            <div>
                <label for="surface" class="block mb-2 font-semibold">Superficie du logement (m²)</label>
                <input type="number" id="surface" name="surface" placeholder="Ex : 50"
                       class="w-full rounded-lg p-3 bg-gray-900 border border-gray-700 focus:border-red-700 focus:ring-1 focus:ring-red-700">
            </div>

            <!-- Type de logement -->
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block mb-2 font-semibold">Type de logement (départ)</label>
                    <select name="type_depart" class="w-full rounded-lg p-3 bg-gray-900 border border-gray-700 focus:border-red-700 focus:ring-1 focus:ring-red-700">
                        <option value="maison">Maison</option>
                        <option value="appartement">Appartement</option>
                    </select>
                </div>
                <div>
                    <label class="block mb-2 font-semibold">Type de logement (arrivée)</label>
                    <select name="type_arrivee" class="w-full rounded-lg p-3 bg-gray-900 border border-gray-700 focus:border-red-700 focus:ring-1 focus:ring-red-700">
                        <option value="maison">Maison</option>
                        <option value="appartement">Appartement</option>
                    </select>
                </div>
            </div>

            <!-- Ascenseur -->
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block mb-2 font-semibold">Ascenseur (départ)</label>
                    <select name="ascenseur_depart" class="w-full rounded-lg p-3 bg-gray-900 border border-gray-700 focus:border-red-700 focus:ring-1 focus:ring-red-700">
                        <option value="oui">Oui</option>
                        <option value="non">Non</option>
                    </select>
                </div>
                <div>
                    <label class="block mb-2 font-semibold">Ascenseur (arrivée)</label>
                    <select name="ascenseur_arrivee" class="w-full rounded-lg p-3 bg-gray-900 border border-gray-700 focus:border-red-700 focus:ring-1 focus:ring-red-700">
                        <option value="oui">Oui</option>
                        <option value="non">Non</option>
                    </select>
                </div>
            </div>

            <!-- Charge du logement -->
            <div>
                <label class="block mb-2 font-semibold">Charge du logement</label>
                <select name="charge" class="w-full rounded-lg p-3 bg-gray-900 border border-gray-700 focus:border-red-700 focus:ring-1 focus:ring-red-700">
                    <option value="peu">Peu chargé</option>
                    <option value="charge">Chargé</option>
                </select>
            </div>

            <!-- Nombre d'étages -->
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block mb-2 font-semibold">Nombre d'étages (départ)</label>
                    <input type="number" name="etages_depart" class="w-full rounded-lg p-3 bg-gray-900 border border-gray-700 focus:border-red-700 focus:ring-1 focus:ring-red-700" value="0">
                </div>
                <div>
                    <label class="block mb-2 font-semibold">Nombre d'étages (arrivée)</label>
                    <input type="number" name="etages_arrivee" class="w-full rounded-lg p-3 bg-gray-900 border border-gray-700 focus:border-red-700 focus:ring-1 focus:ring-red-700" value="0">
                </div>
            </div>

            <!-- Monte-charge -->
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block mb-2 font-semibold">Monte-charge (départ)</label>
                    <select name="monte_depart" class="w-full rounded-lg p-3 bg-gray-900 border border-gray-700 focus:border-red-700 focus:ring-1 focus:ring-red-700">
                        <option value="oui">Oui</option>
                        <option value="non">Non</option>
                    </select>
                </div>
                <div>
                    <label class="block mb-2 font-semibold">Monte-charge (arrivée)</label>
                    <select name="monte_arrivee" class="w-full rounded-lg p-3 bg-gray-900 border border-gray-700 focus:border-red-700 focus:ring-1 focus:ring-red-700">
                        <option value="oui">Oui</option>
                        <option value="non">Non</option>
                    </select>
                </div>
            </div>

            <!-- Manutention -->
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block mb-2 font-semibold">Manutention (départ)</label>
                    <select name="manutention_depart" class="w-full rounded-lg p-3 bg-gray-900 border border-gray-700 focus:border-red-700 focus:ring-1 focus:ring-red-700">
                        <option value="standard">Standard</option>
                        <option value="intensive">Intensive</option>
                    </select>
                </div>
                <div>
                    <label class="block mb-2 font-semibold">Manutention (arrivée)</label>
                    <select name="manutention_arrivee" class="w-full rounded-lg p-3 bg-gray-900 border border-gray-700 focus:border-red-700 focus:ring-1 focus:ring-red-700">
                        <option value="standard">Standard</option>
                        <option value="intensive">Intensive</option>
                    </select>
                </div>
            </div>

            <!-- Formule -->
            <div>
                <label class="block mb-2 font-semibold">Formule choisie</label>
                <select name="formule" class="w-full rounded-lg p-3 bg-gray-900 border border-gray-700 focus:border-red-700 focus:ring-1 focus:ring-red-700">
                    <option value="eco">Formule Eco</option>
                    <option value="standard">Formule Standard</option>
                    <option value="cle">Formule Clé en main</option>
                </select>
            </div>

            <!-- Distance -->
            <div>
                <label for="distance" class="block mb-2 font-semibold">Distance du déménagement (km)</label>
                <input type="number" id="distance" name="distance" placeholder="Ex : 50"
                       class="w-full rounded-lg p-3 bg-gray-900 border border-gray-700 focus:border-red-700 focus:ring-1 focus:ring-red-700">
            </div>

            <!-- Objets lourds -->
            <div>
                <label class="block mb-2 font-semibold">Objets encombrants</label>
                <select name="objets_lourds" class="w-full rounded-lg p-3 bg-gray-900 border border-gray-700 focus:border-red-700 focus:ring-1 focus:ring-red-700">
                    <option value="non">Non</option>
                    <option value="oui">Oui</option>
                </select>
            </div>

            <!-- Bouton de calcul -->
            <div class="text-center mt-6">
                <button type="button" id="calculateBtn" class="bg-red-700 hover:bg-red-800 text-white font-bold py-3 px-8 rounded-lg transition">
                    Calculer mon devis
                </button>
            </div>

            <!-- Résultat -->
            <div id="result" class="mt-6 text-center text-xl font-bold text-white-700"></div>

        </form>
    </div>
</div>


<script>
document.addEventListener('DOMContentLoaded', function () {

    const btn = document.getElementById('calculateBtn');
    const result = document.getElementById('result');

    btn.addEventListener('click', function () {

        const surface = parseFloat(document.getElementById('surface').value);
        const distance = parseFloat(document.getElementById('distance').value);

        if (!surface || surface <= 0) {
            result.innerHTML = "❌ Veuillez saisir une superficie valide.";
            return;
        }

        if (!distance || distance <= 0) {
            result.innerHTML = "❌ Veuillez saisir une distance valide.";
            return;
        }

        const form = document.getElementById('estimateForm');
        const data = new FormData(form);

        // 1. Volume estimé
        const volume = surface * 0.45;

        // 2. Prix par formule
        let prixM3 = 0;
        switch (data.get('formule')) {
            case 'eco': prixM3 = 25; break;
            case 'standard': prixM3 = 32; break;
            case 'cle': prixM3 = 45; break;
        }

        let total = volume * prixM3;

        // 3. Charge du logement
        if (data.get('charge') === 'charge') total *= 1.10;

        // 4. Étages sans ascenseur
        const etagesDepart = parseInt(data.get('etages_depart')) || 0;
        const etagesArrivee = parseInt(data.get('etages_arrivee')) || 0;
        if (data.get('ascenseur_depart') === 'non') total += etagesDepart * 35;
        if (data.get('ascenseur_arrivee') === 'non') total += etagesArrivee * 35;

        // 5. Manutention
        if (data.get('manutention_depart') === 'intensive') total *= 1.08;
        if (data.get('manutention_arrivee') === 'intensive') total *= 1.08;

        // 6. Monte-charge
        if (data.get('monte_depart') === 'oui') total *= 0.95;
        if (data.get('monte_arrivee') === 'oui') total *= 0.95;

        // 7. Distance
        if (distance <= 50) total *= 1;        // local
        else if (distance <= 200) total *= 1.2; // régional
        else total *= 1.5;                      // national / longue distance

        // 8. Objets lourds
        if (data.get('objets_lourds') === 'oui') total *= 1.10;

        // 9. Arrondi
        total = Math.round(total / 10) * 10;

        // 10. Fourchette ±5%
        const min = Math.round(total * 0.95 / 10) * 10;
        const max = Math.round(total * 1.05 / 10) * 10;

        // 11. Affichage
        result.innerHTML = `
             <strong>Volume estimé :</strong> ${volume.toFixed(1)} m³<br>
            💰 <strong>Prix estimé :</strong> entre ${min.toLocaleString('fr-FR')} € et ${max.toLocaleString('fr-FR')} € TTC<br>
          
        `;
    });
});

</script>




<br> 
<br>
<div class="w-full bg-white text-gray-900 py-12 px-6 md:px-12">
    <div class="max-w-6xl mx-auto">

        <!-- TITRE PRINCIPAL -->
        <div class="text-center mb-10">
            
            <h2 class="text-3xl font-bold text-red-700">
                Quelles sont les infos à réunir pour avoir un devis déménagement précis ?
            </h2>
            <div class="mx-auto mt-2 w-24 h-1 bg-black rounded-full"></div>
        </div>

        <p class="mb-6 text-black-700 text-lg leading-relaxed">
            Pour obtenir un devis de déménagement précis, il est essentiel de fournir des informations détaillées. 
            Cela permet aux déménageurs d'évaluer correctement le volume à déplacer, les ressources nécessaires, 
            ainsi que le coût global du service.
        </p>

        <!-- H3 - Date du déménagement -->
        <div class="text-center mb-6">
            <h3 class="text-2xl font-bold text-red-700">
                Date du déménagement
            </h3>
            <div class="mx-auto mt-2 w-16 h-1 bg-black rounded-full"></div>
        </div>
        <p class="text-black-700 mb-4">
            La date est un élément clé pour calculer le coût d’un déménagement. En fonction de la période de l’année, 
            la demande peut être plus forte, entraînant une hausse des prix, notamment durant l'été ou les week-ends. 
            Planifier à l'avance peut donc permettre d'économiser sur le coût global.
        </p>

        <!-- H3 - Taille du logement -->
        <div class="text-center mb-6">
            <h3 class="text-2xl font-bold text-red-700">
                Taille de l'appartement ou de la maison
            </h3>
            <div class="mx-auto mt-2 w-16 h-1 bg-black rounded-full"></div>
        </div>
        <p class="text-black-700 mb-4">
            Le volume de vos biens est déterminé en fonction de la taille de votre logement. Un appartement d'une pièce 
            aura moins d’articles à transporter qu'une maison de cinq chambres. Le cubage, c'est-à-dire le volume en 
            mètres cubes à déménager, est un facteur déterminant pour le tarif.
        </p>

        <!-- H3 - Liste des meubles -->
        <div class="text-center mb-6">
            <h3 class="text-2xl font-bold text-red-700">
                Liste des meubles et objets à déménager
            </h3>
            <div class="mx-auto mt-2 w-16 h-1 bg-black rounded-full"></div>
        </div>
        <p class="text-black-700 mb-4">
            Fournir une liste détaillée des meubles et objets permet au déménageur de savoir si des équipements 
            spécifiques sont nécessaires, comme des sangles, des protections particulières ou un monte-meubles. 
            Les articles fragiles, volumineux ou nécessitant un démontage doivent être signalés.
        </p>

        <!-- H3 - Précision du devis -->
        <div class="text-center mb-6">
            <h3 class="text-2xl font-bold text-red-700">
                Le devis de déménagement est-il précis ?
            </h3>
            <div class="mx-auto mt-2 w-16 h-1 bg-black rounded-full"></div>
        </div>
        <p class="text-black-700 mb-4">
            Un devis bien réalisé dépend des informations fournies par le client. Plus elles sont claires et détaillées, 
            plus le devis sera proche de la réalité. Des imprévus peuvent survenir, mais un déménageur professionnel 
            les minimise grâce à une visite technique.
        </p>

        <!-- H3 - Après la prise de devis -->
        <div class="text-center mb-6">
            <h3 class="text-2xl font-bold text-red-700">
                Les informations à savoir après la prise de devis
            </h3>
            <div class="mx-auto mt-2 w-16 h-1 bg-black rounded-full"></div>
        </div>
        <p class="text-black-700 mb-4">
            Une fois votre devis obtenu, il est important de comprendre les engagements et les étapes suivantes. 
            Le devis estime le coût et implique certaines responsabilités.
        </p>

        <!-- H3 - Engagement -->
        <div class="text-center mb-6">
            <h3 class="text-2xl font-bold text-red-700">
                À quoi m'engage de générer mon devis ?
            </h3>
            <div class="mx-auto mt-2 w-16 h-1 bg-black rounded-full"></div>
        </div>
        <p class="text-black-700 mb-4">
            Demander un devis est gratuit et sans obligation. Une fois accepté et signé, il devient un contrat engageant. 
            L’entreprise doit respecter les conditions, et vous devez honorer les termes du devis.
        </p>

        <!-- H3 - Étapes après demande -->
        <div class="text-center mb-6">
            <h3 class="text-2xl font-bold text-red-700">
                Les étapes clés après ma demande de devis
            </h3>
            <div class="mx-auto mt-2 w-16 h-1 bg-black rounded-full"></div>
        </div>
        <p class="text-black-700 mb-4">
            Après avoir reçu et comparé les devis, vous signez le devis choisi, puis une visite technique est organisée 
            pour confirmer le volume et l’accessibilité. Ensuite, vous préparez l'emballage et la logistique.
        </p>

        <!-- H3 - À ne pas oublier -->
        <div class="text-center mb-6">
            <h3 class="text-2xl font-bold text-red-700">
                À ne pas oublier
            </h3>
            <div class="mx-auto mt-2 w-16 h-1 bg-black rounded-full"></div>
        </div>
        <p class="text-black-700 mb-4">
            Vérifiez toutes les informations fournies, souscrivez une assurance si nécessaire, et notez tous les services inclus 
            : emballage, démontage, protection des objets fragiles, etc.
        </p>

    </div>
    
</div>
<section class="bg-white py-12">
    <div class="max-w-6xl mx-auto px-6 md:px-12 grid grid-cols-1 md:grid-cols-4 gap-8 text-center">

        <!-- Bloc 1 -->
        <div class="flex flex-col items-center bg-gray-900 rounded-2xl p-6 shadow-lg hover:scale-105 transition-transform">
            <i class="bi bi-lightning-fill text-red-600 text-5xl mb-4"></i>
            <h3 class="text-white font-bold text-lg">Devis en 1h !</h3>
            <p class="text-gray-300 mt-1 text-sm">Rapide et efficace</p>
        </div>

        <!-- Bloc 2 -->
        <div class="flex flex-col items-center bg-gray-900 rounded-2xl p-6 shadow-lg hover:scale-105 transition-transform">
            <i class="bi bi-clock-fill text-red-600 text-5xl mb-4"></i>
            <h3 class="text-white font-bold text-lg">Réponse en 1 heure</h3>
            <p class="text-gray-300 mt-1 text-sm">Notre équipe est réactive</p>
        </div>

        <!-- Bloc 3 -->
        <div class="flex flex-col items-center bg-gray-900 rounded-2xl p-6 shadow-lg hover:scale-105 transition-transform">
            <i class="bi bi-currency-dollar text-red-600 text-5xl mb-4"></i>
            <h3 class="text-white font-bold text-lg">Des prix bas</h3>
            <p class="text-gray-300 mt-1 text-sm">Profitez de tarifs avantageux</p>
        </div>

        <!-- Bloc 4 -->
        <div class="flex flex-col items-center bg-gray-900 rounded-2xl p-6 shadow-lg hover:scale-105 transition-transform">
            <i class="bi bi-hourglass-split text-red-600 text-5xl mb-4"></i>
            <h3 class="text-white font-bold text-lg">Formulaire rapide</h3>
            <p class="text-gray-300 mt-1 text-sm">Seulement 2 minutes à remplir</p>
        </div>

    </div>
</section>


@endsection