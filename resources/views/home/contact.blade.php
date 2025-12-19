@extends('layouts.app')

@section('title', 'Contactez-nous')

@section('content')
@if(session('success'))
    <div id="success-msg" class="flex items-center bg-green-100 border border-green-500 text-green-700 px-4 py-3 rounded mb-6">
        <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
        </svg>
        <span>{{ session('success') }}</span>
    </div>

    <script>
        // Faire disparaître le message après 5 secondes
        setTimeout(() => {
            const msg = document.getElementById('success-msg');
            if(msg) msg.style.display = 'none';
        }, 5000);
    </script>
@endif

<div class="max-w-3xl mx-auto bg-white text-gray-800 rounded-2xl shadow-xl p-10 mt-12">

    <!-- Titre -->
    <h1 class="text-4xl font-extrabold text-center text-red-600 mb-6">
        Contactez-nous
    </h1>

    <p class="text-center text-gray-600 mb-10">
        Notre équipe est disponible pour répondre à toutes vos questions.  
        Choisissez votre moyen de contact préféré :
    </p>

    <!-- Informations directes -->
    <div class="grid md:grid-cols-2 gap-6 mb-10">

     
     <center>   <!-- Email -->
        <div class="flex flex-col items-center bg-gray-100 p-6 rounded-xl shadow-sm">
            <i class="bi bi-envelope-fill text-4xl text-red-600 mb-3"></i>
            <h3 class="text-xl font-bold mb-2">Email</h3>
            <a href="mailto:contact@votresite.com" class="text-red-600 font-semibold text-lg hover:underline">
                contact@votresite.com
            </a>
        </div>

    </div></center>

    <!-- Formulaire -->
<form action="{{ route('contact.send') }}" method="POST" class="space-y-6">
    @csrf

    <div>
        <label class="block text-sm font-semibold mb-1">Nom complet</label>
        <input type="text" name="name" class="w-full p-3 rounded-lg border border-gray-300 focus:ring-red-600 focus:border-red-600" required>
    </div>

    <div>
        <label class="block text-sm font-semibold mb-1">Email</label>
        <input type="email" name="email" class="w-full p-3 rounded-lg border border-gray-300 focus:ring-red-600 focus:border-red-600" required>
    </div>

    <div>
        <label class="block text-sm font-semibold mb-1">Numéro de téléphone</label>
        <input type="tel" name="phone" class="w-full p-3 rounded-lg border border-gray-300 focus:ring-red-600 focus:border-red-600" placeholder="" required>
    </div>

    <div>
        <label class="block text-sm font-semibold mb-1">Message</label>
        <textarea name="message" rows="5" class="w-full p-3 rounded-lg border border-gray-300 focus:ring-red-600 focus:border-red-600" required></textarea>
    </div>

    <button class="w-full bg-red-600 text-white py-3 rounded-lg text-lg font-bold hover:bg-red-700 transition">
        Envoyer ma demande
    </button>
</form>



</div>
@endsection
