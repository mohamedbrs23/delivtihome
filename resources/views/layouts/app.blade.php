<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title', 'Deliv To Home')</title>
<link rel="icon" type="image/png" href="{{ asset('images/logo.jpg') }}">
<script src="https://www.google.com/recaptcha/api.js?hl=fr" async defer></script>

    <!-- Tailwind Play CDN (prototype rapide) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<!-- Swiper CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css"/>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
   <!-- ================= TOP BAR ================= -->
    <div class="bg-black text-gray-200 text-sm py-2 hidden md:block">
        <div class="max-w-6xl mx-auto px-4 flex items-center justify-between">

            <!-- Left: Email + Phone -->
            <div class="flex items-center gap-8">

                <div class="flex items-center gap-2">
                    <i class="bi bi-envelope-fill text-red-700"></i>
                    <a href="mailto:contact@delivtohome.com" class="hover:text-red-700 transition">
                        contact@delivtohome.com
                    </a>
                </div>

               

            </div>

            <!-- Right: Social icons -->
            <div class="flex items-center gap-4">
                <a href="#" class="hover:text-red-700"><i class="bi bi-facebook"></i></a>
                <a href="#" class="hover:text-red-700"><i class="bi bi-instagram"></i></a>
                
                <!-- Drapeau CSS -->
<!-- Drapeau France CSS pur -->
<div class="w-6 h-4 flex border">
    <span class="w-2 h-full" style="background-color: #0055A4;"></span>
    <span class="w-2 h-full" style="background-color: #FFFFFF;"></span>
    <span class="w-2 h-full" style="background-color: #EF4135;"></span>
</div>


            </div>

        </div>
    </div>
    <!-- ============== END TOP BAR ============== -->
<body class="bg-gray-50 text-gray-800">
    <header class="bg-black">

        <div class="max-w-6xl mx-auto px-4 py-6 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <!-- Logo simple -->
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                      <img src="{{ asset('images/logo.jpg') }}" alt="Deliv To Home" class="w-14 h-14 object-contain">

                    
                </a>

                <!-- Nav links desktop -->
               <nav class="hidden md:flex items-center gap-6 ml-8 text-sm text-white">
    <a href="{{ route('home') }}" 
       class="transition hover:text-red-500 font-medium">
       Accueil
    </a>

    <a href="{{ route('services') }}" 
       class="transition hover:text-red-500 font-medium">
       Nos services
    </a>

    <a href="{{ route('devis') }}" 
       class="transition hover:text-red-500 font-medium">
       Devis en ligne
    </a>

    <a href="{{ route('blog.index') }}" 
   class="transition hover:text-red-500 font-medium">
   Blog
</a>

</nav>
            </div>
            @if(Auth::check() && Auth::user()->is_admin)
    <a href="{{ route('admin.quote_requests.index') }}"
       class="ml-4 px-4 py-2 bg-red-700 text-white rounded hover:bg-red-800">
       Dashboard
    </a>
@endif


            <a href="{{ route('devis') }}"
   class="hidden md:inline-block px-6 py-3 bg-red-600 text-white font-semibold 
          rounded-lg shadow-md border border-transparent
          hover:bg-white hover:text-red-600 hover:border-red-600 hover:shadow-lg 
          transition duration-200">
    Demander un devis gratuit
</a>

<button id="mobileMenuBtn" class="md:hidden p-2 rounded hover:bg-gray-100 text-white">
    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
    </svg>
</button>

            </div>
        </div>

        <!-- Mobile nav -->
        <div id="mobileMenu" class="hidden md:hidden bg-white border-t">
            <div class="px-4 py-3 space-y-2">
                <a href="{{ route('home') }}" class="block px-4 py-2 rounded hover:bg-white-100"><!-- Drapeau France CSS pur -->
<div class="w-6 h-4 flex border">
    <span class="w-2 h-full" style="background-color: #0055A4;"></span>
    <span class="w-2 h-full" style="background-color: #FFFFFF;"></span>
    <span class="w-2 h-full" style="background-color: #EF4135;"></span>
</div>
<br>
Accueil</a>
                <a href="{{ route('services') }}" class="block px-4 py-2 rounded hover:bg-white-100">Nos services</a>
                <a href="{{ route('devis') }}" class="block px-4 py-2 rounded hover:bg-white-100">Devis en ligne</a>
                <a href="{{ route('blog.index') }}" class="block px-4 py-2 rounded hover:bg-gray-100">Blog</a>

                

                <!-- CTA mobile identique -->
                <a href="{{ route('devis') }}" class="block text-center bg-red-600 text-white font-semibold rounded-lg px-6 py-3 shadow-md hover:bg-red-700 hover:shadow-lg transition duration-200">
                    Demander un devis gratuit
                </a>
            </div>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-4 py-10">
        @yield('content')
    </main>

  

    <script>
        const btn = document.getElementById('mobileMenuBtn');
        const menu = document.getElementById('mobileMenu');
        btn?.addEventListener('click', () => {
            menu.classList.toggle('hidden');
        });
    </script>
     @include('layouts.footer')

    <script src="{{ asset('js/devis-calculator.js') }}"></script>
    <script src="https://www.google.com/recaptcha/api.js?hl=fr" async defer></script>


</body>
</html>
