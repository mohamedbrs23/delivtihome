@extends('layouts.app')

@section('title','Accueil - Deliv To Home')

@section('content')
    <!-- Hero -->
    <section class="text-center">
        <h6 class="text-3xl md:text-5xl font-extrabold text-black-900 leading-tight">
            Votre déménagement en<br class="hidden md:block"> France et en Europe, simple<br class="md:hidden"> et sans stress !
        </h6>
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


        <div class="mt-6 flex justify-center gap-4">
    {{-- Bouton principal rouge --}}
    <a href="{{ route('devis') }}"
       class="px-6 py-3 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-lg shadow-md transition">
        Je demande un devis
    </a>

    {{-- Bouton bordure rouge --}}
    <a href="{{ route('services') }}"
       class="px-6 py-3 border border-red-600 text-red-600 font-semibold rounded-lg hover:bg-red-600 hover:text-white transition">
        Nos services
    </a>
</div>

      <!-- Hero Carousel -->
<!-- Hero Carousel -->
<div class="mt-8 w-full">
    <div class="swiper mySwiper w-full rounded-2xl shadow-md">
        <div class="swiper-wrapper">

            <!-- Image 1 -->
            <div class="swiper-slide">
                <img src="{{ asset('images/ewwe.jpg') }}"
                     class="w-full h-96 object-cover rounded-2xl"
                     alt="CAM">
            </div>

            <!-- Image 2 -->
            <div class="swiper-slide">
                <img src="{{ asset('images/CAM.jpg') }}"
                     class="w-full h-96 object-cover rounded-2xl"
                     alt="logo">
            </div>

            <!-- Image 3 -->
            <div class="swiper-slide">
                <img src="{{ asset('images/inst.jpg') }}"
                     class="w-full h-96 object-cover rounded-2xl"
                     alt="img3">
            </div>

        </div>

        <!-- Pagination -->
        <div class="swiper-pagination"></div>

        <!-- Navigation -->
        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>
    </div>
</div>


<!-- inclure Swiper JS juste avant la fermeture de body -->
<script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Vérifie qu'il n'y a pas d'erreur console si Swiper n'est pas chargé
    if (typeof Swiper === 'undefined') {
        console.error('Swiper n\'est pas chargé — vérifie le script CDN.');
        return;
    }

    const swiper = new Swiper('.mySwiper', {
        loop: true,
        autoplay: {
            delay: 3000,
            disableOnInteraction: false, // l'autoplay continue après interaction
            pauseOnMouseEnter: true     // met en pause quand la souris est dessus (optionnel)
        },
        pagination: {
            el: '.swiper-pagination',
            clickable: true,
        },
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
        },
        // optionnel : rendre le swipe tactile plus fluide
        speed: 600,
        centeredSlides: true,
    });
});
</script>
    </section>
    <br>

<div class="container mx-auto px-4">

    <!-- SECTION 1 -->
<!-- SECTION 1 REWORKÉE -->
<section class="mt-8">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <div class="bg-white rounded-xl shadow p-6 flex items-center gap-4">
            <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center">
                <i class="bi bi-house-fill text-2xl text-blue-700"></i>
            </div>
            <div>
                <h3 class="font-semibold">Déménagement national</h3>
                <p class="text-sm text-gray-500">Transport, emballage et dépose.</p>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow p-6 flex items-center gap-4">
            <div class="w-12 h-12 rounded-full bg-green-100 flex items-center justify-center">
                <i class="bi bi-globe-europe-africa text-2xl text-green-700"></i>
            </div>
            <div>
                <h3 class="font-semibold">Déménagement Europe</h3>
                <p class="text-sm text-gray-500">Trajets internationaux sécurisés.</p>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow p-6 flex items-center gap-4">
            <div class="w-12 h-12 rounded-full bg-orange-100 flex items-center justify-center">
                <i class="bi bi-box-seam-fill text-2xl text-orange-600"></i>
            </div>
            <div>
                <h3 class="font-semibold">Stockage & garde-meubles</h3>
                <p class="text-sm text-gray-500">Espaces sécurisés et flexibles.</p>
            </div>
        </div>

    </div>
