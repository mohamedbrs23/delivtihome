@extends('layouts.app')

@section('title', 'Nos Services - Deliv To Home')

@section('content')
<div class="space-y-12">
 <!-- HERO FULL WIDTH AVEC BACKGROUND -->
<div class="relative w-full h-[60vh] bg-cover bg-center bg-no-repeat"
     style="background-image: url('https://images.unsplash.com/photo-1600585154340-be6161a56a0c?q=80');">

    <!-- Overlay sombre -->
    <div class="absolute inset-0 bg-black/60"></div>

    <!-- Contenu centré -->
    <div class="relative h-full flex flex-col items-center justify-center text-center px-4">
        <h1 class="text-4xl font-bold text-red-700 mb-4">
            Nos Services
        </h1>
        <p class="text-lg text-white max-w-3xl mx-auto">
            Déliv To Home est votre partenaire expert dans le déménagement, 
            le transport, la livraison, l'installation, et le montage de mobilier.
        </p>
    </div>
</div>


    <!-- Section 1: Déliv To Home - Présentation -->
    <div class="bg-white rounded-xl shadow-lg p-8">
        <div class="flex flex-col lg:flex-row items-center gap-8">
            <div class="lg:w-1/3">
                <div class="bg-red-50 rounded-xl p-6">
                    
                     <img src="{{ asset('images/logo.jpg') }}" alt="Deliv To Home" >
                </div>
            </div>
            <div class="lg:w-2/3">
                <h3 class="text-xl font-semibold text-red-700 mb-4">Qui sommes-nous ?</h3>
                <p class="text-black-600 mb-4">
                    Déliv To Home est votre partenaire expert dans le déménagement, le transport, 
                    la livraison, l'installation, et le montage de mobilier. Nous accompagnons 
                    particuliers et professionnels à chaque étape, en proposant des solutions 
                    sur mesure adaptées à vos besoins spécifiques.
                </p>
                <p class="text-gray-600">
                    Grâce à notre engagement et à notre expertise, nos services sont performants, 
                    que ce soit pour des déplacements locaux, nationaux ou internationaux. 
                    Avec Déliv To Home, vous bénéficiez d'une logistique fiable et de services personnalisés.
                </p>
            </div>
        </div>
    </div>

    <!-- Section 2: Nos principaux services -->
 <div class="text-center mb-10">
    <h2 class="text-3xl font-bold text-gray-800">
        Nos Services Principaux
    </h2>

    <div class="mx-auto mt-2 w-20 h-1 bg-red-700 rounded-full"></div>
</div>

    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">


    <!-- Service 1 -->
    <div class="bg-white rounded-xl shadow-md hover:shadow-xl transition duration-300 overflow-hidden">
        
        <!-- Image -->
        <div class="h-48 w-full">
            <img src="{{ asset('images/dlh.jpg') }}" 
                 alt="Livraison de mobilier" 
                 class="w-full h-full object-cover">
        </div>

        <!-- Content -->
        <div class="p-6">
            <h3 class="text-xl font-bold text-gray-800 mb-4">Livraison de Mobilier</h3>
            <ul class="space-y-2 text-gray-600">
                <li class="flex items-start">
                    <svg class="w-5 h-5 text-green-500 mr-2 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/>
                    </svg>
                    Transport et livraison sécurisée des meubles et équipements commerciaux
                </li>
                <li class="flex items-start">
                    <svg class="w-5 h-5 text-green-500 mr-2 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/>
                    </svg>
                    Service résidentiel pour les particuliers
                </li>
            </ul>
        </div>
    </div>

    <!-- Service 2 -->
    <div class="bg-white rounded-xl shadow-md hover:shadow-xl transition duration-300 overflow-hidden">
        
        <div class="h-48 w-full">
            <img src="{{ asset('images/ghg.png') }}" 
                 alt="Installation et montage" 
                 class="w-full h-full object-cover">
        </div>

        <div class="p-6">
            <h3 class="text-xl font-bold text-gray-800 mb-4">Installation et Montage</h3>
            <ul class="space-y-2 text-gray-600">
                <li class="flex items-start">
                    <svg class="w-5 h-5 text-green-500 mr-2 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/>
                    </svg>
                    Service professionnel et fiable par notre équipe spécialisée
                </li>
                <li class="flex items-start">
                    <svg class="w-5 h-5 text-green-500 mr-2 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/>
                    </svg>
                    Installation pour particuliers et professionnels
                </li>
            </ul>
        </div>
    </div>

    <!-- Service 3 -->
    <div class="bg-white rounded-xl shadow-md hover:shadow-xl transition duration-300 overflow-hidden">
        
        <div class="h-48 w-full">
            <img src="{{ asset('images/ppp.webp') }}" 
                 alt="Déménagement sur mesure" 
                 class="w-full h-full object-cover">
        </div>

        <div class="p-6">
            <h3 class="text-xl font-bold text-gray-800 mb-4">Déménagement sur Mesure</h3>
            <ul class="space-y-2 text-gray-600">
                <li class="flex items-start">
                    <svg class="w-5 h-5 text-green-500 mr-2 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/>
                    </svg>
                    Solutions adaptées à tous types de projets
                </li>
                <li class="flex items-start">
                    <svg class="w-5 h-5 text-green-500 mr-2 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"/>
                    </svg>
                    Organisation logistique garantissant votre sérénité
                </li>
            </ul>
        </div>
    </div>

