<footer class="bg-black text-gray-300 py-12 mt-12">
    <div class="container mx-auto grid grid-cols-1 md:grid-cols-4 gap-10 px-6">

        <!-- Logo + description -->
        <div>
    <h2 class="text-white text-xl font-bold flex items-center gap-2">
        <img src="{{ asset('images/logo.jpg') }}" alt="Logo Deliv To Home" class="h-6 w-6 object-contain">
        Deliv To Home
    </h2>
    <p class="mt-4 text-sm text-gray-400 leading-6">
        Service de déménagement professionnel : transport, montage,
        emballage et livraison partout au France. Rapidité, sécurité et
        fiabilité garanties.
    </p>
</div>


        <!-- Liens rapides -->
        <div>
            <h3 class="text-white text-lg font-semibold mb-4">Liens rapides</h3>
            <ul class="space-y-2 text-sm">
                <li><a href="{{ url('/') }}" class="hover:text-red-700 transition">Accueil</a></li>
                <li><a href="{{ url('/services') }}" class="hover:text-red-700 transition">Services</a></li>
                <li><a href="{{ url('/devis') }}" class="hover:text-red-700 transition">Demander un devis</a></li>
                <li><a href="{{ url('/contact') }}" class="hover:text-red-700 transition">Contact</a></li>
                  <li><a href="{{ route('guide.demenagement') }}" class="hover:text-red-700 transition">Guide Déménagement</a></li> <!-- nouveau lien -->
                   <li> <a href="{{ route('pages.mentions-legales') }}" class="hover:text-red-700 transition">Mentions légales</a></li> <!-- nouveau lien -->
   
            </ul>
        </div>

        <!-- Services -->
        <div>
            <h3 class="text-white text-lg font-semibold mb-4">Nos services</h3>
            <ul class="space-y-2 text-sm">
                <li class="hover:text-red-700 transition">Déménagement national</li>
                <li class="hover:text-red-700 transition">Déménagement international</li>
                <li class="hover:text-red-700 transition">Transport & livraison</li>
                <li class="hover:text-red-700 transition">Montage & installation</li>
                <li class="hover:text-red-700 transition">Emballage & protection des biens</li>
                <li class="hover:text-red-700 transition">Déménagement sur mesure</li>
                <li class="hover:text-red-700 transition">Gestion administrative du déménagement</li>

            </ul>
        </div>

        <!-- Contact -->
        <div>
            <h3 class="text-white text-lg font-semibold mb-4">Contact</h3>
            <ul class="space-y-3 text-sm">
               
                <li class="flex items-center gap-2">
                    <i class="bi bi-envelope text-red-700"></i>
                    contact@delivtohome.com
                </li>
               <li class="flex items-center gap-2">
    <i class="bi bi-geo-alt text-red-700"></i>
    Lyon,
   <span class="inline-flex items-center gap-2">
    France
    <img 
        src="https://upload.wikimedia.org/wikipedia/en/c/c3/Flag_of_France.svg"
        alt="France"
        class="h-4 w-auto inline-block align-middle"
    >
</span>

</li>
            </ul>

            <!-- Réseaux sociaux -->
            <div class="flex gap-4 mt-4 text-xl">
                <a href="#" class="hover:text-red-700"><i class="bi bi-facebook"></i></a>
                <a href="#" class="hover:text-red-700"><i class="bi bi-instagram"></i></a>
               
            </div>
        </div>

    </div>
    <div class="mt-8 text-center">
    <a href="{{ route('admin.login') }}"
       class="inline-block px-6 py-3 bg-red-700 text-white font-semibold rounded-lg 
              hover:bg-white hover:text-red-700 border border-red-700 transition shadow-lg">
        Dashboard Administration
    </a>
</div>


    <div class="border-t border-white-800 mt-10 pt-6 text-center text-sm text-gray-500">
        © {{ date('Y') }} Deliv To Home — Tous droits réservés.
    </div>
</footer>