</section>


    <!-- SECTION 2 -->
    <section class="mt-8">
        <div class="bg-white rounded-xl shadow p-6 grid grid-cols-1 md:grid-cols-3 gap-6 items-center">

            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-full bg-gray-100 flex items-center justify-center">
                    <i class="bi bi-arrow-repeat text-2xl text-blue-700"></i>
                </div>
                <div>
                    <div class="font-semibold">Plus de 10 ans d'expérience</div>
                    <div class="text-sm text-gray-500">Professionnels formés et équipés</div>
                </div>
            </div>

            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-full bg-gray-100 flex items-center justify-center">
                    <i class="bi bi-person-workspace text-2xl text-red-600"></i>
                </div>
                <div>
                    <div class="font-semibold">Équipe professionnelle et réactive</div>
                    <div class="text-sm text-gray-500">Organisation et suivi complet</div>
                </div>
            </div>

            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-full bg-gray-100 flex items-center justify-center">
                    <i class="bi bi-clock-history text-2xl text-yellow-600"></i>
                </div>
                <div>
                    <div class="font-semibold">Devis clair et rapide</div>
                    <div class="text-sm text-gray-500">Obtenez une estimation en 2 minutes</div>
                </div>
            </div>

        </div>
    </section>

</div>
<br> 
<br>
<section class="bg-white py-12">
    <div class="max-w-6xl mx-auto px-6 md:px-12 grid grid-cols-1 md:grid-cols-4 gap-8 text-center">

        <!-- Bloc 1 -->
        <div class="flex flex-col items-center bg-black rounded-2xl p-6 shadow-lg hover:scale-105 transition-transform">
            <i class="bi bi-globe2 text-red-600 text-5xl mb-4"></i>
            <h3 class="text-white font-bold text-xl">Déliv To Home</h3>
            <p class="text-gray-300 text-sm">La référence du déménagement depuis plus de 10 ans sur internet</p>
        </div>

        <!-- Bloc 2 -->
        <div class="flex flex-col items-center bg-black rounded-2xl p-6 shadow-lg hover:scale-105 transition-transform">
            <i class="bi bi-headset text-red-600 text-5xl mb-4"></i>
            <h3 class="text-white font-bold text-xl">Service client</h3>
            <p class="text-gray-300 text-sm">Un service client disponible 7J/7</p>
        </div>

        <!-- Bloc 3 -->
        <div class="flex flex-col items-center bg-black rounded-2xl p-6 shadow-lg hover:scale-105 transition-transform">
            <i class="bi bi-people text-red-600 text-5xl mb-4"></i>
            <h3 class="text-white font-bold text-xl">100 000 déménagements</h3>
            <p class="text-gray-300 text-sm">Chaque année, plus de 100 000 demandes</p>
        </div>

        <!-- Bloc 4 -->
        <div class="flex flex-col items-center bg-black rounded-2xl p-6 shadow-lg hover:scale-105 transition-transform">
            <i class="bi bi-currency-dollar text-red-600 text-5xl mb-4"></i>
            <h3 class="text-white font-bold text-xl">Prix jusqu’à -40%</h3>
            <p class="text-gray-300 text-sm">Profitez des meilleurs tarifs</p>
        </div>

    </div>
</section>