</div>
<BR></BR>
<section class="bg-white py-12">
    <div class="max-w-6xl mx-auto px-6 md:px-12 grid grid-cols-1 md:grid-cols-4 gap-8 text-center">

        <!-- Bloc 1 -->
        <div class="flex flex-col items-center bg-gray-900 rounded-2xl p-6 shadow-lg hover:scale-105 transition-transform">
            <i class="bi bi-globe2 text-red-600 text-5xl mb-4"></i>
            <h3 class="text-white font-bold text-xl">Déliv To Home</h3>
            <p class="text-gray-300 text-sm">La référence du déménagement depuis plus de 10 ans sur internet</p>
        </div>

        <!-- Bloc 2 -->
        <div class="flex flex-col items-center bg-gray-900 rounded-2xl p-6 shadow-lg hover:scale-105 transition-transform">
            <i class="bi bi-headset text-red-600 text-5xl mb-4"></i>
            <h3 class="text-white font-bold text-xl">Service client</h3>
            <p class="text-gray-300 text-sm">Un service client disponible 7J/7</p>
        </div>

        <!-- Bloc 3 -->
        <div class="flex flex-col items-center bg-gray-900 rounded-2xl p-6 shadow-lg hover:scale-105 transition-transform">
            <i class="bi bi-people text-red-600 text-5xl mb-4"></i>
            <h3 class="text-white font-bold text-xl">100 000 déménagements</h3>
            <p class="text-gray-300 text-sm">Chaque année, plus de 100 000 demandes</p>
        </div>

        <!-- Bloc 4 -->
        <div class="flex flex-col items-center bg-gray-900 rounded-2xl p-6 shadow-lg hover:scale-105 transition-transform">
            <i class="bi bi-currency-dollar text-red-600 text-5xl mb-4"></i>
            <h3 class="text-white font-bold text-xl">Prix jusqu’à -40%</h3>
            <p class="text-gray-300 text-sm">Profitez des meilleurs tarifs</p>
        </div>

    </div>
</section>




    <!-- Section 3: Autres services spécialisés -->
   <div class="text-center mb-10">
    <h2 class="text-3xl font-bold text-gray-800">
        Services Spécialisés
    </h2>
 <div class="mx-auto mt-2 w-20 h-1 bg-red-700 rounded-full"></div>
