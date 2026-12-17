<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Truffle Ice Cream – New Culture Of Ice Cream.')</title>
    <link rel="icon" href="{{ asset('storage/images/logo150-150x150.png') }}" sizes="32x32">
    <link rel="apple-touch-icon" href="{{ asset('storage/images/logo150.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Catamaran:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-[#333333] text-[#333333]">

    {{-- Preloader --}}
    <div id="truffle-preloader" class="fixed inset-0 z-50 flex items-center justify-center bg-white transition-opacity duration-300">
        <img src="{{ asset('storage/images/loader-ring.gif') }}" alt="Loading..." class="w-16 h-16">
    </div>

    {{-- Header --}}
    <header id="masthead" class="bg-[#333333] text-white relative z-40">
        {{-- Top Row: Hamburger | Logo | Search --}}
        <section class="w-full bg-[#333333]">
            <div class="max-w-[1260px] mx-auto px-4 flex items-center">
                {{-- Left Column (16.6% desktop, 25% mobile): Hamburger Toggle --}}
                <div class="w-1/4 md:w-1/6 flex items-center justify-center relative">
                    <button id="mobile-menu-toggle" type="button" aria-label="Menu" aria-expanded="false"
                            class="p-2 text-white hover:opacity-80 focus:outline-none cursor-pointer">
                        <svg class="w-[35px] h-[35px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>

                    {{-- Dropdown Menu (300px wide, #333333, white dividers) --}}
                    <nav id="mobile-menu" class="hidden absolute left-0 top-[40px] w-[300px] bg-[#333333] shadow-xl z-50">
                        <ul class="flex flex-col text-sm font-medium">
                            <li class="border-b border-white">
                                <a href="#home" class="block px-5 py-3 text-white hover:bg-white/10">Home</a>
                            </li>
                            <li class="border-b border-white">
                                <a href="#about" class="block px-5 py-3 text-white hover:bg-white/10">About Us</a>
                            </li>
                            <li class="border-b border-white">
                                <a href="#flavor" class="block px-5 py-3 text-white hover:bg-white/10">Our Flavors</a>
                            </li>
                            <li class="border-b border-white">
                                <a href="#gallery" class="block px-5 py-3 text-white hover:bg-white/10">Photo Gallery</a>
                            </li>
                            <li>
                                <a href="#dealer" class="block px-5 py-3 text-white hover:bg-white/10">Franchise</a>
                            </li>
                        </ul>
                    </nav>
                </div>

                {{-- Center Column (66.6% desktop, 50% mobile): Centered Logo --}}
                <div class="w-1/2 md:w-2/3 flex items-center justify-center py-2">
                    <a href="#home" class="inline-block" title="Truffle Ice Cream">
                        <img src="{{ asset('storage/images/logo.png') }}" alt="Truffle Ice Cream" width="171" height="98" class="h-auto w-[140px] md:w-[171px]">
                    </a>
                </div>

                {{-- Right Column (16.6% desktop, 25% mobile): Search Icon --}}
                <div class="w-1/4 md:w-1/6 flex items-center justify-center">
                    <button id="search-toggle" type="button" aria-label="Search"
                            class="w-[50px] h-[50px] flex items-center justify-center text-white hover:opacity-80 focus:outline-none cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z"/>
                        </svg>
                    </button>
                </div>
            </div>
        </section>

        {{-- Second Row: Centered Horizontal Nav Menu with White Vertical Dividers --}}
        <section class="w-full bg-[#333333]">
            <div class="max-w-[1260px] mx-auto px-4">
                <nav aria-label="Main Navigation">
                    <ul class="flex flex-wrap items-center justify-center py-2.5 text-[15px] md:text-base">
                        <li class="flex items-center">
                            <a href="#home" class="truffle-nav-link mx-3 md:mx-[27.5px]">Home</a>
                        </li>
                        <li class="h-4 w-px bg-white"></li>
                        <li class="flex items-center">
                            <a href="#about" class="truffle-nav-link mx-3 md:mx-[27.5px]">About Us</a>
                        </li>
                        <li class="h-4 w-px bg-white"></li>
                        <li class="flex items-center">
                            <a href="#flavor" class="truffle-nav-link mx-3 md:mx-[27.5px]">Menu</a>
                        </li>
                        <li class="h-4 w-px bg-white"></li>
                        <li class="flex items-center">
                            <a href="#gallery" class="truffle-nav-link mx-3 md:mx-[27.5px]">Gallery</a>
                        </li>
                        <li class="h-4 w-px bg-white"></li>
                        <li class="flex items-center">
                            <a href="#dealer" class="truffle-nav-link mx-3 md:mx-[27.5px]">Franchise</a>
                        </li>
                    </ul>
                </nav>
            </div>
        </section>
    </header>

    {{-- Full-Screen Search Overlay --}}
    <div id="search-overlay" class="hidden fixed inset-0 z-50 bg-black/85 flex items-center justify-center p-4">
        <button id="search-close" type="button" aria-label="Close this search box."
                class="absolute top-6 right-8 text-white/80 hover:text-white text-4xl leading-none cursor-pointer">&times;</button>
        <form action="#flavor" method="GET" class="w-full max-w-xl">
            <input id="search-input" type="search" name="s" placeholder="Search..."
                   class="w-full px-5 py-4 bg-white text-[#333333] text-lg rounded-[3px] focus:outline-none">
        </form>
    </div>

    {{-- Main Content --}}
    <main>
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer id="colophon" class="bg-[#333333] text-white pt-10 pb-6 px-6 md:px-8">
        <div class="max-w-[1260px] mx-auto">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-8 pb-8 border-b border-white/15 items-start">
                {{-- Column 1: Quick Links (right-aligned) --}}
                <div class="text-left lg:text-right">
                    <ul class="space-y-2 text-base">
                        <li><a href="#home" class="text-white hover:text-[#FDFD37] transition-colors">Home</a></li>
                        <li><a href="#about" class="text-white hover:text-[#FDFD37] transition-colors">About Us</a></li>
                        <li><a href="#flavor" class="text-white hover:text-[#FDFD37] transition-colors">Our Flavors</a></li>
                        <li><a href="#gallery" class="text-white hover:text-[#FDFD37] transition-colors">Photo Gallery</a></li>
                        <li><a href="#dealer" class="text-white hover:text-[#FDFD37] transition-colors">Franchise</a></li>
                    </ul>
                </div>

                {{-- Column 2: Spacer --}}
                <div class="hidden lg:block"></div>

                {{-- Column 3: Centered Logo --}}
                <div class="flex flex-col items-center justify-center">
                    <a href="#home">
                        <img src="{{ asset('storage/images/logo150.png') }}" alt="Truffle Ice Cream" class="w-36 h-auto">
                    </a>
                </div>

                {{-- Column 4: Address & Phone --}}
                <div class="space-y-3 text-base leading-relaxed">
                    <p class="text-white">
                        Ground Floor,<br>
                        Divya Enclave, Tilak Nagar,<br>
                        Boloor, Kodailbail,<br>
                        Mangaluru, Karnataka – 575003
                    </p>
                    <p class="text-white">
                        Phone: <a href="tel:+919591984114" class="text-white hover:text-[#FDFD37] transition-colors">+91 9591984114</a>
                    </p>
                </div>

                {{-- Column 5: CTA & Social Icons --}}
                <div class="flex flex-col items-start lg:items-end space-y-5">
                    <a href="#dealer"
                       class="inline-block bg-[#E74C25] hover:bg-[#0a303a] text-white text-sm font-medium px-5 py-2.5 transition-colors">
                        Become A Franchise Owner
                    </a>
                    <div class="flex items-center gap-3">
                        <a href="https://www.facebook.com/" target="_blank" rel="noopener noreferrer" aria-label="Facebook"
                           class="w-10 h-10 flex items-center justify-center rounded-full bg-white/0 hover:bg-[#8F8F8F] text-white transition-colors">
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M22 12a10 10 0 10-11.56 9.88v-6.99H7.9V12h2.54V9.8c0-2.51 1.49-3.89 3.78-3.89 1.09 0 2.24.2 2.24.2v2.46h-1.26c-1.24 0-1.63.77-1.63 1.56V12h2.78l-.44 2.89h-2.34v6.99A10 10 0 0022 12z"/></svg>
                        </a>
                        <a href="https://www.youtube.com/" target="_blank" rel="noopener noreferrer" aria-label="Youtube"
                           class="w-10 h-10 flex items-center justify-center rounded-full bg-white/0 hover:bg-[#8F8F8F] text-white transition-colors">
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M23.5 6.2a3.01 3.01 0 00-2.12-2.13C19.5 3.5 12 3.5 12 3.5s-7.5 0-9.38.57A3.01 3.01 0 00.5 6.2 31.4 31.4 0 000 12a31.4 31.4 0 00.5 5.8 3.01 3.01 0 002.12 2.13C4.5 20.5 12 20.5 12 20.5s7.5 0 9.38-.57a3.01 3.01 0 002.12-2.13A31.4 31.4 0 0024 12a31.4 31.4 0 00-.5-5.8zM9.6 15.6V8.4l6.3 3.6-6.3 3.6z"/></svg>
                        </a>
                        <a href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer" aria-label="Instagram"
                           class="w-10 h-10 flex items-center justify-center rounded-full bg-white/0 hover:bg-[#8F8F8F] text-white transition-colors">
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M12 2.2c3.2 0 3.58.01 4.85.07 1.17.05 1.8.25 2.22.41.56.22.96.48 1.38.9.42.42.68.82.9 1.38.16.42.36 1.05.41 2.22.06 1.27.07 1.65.07 4.85s-.01 3.58-.07 4.85c-.05 1.17-.25 1.8-.41 2.22a3.7 3.7 0 01-.9 1.38 3.7 3.7 0 01-1.38.9c-.42.16-1.05.36-2.22.41-1.27.06-1.65.07-4.85.07s-3.58-.01-4.85-.07c-1.17-.05-1.8-.25-2.22-.41a3.7 3.7 0 01-1.38-.9 3.7 3.7 0 01-.9-1.38c-.16-.42-.36-1.05-.41-2.22C2.21 15.58 2.2 15.2 2.2 12s.01-3.58.07-4.85c.05-1.17.25-1.8.41-2.22.22-.56.48-.96.9-1.38a3.7 3.7 0 011.38-.9c.42-.16 1.05-.36 2.22-.41C8.42 2.21 8.8 2.2 12 2.2zm0-2.2C8.74 0 8.33.01 7.05.07 5.78.13 4.9.33 4.14.63a5.9 5.9 0 00-2.13 1.38A5.9 5.9 0 00.63 4.14C.33 4.9.13 5.78.07 7.05.01 8.33 0 8.74 0 12s.01 3.67.07 4.95c.06 1.27.26 2.15.56 2.91a5.9 5.9 0 001.38 2.13 5.9 5.9 0 002.13 1.38c.76.3 1.64.5 2.91.56C8.33 23.99 8.74 24 12 24s3.67-.01 4.95-.07c1.27-.06 2.15-.26 2.91-.56a5.9 5.9 0 002.13-1.38 5.9 5.9 0 001.38-2.13c.3-.76.5-1.64.56-2.91.06-1.28.07-1.69.07-4.95s-.01-3.67-.07-4.95c-.06-1.27-.26-2.15-.56-2.91a5.9 5.9 0 00-1.38-2.13A5.9 5.9 0 0019.86.63c-.76-.3-1.64-.5-2.91-.56C15.67.01 15.26 0 12 0zm0 5.84A6.16 6.16 0 1018.16 12 6.16 6.16 0 0012 5.84zm0 10.16A4 4 0 1116 12a4 4 0 01-4 4zm6.41-11.85a1.44 1.44 0 101.44 1.44 1.44 1.44 0 00-1.44-1.44z"/></svg>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Bottom Copyright --}}
            <div class="pt-5 flex flex-col sm:flex-row items-center justify-between gap-2 text-sm text-white/90">
                <p>
                    &copy; Copyrights {{ date('Y') }}
                    <a href="{{ route('home') }}" class="text-white hover:text-[#FDFD37] transition-colors">thetruffle.in</a>
                    || All Rights Reserved
                </p>
                <p>
                    Powered By :
                    <a href="https://sionasolutions.com/" target="_blank" rel="noopener noreferrer" class="text-white hover:text-[#FDFD37] transition-colors">Siona Solutions</a>
                </p>
            </div>
        </div>
    </footer>

</body>
</html>