<div class="w-full bg-white text-gray-900 py-12 px-6 md:px-12">
    <div class="max-w-6xl mx-auto">

        <!-- TITRE PRINCIPAL -->
        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold text-red-700">
                Les questions les plus fréquentes pour votre devis de déménagement
            </h2>
            <div class="mx-auto mt-2 w-20 h-1 bg-black rounded-full"></div>
        </div>

        <p class="mb-8 text-gray-700 text-lg leading-relaxed">
            Un devis pour un déménagement est défini par plusieurs éléments clés qui permettent de déterminer le coût
            et les détails du service que vous attendez de votre déménageur. Mais quels sont les éléments clés qui vont
            nous permettre de vous établir un devis pour votre déménagement ?
        </p>

        <!-- FAQ accordéon -->
        <div class="space-y-4">

            <!-- Question 1 -->
            <div class="bg-gray-200 rounded-lg shadow-inner">
                <button class="w-full text-left px-6 py-4 flex justify-between items-center focus:outline-none faq-btn">
                    <span>Comment obtenir un devis pour votre déménagement avec Deliv To Home ?</span>
                    <span class="text-red-700">+</span>
                </button>
                <div class="faq-content px-6 py-4 hidden text-gray-700">
                    Remplissez notre formulaire en ligne avec les informations demandées sur votre logement, vos biens 
                    et vos besoins pour recevoir une estimation rapide et précise.
                </div>
            </div>

            <!-- Question 2 -->
            <div class="bg-gray-200 rounded-lg shadow-inner">
                <button class="w-full text-left px-6 py-4 flex justify-between items-center focus:outline-none faq-btn">
                    <span>Quel est le coût total d'un déménagement ?</span>
                    <span class="text-red-700">+</span>
                </button>
                <div class="faq-content px-6 py-4 hidden text-gray-700">
                    Le coût dépend du volume, de la distance, de la formule choisie et des services supplémentaires (monte-charge, 
                    démontage, protection des objets fragiles, etc.).
                </div>
            </div>

            <!-- Question 3 -->
            <div class="bg-gray-200 rounded-lg shadow-inner">
                <button class="w-full text-left px-6 py-4 flex justify-between items-center focus:outline-none faq-btn">
                    <span>Pourquoi le volume impacte votre devis de déménagement ?</span>
                    <span class="text-red-700">+</span>
                </button>
                <div class="faq-content px-6 py-4 hidden text-gray-700">
                    Plus le volume à transporter est important, plus les ressources et le temps nécessaires augmentent, 
                    impactant directement le coût total.
                </div>
            </div>

            <!-- Question 4 -->
            <div class="bg-gray-200 rounded-lg shadow-inner">
                <button class="w-full text-left px-6 py-4 flex justify-between items-center focus:outline-none faq-btn">
                    <span>Quels services sont inclus dans nos devis de déménagement ?</span>
                    <span class="text-red-700">+</span>
                </button>
                <div class="faq-content px-6 py-4 hidden text-gray-700">
                    Le devis inclut le transport, la manutention, la protection des meubles et objets, l’emballage et 
                    déballage selon la formule choisie.
                </div>
            </div>

            <!-- Question 5 -->
            <div class="bg-gray-200 rounded-lg shadow-inner">
                <button class="w-full text-left px-6 py-4 flex justify-between items-center focus:outline-none faq-btn">
                    <span>Comment est prévue la date et l'heure de votre déménagement ?</span>
                    <span class="text-red-700">+</span>
                </button>
                <div class="faq-content px-6 py-4 hidden text-gray-700">
                    La date est fixée selon vos disponibilités et nos possibilités, en tenant compte de la période et 
                    des contraintes logistiques.
                </div>
            </div>

        </div>
        <BR>
        </BR>

        <!-- Infos complémentaires après devis -->
        <div class="mt-12 space-y-6">

            <!-- H3 - Services selon les formules -->
            <div class="text-center mb-6">
                <h3 class="text-2xl font-bold text-red-700">
                    Ce qui est pris en charge selon les formules
                </h3>
                <div class="mx-auto mt-2 w-16 h-1 bg-black rounded-full"></div>
            </div>

            <p class="text-gray-700">
                Les prestations incluses peuvent varier selon la formule choisie (Access, Access +, Standing, Standing +, 
                Optimum) : chargement, transport, livraison, protection du mobilier, mise sous housse, cartons, démontage 
                et remontage, emballage/déballage, etc.
            </p>

            <!-- H3 - Infos à fournir -->
            <div class="text-center mb-6">
                <h3 class="text-2xl font-bold text-red-700">
                    Quelles infos fournir pour un devis précis ?
                </h3>
                <div class="mx-auto mt-2 w-16 h-1 bg-black rounded-full"></div>
            </div>

            <ul class="list-disc list-inside space-y-2 text-gray-700">
                <li><strong>Date du déménagement :</strong> Plus vous planifiez tôt, mieux c’est.</li>
                <li><strong>Taille du logement :</strong> Permet d’estimer le volume.</li>
                <li><strong>Liste des meubles et objets :</strong> Indiquez les éléments fragiles ou volumineux.</li>
            </ul>

            <!-- H3 - Après la prise de devis -->
            <div class="text-center mb-6">
                <h3 class="text-2xl font-bold text-red-700">
                    Après la prise de devis
                </h3>
                <div class="mx-auto mt-2 w-16 h-1 bg-black rounded-full"></div>
            </div>

            <p class="text-gray-700">
                Le devis est gratuit et sans engagement. Une fois signé, il devient un contrat. Une visite technique peut 
                être programmée pour confirmer le volume et les conditions d’accès.
            </p>
        </div>

    </div>
</div>
             


<!-- Script accordéon FAQ -->
<script>
    document.querySelectorAll('.faq-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const content = btn.nextElementSibling;
            content.classList.toggle('hidden');
            btn.querySelector('span:last-child').textContent = content.classList.contains('hidden') ? '+' : '-';
        });
    });
</script>

