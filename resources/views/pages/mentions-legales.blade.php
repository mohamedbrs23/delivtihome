@extends('layouts.app')

@section('title', 'Mentions légales & Politique de confidentialité')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-12">
    <h1 class="text-3xl font-bold mb-6">Mentions légales & Politique de confidentialité</h1>

    <section class="mb-8">
        <h2 class="text-2xl font-semibold mb-4">Mentions légales</h2>
        <p class="mb-2">
            Nom du site : <strong>DélivToHome</strong><br>
            Adresse : 123 Rue Exemple, Lyon, France<br>
            
            Email : contact@delivtohome.com<br>
           
        </p>
        <p>
            <strong>DélivToHome</strong> est une société spécialisée dans le déménagement et la logistique. Toutes les informations présentes sur ce site sont fournies à titre indicatif et peuvent être modifiées sans préavis.
        </p>
    </section>

    <hr class="my-6">

    <section class="mb-8">
        <h2 class="text-2xl font-semibold mb-4">Politique de confidentialité</h2>
        <p class="mb-2">
            Nous respectons votre vie privée et nous nous engageons à protéger les données personnelles que vous nous fournissez.
        </p>
        <h3 class="font-semibold mt-4">1. Collecte des données</h3>
        <p>
            Nous collectons uniquement les informations nécessaires pour traiter vos demandes de devis, vos contacts et vos inscriptions éventuelles. Cela peut inclure : nom, email, téléphone, adresse.
        </p>

        <h3 class="font-semibold mt-4">2. Utilisation des données</h3>
        <p>
            Vos données sont utilisées exclusivement pour répondre à vos demandes, vous fournir nos services, et vous envoyer des informations relatives à votre déménagement si vous y consentez.
        </p>

        <h3 class="font-semibold mt-4">3. Partage des données</h3>
        <p>
            Nous ne vendons, n’échangeons ou ne partageons vos informations personnelles avec des tiers qu’avec votre consentement ou si la loi l’exige.
        </p>

        <h3 class="font-semibold mt-4">4. Sécurité</h3>
        <p>
            Nous mettons en place des mesures techniques et organisationnelles pour protéger vos données contre tout accès non autorisé, perte ou divulgation.
        </p>

        <h3 class="font-semibold mt-4">5. Vos droits</h3>
        <p>
            Conformément à la loi, vous pouvez accéder à vos données, demander leur rectification ou leur suppression. Pour exercer vos droits, contactez-nous à l’adresse : contact@delivtohome.com
        </p>

        <h3 class="font-semibold mt-4">6. Cookies</h3>
        <p>
            Nous utilisons des cookies pour améliorer votre expérience sur notre site. Vous pouvez gérer vos préférences de cookies via votre navigateur.
        </p>
    </section>

    <div class="text-center mt-8">
        <a href="{{ route('contact.us') }}" class="inline-block px-6 py-3 bg-red-700 text-white font-semibold rounded hover:bg-gray-900 transition">
            Contactez-nous
        </a>
    </div>
</div>
@endsection