</div>
        
        <div class="grid md:grid-cols-3 gap-8">
            <!-- Service 4: Garde-Meubles Sécurisés -->
            <div class="bg-white rounded-xl shadow-lg p-6 border-t-4 border-blue-600">
     <Center>           <div class="text-blue-900 text-2xl font-bold mb-2">1</div>
                <h3 class="text-xl font-bold text-gray-800 mb-4">Garde-Meubles Sécurisés</h3></Center>
                <ul class="space-y-3 text-gray-600">
                    <li class="flex items-start">
                        <svg class="w-5 h-5 text-blue-600 mr-2 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        <span>Espaces de stockage modernes et traitements sécurisés</span>
                    </li>
                    <li class="flex items-start">
                        <svg class="w-5 h-5 text-blue-600 mr-2 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        <span>Solutions flexibles adaptées à vos besoins</span>
                    </li>
                </ul>
            </div>

            <!-- Service 5: Services à l'International -->
            <div class="bg-white rounded-xl shadow-lg p-6 border-t-4 border-green-600">
           <Center>     <div class="text-green-700 text-2xl font-bold mb-2">2</div>
                <h3 class="text-xl font-bold text-gray-800 mb-4">Services à l'International</h3></Center>
                <ul class="space-y-3 text-gray-600">
                    <li class="flex items-start">
                        <svg class="w-5 h-5 text-green-600 mr-2 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        <span>Gestion complète de développement ou de transport à l'international</span>
                    </li>
                    <li class="flex items-start">
                        <svg class="w-5 h-5 text-green-600 mr-2 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        <span>Expertise dans les dimensions logistiques et administratives</span>
                    </li>
                </ul>
            </div>

            <!-- Service 6: Transport de Marchandises -->
            <div class="bg-white rounded-xl shadow-lg p-6 border-t-4 border-red-600">
               <Center> <div class="text-red-700 text-2xl font-bold mb-2">3</div>
                <h3 class="text-xl font-bold text-gray-800 mb-4">Transport de Marchandises</h3></Center>
                <ul class="space-y-3 text-gray-600">
                    <li class="flex items-start">
                        <svg class="w-5 h-5 text-red-600 mr-2 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        <span>Service de transport pour entreprises et particuliers</span>
                    </li>
                    <li class="flex items-start">
                        <svg class="w-5 h-5 text-red-600 mr-2 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        <span>Solutions sur mesure adaptées à vos besoins</span>
                    </li>
                    <li class="flex items-start">
                        <svg class="w-5 h-5 text-red-600 mr-2 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        <span>Système de suivi et assurance de vos biens</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
<BR>
</BR>
<section class="bg-gray-100 py-16">
    <div class="max-w-6xl mx-auto px-4">
        <h2 class="text-3xl font-bold text-center text-gray-800 mb-4">
            Nos formules de déménagement
        </h2>
        <div class="mx-auto mb-10 w-20 h-1 bg-red-700 rounded-full"></div>

        <div class="overflow-x-auto">
            <div class="rounded-2xl shadow-lg overflow-hidden">
                <table class="w-full text-center text-white bg-gray-900 rounded-2xl">
                    <thead class="bg-gray-800">
                        <tr>
                            <th class="p-4 text-left font-semibold">Services</th>
                            <th class="p-4 font-semibold text-red-500">Économique</th>
                            <th class="p-4 font-semibold text-red-500">Standard</th>
                            <th class="p-4 font-semibold text-red-500">Clé en main</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr class="border-t border-gray-700">
                            <td class="p-4 text-left">Chargement, livraison et transport</td>
                            <td class="p-4">✔️</td>
                            <td class="p-4">✔️</td>
                            <td class="p-4">✔️</td>
                        </tr>

                        <tr class="border-t border-gray-700 bg-gray-800/50">
                            <td class="p-4 text-left">Mise sous protection des meubles</td>
                            <td class="p-4">✔️</td>
                            <td class="p-4">✔️</td>
                            <td class="p-4">✔️</td>
                        </tr>

                        <tr class="border-t border-gray-700">
                            <td class="p-4 text-left">Emballage / Déballage objets fragiles</td>
                            <td class="p-4 text-gray-400">—</td>
                            <td class="p-4">✔️</td>
                            <td class="p-4">✔️</td>
                        </tr>

                        <tr class="border-t border-gray-700 bg-gray-800/50">
                            <td class="p-4 text-left">Démontage & remontage des meubles</td>
                            <td class="p-4 text-gray-400">—</td>
                            <td class="p-4">✔️</td>
                            <td class="p-4">✔️</td>
                        </tr>

                        <tr class="border-t border-gray-700">
                            <td class="p-4 text-left">Emballage / Déballage objets non fragiles</td>
                            <td class="p-4 text-gray-400">—</td>
                            <td class="p-4 text-gray-400">—</td>
                            <td class="p-4">✔️</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>