<BR></BR>
<!-- PROCESS DÉMÉNAGEMENT -->
<section class="bg-black rounded-2xl py-20">
    <div class="max-w-7xl mx-auto px-6 md:px-12">

        <!-- Titre -->
        <div class="text-center mb-14">
            <h2 class="text-4xl font-extrabold text-white">
                Votre déménagement en <span class="text-red-700">4 étapes simples</span>
            </h2>
            <div class="mx-auto mt-4 w-24 h-1 bg-red-700 rounded-full"></div>
            <p class="mt-6 text-gray-300 max-w-3xl mx-auto">
                Un accompagnement clair, professionnel et sans stress, de la demande de devis
                jusqu’à l’installation finale.
            </p>
        </div>

        <!-- Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">

            <!-- Étape 1 -->
            <div class="relative rounded-2xl overflow-hidden shadow-xl group">
               <img src="{{ asset('images/FRM.png') }}"
                     class="h-80 w-full object-cover group-hover:scale-110 transition duration-500">
                <div class="absolute inset-0 bg-black/70"></div>

                <div class="absolute inset-0 flex flex-col items-center justify-center text-center px-4">
                    <div class="text-red-700 text-4xl font-extrabold mb-3">01</div>
                    <h3 class="text-white font-bold text-xl mb-2">Demande de devis</h3>
                    <p class="text-gray-300 text-sm">
                        Remplissez notre formulaire en ligne en quelques minutes.
                    </p>
                </div>
            </div>

            <!-- Étape 2 -->
            <div class="relative rounded-2xl overflow-hidden shadow-xl group">
                 <img src="{{ asset('images/KKL.png') }}"
                     class="h-80 w-full object-cover group-hover:scale-110 transition duration-500">
                <div class="absolute inset-0 bg-black/70"></div>

                <div class="absolute inset-0 flex flex-col items-center justify-center text-center px-4">
                    <div class="text-red-700 text-4xl font-extrabold mb-3">02</div>
                    <h3 class="text-white font-bold text-xl mb-2">Analyse & planification</h3>
                    <p class="text-gray-300 text-sm">
                        Nous organisons votre déménagement selon vos besoins.
                    </p>
                </div>
            </div>

            <!-- Étape 3 -->
            <div class="relative rounded-2xl overflow-hidden shadow-xl group">
                <img src="{{ asset('images/dfd.jpg') }}"
                     class="h-80 w-full object-cover group-hover:scale-110 transition duration-500">
                <div class="absolute inset-0 bg-black/70"></div>

                <div class="absolute inset-0 flex flex-col items-center justify-center text-center px-4">
                    <div class="text-red-700 text-4xl font-extrabold mb-3">03</div>
                    <h3 class="text-white font-bold text-xl mb-2">Transport sécurisé</h3>
                    <p class="text-gray-300 text-sm">
                        Chargement, transport et suivi de vos biens.
                    </p>
                </div>
            </div>

            <!-- Étape 4 -->
            <div class="relative rounded-2xl overflow-hidden shadow-xl group">
                <img src="{{ asset('images/inst.jpg') }}"
                     class="h-80 w-full object-cover group-hover:scale-110 transition duration-500">
                <div class="absolute inset-0 bg-black/70"></div>

                <div class="absolute inset-0 flex flex-col items-center justify-center text-center px-4">
                    <div class="text-red-700 text-4xl font-extrabold mb-3">04</div>
                    <h3 class="text-white font-bold text-xl mb-2">Installation finale</h3>
                    <p class="text-gray-300 text-sm">
                        Livraison, montage et mise en place chez vous.
                    </p>
                </div>
            </div>

        </div>

        <!-- CTA -->
        <div class="text-center mt-14">
            <a href="{{ route('devis') }}"
               class="inline-block bg-red-700 hover:bg-red-800 text-white font-bold
                      text-lg px-10 py-4 rounded-xl shadow-xl transition">
                Lancer mon devis maintenant
            </a>
        </div>

    </div>
</section>
<BR>
</BR>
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
                    <!-- Shield Check -->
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
                    <!-- Location -->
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
                    <!-- Truck -->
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
                    <!-- Clock -->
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

    <!-- Section 5: CTA -->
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
</div>
<br>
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

<BR></BR>

   <!-- Customer reviews & CTA -->