<BR></BR>

    <!-- Section 4: Nos engagements -->
    <div class="bg-gradient-to-r from-blue-50 to-gray-50 rounded-xl shadow-lg p-8">
        <h2 class="text-3xl font-bold text-center text-gray-800 mb-8">Nos Engagements</h2>
        
        
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="text-center p-4">
                <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3 class="font-bold text-lg text-gray-800 mb-2">Fiabilité et ponctualité</h3>
                <p class="text-gray-600">Respect des délais et engagements</p>
            </div>
            
            <div class="text-center p-4">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3 class="font-bold text-lg text-gray-800 mb-2">Qualité de service</h3>
                <p class="text-gray-600">Professionnalisme et expertise</p>
            </div>
            
            <div class="text-center p-4">
                <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905a3.61 3.61 0 01-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5"/>
                    </svg>
                </div>
                <h3 class="font-bold text-lg text-gray-800 mb-2">Satisfaction client</h3>
                <p class="text-gray-600">Garantie de qualité et service client</p>
            </div>
            
            <div class="text-center p-4">
                <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
                <h3 class="font-bold text-lg text-gray-800 mb-2">Flexibilité</h3>
                <p class="text-gray-600">Adaptation à vos besoins spécifiques</p>
            </div>
        </div>
    </div>
<BR></BR>
<!-- POURQUOI CHOISIR DÉLIV TO HOME -->
<section class="bg-black rounded-xl shadow-xl py-20">
    <div class="max-w-7xl mx-auto px-6 md:px-12">

        <!-- Titre -->
        <div class="text-center mb-16">
            <h2 class="text-4xl font-extrabold text-white">
                Pourquoi choisir <span class="text-red-700">Déliv To Home</span> ?
            </h2>
            <div class="mx-auto mt-4 w-24 h-1 bg-red-700 rounded-full"></div>
        </div>

        <!-- Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">

            <!-- Card 1 -->
            <div class="bg-gray-900 border border-gray-800 rounded-2xl p-8 text-center hover:border-red-700 hover:shadow-2xl transition">
                <div class="w-16 h-16 mx-auto mb-6 rounded-full bg-red-700/10 flex items-center justify-center">
                    <svg class="w-8 h-8 text-red-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M9 12l2 2 4-4m5-3v6a9 9 0 11-18 0V7l9-4 9 4z"/>
                    </svg>
                </div>
                <h3 class="text-white font-bold text-lg mb-2">Entreprise certifiée</h3>
                <p class="text-gray-400 text-sm">
                    Une équipe professionnelle, formée et hautement qualifiée.
                </p>
            </div>

            <!-- Card 2 -->
            <div class="bg-gray-900 border border-gray-800 rounded-2xl p-8 text-center hover:border-red-700 hover:shadow-2xl transition">
                <div class="w-16 h-16 mx-auto mb-6 rounded-full bg-red-700/10 flex items-center justify-center">
                    <svg class="w-8 h-8 text-red-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M12 11c1.657 0 3-1.343 3-3S13.657 5 12 5s-3 1.343-3 3 1.343 3 3 3z"/>
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M12 22s8-4.5 8-11a8 8 0 10-16 0c0 6.5 8 11 8 11z"/>
                    </svg>
                </div>
                <h3 class="text-white font-bold text-lg mb-2">Suivi en temps réel</h3>
                <p class="text-gray-400 text-sm">
                    Visibilité complète sur le transport et la livraison.
                </p>
            </div>

            <!-- Card 3 -->
            <div class="bg-gray-900 border border-gray-800 rounded-2xl p-8 text-center hover:border-red-700 hover:shadow-2xl transition">
                <div class="w-16 h-16 mx-auto mb-6 rounded-full bg-red-700/10 flex items-center justify-center">
                    <svg class="w-8 h-8 text-red-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M13 6h5l3 5v6h-2M3 17V6h10v11H3z"/>
                    </svg>
                </div>
                <h3 class="text-white font-bold text-lg mb-2">Matériel professionnel</h3>
                <p class="text-gray-400 text-sm">
                    Véhicules modernes et équipements sécurisés.
                </p>
            </div>

            <!-- Card 4 -->
            <div class="bg-gray-900 border border-gray-800 rounded-2xl p-8 text-center hover:border-red-700 hover:shadow-2xl transition">
                <div class="w-16 h-16 mx-auto mb-6 rounded-full bg-red-700/10 flex items-center justify-center">
                    <svg class="w-8 h-8 text-red-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3 class="text-white font-bold text-lg mb-2">Disponibilité rapide</h3>
                <p class="text-gray-400 text-sm">
                    Intervention rapide selon vos délais.
                </p>
            </div>

        </div>
    </div>