<section class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-6 items-center">

    <!-- Avis clients -->
    <div class="bg-white rounded-xl shadow p-6">
        <h4 class="font-semibold text-xl">Avis clients</h4>

        <div class="mt-4 flex items-center gap-4">
            <!-- Stars -->
            <div class="flex gap-1">
                <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.95a1 1 0 00.95.69h4.146c.969 0 1.371 1.24.588 1.81l-3.357 2.44a1 1 0 00-.364 1.118l1.286 3.95c.3.921-.755 1.688-1.54 1.118l-3.357-2.44a1 1 0 00-1.176 0l-3.357 2.44c-.784.57-1.838-.197-1.539-1.118l1.286-3.95a1 1 0 00-.364-1.118L2.03 9.377c-.783-.57-.38-1.81.588-1.81h4.146a1 1 0 00.95-.69l1.286-3.95z"/></svg>
                <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.95a1 1 0 00.95.69h4.146c.969 0 1.371 1.24.588 1.81l-3.357 2.44a1 1 0 00-.364 1.118l1.286 3.95c.3.921-.755 1.688-1.54 1.118l-3.357-2.44a1 1 0 00-1.176 0l-3.357 2.44c-.784.57-1.838-.197-1.539-1.118l1.286-3.95a1 1 0 00-.364-1.118L2.03 9.377c-.783-.57-.38-1.81.588-1.81h4.146a1 1 0 00.95-.69l1.286-3.95z"/></svg>
                <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.95a1 1 0 00.95.69h4.146c.969 0 1.371 1.24.588 1.81l-3.357 2.44a1 1 0 00-.364 1.118l1.286 3.95c.3.921-.755 1.688-1.54 1.118l-3.357-2.44a1 1 0 00-1.176 0l-3.357 2.44c-.784.57-1.838-.197-1.539-1.118l1.286-3.95a1 1 0 00-.364-1.118L2.03 9.377c-.783-.57-.38-1.81.588-1.81h4.146a1 1 0 00.95-.69l1.286-3.95z"/></svg>
                <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.95a1 1 0 00.95.69h4.146c.969 0 1.371 1.24.588 1.81l-3.357 2.44a1 1 0 00-.364 1.118l1.286 3.95c.3.921-.755 1.688-1.54 1.118l-3.357-2.44a1 1 0 00-1.176 0l-3.357 2.44c-.784.57-1.838-.197-1.539-1.118l1.286-3.95a1 1 0 00-.364-1.118L2.03 9.377c-.783-.57-.38-1.81.588-1.81h4.146a1 1 0 00.95-.69l1.286-3.95z"/></svg>
                <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.95a1 1 0 00.95.69h4.146c.969 0 1.371 1.24.588 1.81l-3.357 2.44a1 1 0 00-.364 1.118l1.286 3.95c.3.921-.755 1.688-1.54 1.118l-3.357-2.44a1 1 0 00-1.176 0l-3.357 2.44c-.784.57-1.838-.197-1.539-1.118l1.286-3.95a1 1 0 00-.364-1.118L2.03 9.377c-.783-.57-.38-1.81.588-1.81h4.146a1 1 0 00.95-.69l1.286-3.95z"/></svg>
            </div>

            <div>
                <div class="text-2xl font-bold">4.9</div>
                <div class="text-sm text-gray-500">Basé sur 250 avis</div>
            </div>
        </div>

        <p class="mt-4 text-gray-600 text-sm">Nos clients apprécient notre professionnalisme et la rapidité du service.</p>
    </div>

    <!-- CTA -->
    <div class="flex justify-center items-center">
        <a href="{{ route('devis') }}" 
           class="w-full text-center px-6 py-3 bg-red-600 text-white font-semibold 
                  rounded-lg shadow-md border border-transparent
                  hover:bg-white hover:text-red-600 hover:border-red-600 hover:shadow-lg 
                  transition duration-200">
            Obtenir mon devis en 2 minutes
        </a>
    </div>

</section>

    <style>
    /* Style des boutons Next & Prev */
    .swiper-button-next,
    .swiper-button-prev {
        width: 45px;
        height: 45px;
        background: rgba(0, 0, 0, 0.8); /* noir transparent */
        border-radius: 50%;
        color: #b91c1c !important; /* red-700 */
        display: flex;
        align-items: center;
        justify-content: center;
        transition: 0.3s ease-in-out;
        backdrop-filter: blur(4px);
    }

    /* Flèches */
    .swiper-button-next::after,
    .swiper-button-prev::after {
        font-size: 20px;
        font-weight: bold;
    }

    /* Hover */
    .swiper-button-next:hover,
    .swiper-button-prev:hover {
        background: #b91c1c; /* red-700 */
        color: #fff !important;
        transform: scale(1.15);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.5);
    }

    /* Position */
    .swiper-button-prev {
        left: 12px !important;
    }

    .swiper-button-next {
        right: 12px !important;
    }
</style>

   

@endsection