</section>
<BR></BR>

<!-- TEXTE ENTRE LES DEUX SECTIONS -->
<section class="bg-black py-16">
    <div class="max-w-4xl mx-auto rounded-xl shadow-xl text-center px-6">
        <p class="text-gray-300 text-lg leading-relaxed">
            Chez <span class="text-red-700 font-semibold">Déliv To Home</span>, chaque déménagement est pris en charge
            avec rigueur, professionnalisme et transparence. De la préparation à la livraison finale,
            nous vous garantissons une organisation maîtrisée et une tranquillité d’esprit totale.
        </p>

        <p class="text-gray-400 text-base mt-6">
            Nos solutions sont adaptées à vos besoins, à votre budget et à vos délais,
            avec un accompagnement personnalisé à chaque étape.
        </p>
    </div>
</section>
<BR></BR>

<!-- SECTION CTA -->
<div class="bg-gradient-to-r from-red-600 to-red-700 rounded-xl shadow-xl p-8 text-white text-center">
    <h2 class="text-3xl font-bold mb-4">Prêt à déménager en toute sérénité ?</h2>
    <p class="text-xl mb-8 max-w-2xl mx-auto">
        Demandez un devis gratuit et personnalisé pour votre projet
    </p>
    <a href="{{ route('devis') }}" 
       class="inline-block bg-white text-red-700 font-bold text-lg rounded-lg px-8 py-4 shadow-lg hover:bg-gray-100 hover:shadow-xl transition duration-300">
        Demander un devis gratuit
    </a>
</div>

<br>

<!-- SECTION INFORMATIONS -->
<section class="py-10">
    <div class="max-w-7xl mx-auto px-6">
        <div class="relative bg-black rounded-3xl p-10 grid grid-cols-1 md:grid-cols-3 gap-8 text-center text-white">

            <!-- Séparateurs -->
            <div class="hidden md:block absolute left-1/3 top-0 h-full w-px bg-red-700"></div>
            <div class="hidden md:block absolute left-2/3 top-0 h-full w-px bg-red-700"></div>

            <!-- Bloc 1 -->
            <div class="flex flex-col items-center gap-3">
                <div class="text-red-700 text-4xl">
                    <i class="fa-solid fa-tag"></i>
                </div>
                <h3 class="text-xl font-bold">100% gratuit</h3>
                <p class="text-gray-300">et sans engagement</p>
            </div>

            <!-- Bloc 2 -->
            <div class="flex flex-col items-center gap-3">
                <div class="text-red-700 text-4xl">
                    <i class="fa-solid fa-thumbs-up"></i>
                </div>
                <h3 class="text-xl font-bold">+ de 100 000 personnes</h3>
                <p class="text-gray-300">nous ont fait une demande</p>
            </div>

            <!-- Bloc 3 -->
            <div class="flex flex-col items-center gap-3">
                <div class="text-red-700 text-4xl">
                    <i class="fa-solid fa-medal"></i>
                </div>
                <h3 class="text-xl font-bold">Déménager</h3>
                <p class="text-gray-300">en toute confiance !</p>
            </div>

        </div>
    </div>
</section>



@endsection