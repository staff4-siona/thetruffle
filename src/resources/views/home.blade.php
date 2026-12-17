@extends('layouts.app')

@section('content')

    {{-- Hero Section --}}
    <section id="home" class="relative min-h-[500px] flex items-center bg-center bg-cover bg-no-repeat mt-[15px] md:mt-0 mb-0 md:mb-[30px]">
        <div class="absolute inset-0 bg-center bg-cover bg-no-repeat hidden md:block"
             style="background-image: url('{{ asset('storage/images/topimg.jpg') }}');"></div>
        <div class="absolute inset-0 bg-center bg-cover bg-no-repeat md:hidden"
             style="background-image: url('{{ asset('storage/images/topimgmob.jpg') }}');"></div>

        <div class="relative z-10 w-full max-w-[1260px] mx-auto px-[10px] md:pl-[200px] py-12">
            <div class="truffle-card p-[25px] md:p-[50px] w-[95%] md:w-auto md:max-w-xl">
                <h1 class="text-[22px] md:text-[40px] font-bold uppercase leading-tight text-[#0A303A]">
                    New culture of ice cream.
                </h1>
            </div>
        </div>
    </section>

    {{-- Flavors Showcase --}}
    @foreach ($flavors as $flavor)
        <section @if ($flavor['id']) id="{{ $flavor['id'] }}" @endif
                 class="relative min-h-[500px] md:min-h-[600px] flex items-center bg-center bg-cover bg-no-repeat {{ $loop->first ? 'mt-0 mb-0' : 'mt-[30px] mb-[30px]' }}"
                 style="background-image: url('{{ asset($flavor['image']) }}');">
            <div class="w-full max-w-[1260px] mx-auto px-4 sm:px-8 flex {{ $flavor['align'] === 'right' ? 'justify-end' : 'justify-start' }}">
                <div class="truffle-card p-[15px] md:p-[50px] w-[95%] md:w-auto md:max-w-lg">
                    <h2 class="text-[22px] md:text-[50px] font-bold uppercase leading-none text-[#0A303A]">
                        {{ $flavor['title'] }}
                    </h2>
                    <p class="mt-3 text-[20px] md:text-[26px] font-bold text-[#007564]">
                        {{ $flavor['subtitle'] }}
                    </p>
                    <div class="mt-6">
                        <a href="{{ $flavor['href'] }}"
                           class="truffle-btn-outline inline-flex items-center justify-center p-[20px] min-w-[68px] min-h-[68px] text-base font-bold uppercase tracking-wide">
                            {{ $flavor['cta'] }}
                        </a>
                    </div>
                </div>
            </div>
        </section>
    @endforeach

    {{-- Quote Carousel --}}
    <section class="relative h-[500px] overflow-hidden mt-[30px] mb-[30px]">
        @foreach ($quotes as $index => $quote)
            <div data-quote-slide
                 class="absolute inset-0 flex items-center justify-center bg-center bg-cover transition-opacity duration-700 {{ $index === 0 ? 'opacity-100 z-10' : 'opacity-0 z-0' }}"
                 style="background-color: {{ $quote['color'] }}; background-image: url('{{ asset($quote['image']) }}');">
                <div class="relative z-10 max-w-full md:max-w-[80%] mx-auto px-6 text-center">
                    <blockquote class="inline-block bg-white p-[15px] text-[26px] md:text-[43px] font-bold uppercase leading-tight text-[#333333]">
                        {{ $quote['text'] }}
                    </blockquote>
                </div>
            </div>
        @endforeach

        {{-- Carousel Controls --}}
        <button id="quote-prev" type="button" aria-label="Previous quote"
                class="absolute left-4 top-1/2 -translate-y-1/2 z-20 w-10 h-10 rounded-full bg-black/30 hover:bg-black/60 text-white flex items-center justify-center transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>
        </button>
        <button id="quote-next" type="button" aria-label="Next quote"
                class="absolute right-4 top-1/2 -translate-y-1/2 z-20 w-10 h-10 rounded-full bg-black/30 hover:bg-black/60 text-white flex items-center justify-center transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
            </svg>
        </button>

        {{-- Carousel Dots --}}
        <div class="absolute bottom-5 left-1/2 -translate-x-1/2 z-20 flex items-center gap-2.5">
            @foreach ($quotes as $index => $quote)
                <button type="button" data-quote-dot aria-label="Slide {{ $index + 1 }}"
                        class="w-2.5 h-2.5 rounded-full transition-colors {{ $index === 0 ? 'bg-white' : 'bg-white/40' }}"></button>
            @endforeach
        </div>
    </section>

    {{-- Gallery Section --}}
    <section id="gallery" class="mt-[30px] py-12 px-4 sm:px-6 lg:px-8 max-w-[1260px] mx-auto">
        <h2 class="text-3xl md:text-[45px] font-bold uppercase text-center text-[#0A303A] mb-10">
            Gallery
        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach ($gallery as $index => $item)
                <a href="{{ asset($item['src']) }}"
                   data-lightbox-index="{{ $index }}"
                   class="group relative block overflow-hidden aspect-[2/3] bg-neutral-100">
                    <img src="{{ asset($item['thumb']) }}"
                         alt="{{ $item['alt'] }}"
                         loading="lazy"
                         class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                    <div class="absolute inset-0 bg-black/0 group-hover:bg-black/50 transition-colors duration-300 flex items-center justify-center">
                        <svg class="w-10 h-10 text-white opacity-0 group-hover:opacity-100 transition-opacity duration-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z"/>
                        </svg>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    {{-- About Us Section --}}
    <section id="about" class="relative min-h-[500px] flex items-center bg-center bg-cover bg-no-repeat mt-[30px] p-4 md:p-[50px]"
             style="background-image: url('{{ asset('storage/images/long5.jpg') }}');">
        <div class="w-full max-w-[1260px] mx-auto">
            <div class="truffle-card p-[15px] md:p-[50px] w-full md:w-[55%]">
                <h2 class="text-[30px] md:text-[45px] font-bold uppercase text-[#0A303A]">
                    About Us.
                </h2>
                <p class="mt-4 text-[18px] font-medium leading-relaxed text-[#007564] text-justify">
                    An astounding dessert experience with a quirky story. Created by its founders to revolutionize the ice cream market, we started our journey with the unique aim of creating a culture and setting a space for the true ice cream lovers in town.
                </p>
            </div>
        </div>
    </section>

    <section class="relative mt-[30px] bg-center bg-cover bg-no-repeat p-4 md:p-[50px]"
             style="background-image: url('{{ asset('storage/images/long4.jpg') }}');">
        <div class="w-full max-w-[1260px] mx-auto flex justify-end">
            <div class="truffle-card p-[15px] md:p-[50px] w-full md:w-[55%]">
                <p class="text-[18px] font-medium leading-relaxed text-[#007564] text-justify">
                    We&rsquo;ve curated a distinctive set of flavours, making us among the first of its kind in India. We, at Truffle ice creams were able to capitalise on the trend upon opening our first outlet in Mangalore, Karnataka on September 13th, 2021 with our hand crafted ice creams. Our signature ice cream stuffed in between a warm, freshly baked beignet, is a must try. At truffle, we are proud to have a strong and consistent brand identity, hence spreading a sense of culture, lifestyle and belonging in the age of social media which has allowed us to break through from the old-fashion ice cream parlours and develop as a formidable and revolutionary business above and beyond the norms and trends.
                </p>
            </div>
        </div>
    </section>

    {{-- Google Map Section --}}
    <section class="mt-[30px] w-full">
        <div class="w-full h-[380px] md:h-[450px]">
            <iframe
                title="Truffle Ice Cream Mangalore Location"
                src="https://maps.google.com/maps?q=burger%20lounge%20mangalore&t=m&z=15&output=embed&iwloc=near"
                class="w-full h-full border-0"
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </section>

    {{-- Franchise Inquiry Section --}}
    <section id="dealer" class="mt-[30px] bg-[#C5C5C5] pt-12 pb-[50px] px-4 sm:px-8">
        <div class="max-w-3xl mx-auto">
            <h2 class="text-3xl md:text-[45px] font-bold uppercase text-center text-[#0A303A] mb-8">
                Become A franchise owner
            </h2>

            @if (session('franchise_success'))
                <div class="mb-6 p-4 bg-[#007564] text-white rounded-sm font-medium text-center">
                    {{ session('franchise_success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-600 text-white rounded-sm text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('franchise.submit') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="franchise-name" class="block text-sm font-semibold text-[#333333] mb-1">Name</label>
                    <input id="franchise-name" type="text" name="name" value="{{ old('name') }}" placeholder="Name"
                           class="w-full px-4 py-3 bg-white text-[#333333] border border-neutral-300 focus:outline-none focus:border-[#007564]">
                </div>

                <div>
                    <label for="franchise-email" class="block text-sm font-semibold text-[#333333] mb-1">
                        Email <span class="text-red-600">*</span>
                    </label>
                    <input id="franchise-email" type="email" name="email" value="{{ old('email') }}" placeholder="Email" required
                           class="w-full px-4 py-3 bg-white text-[#333333] border border-neutral-300 focus:outline-none focus:border-[#007564]">
                </div>

                <div>
                    <label for="franchise-message" class="block text-sm font-semibold text-[#333333] mb-1">Message</label>
                    <textarea id="franchise-message" name="message" rows="4" placeholder="Message"
                              class="w-full px-4 py-3 bg-white text-[#333333] border border-neutral-300 focus:outline-none focus:border-[#007564]">{{ old('message') }}</textarea>
                </div>

                <div>
                    @if (config('services.recaptcha.site_key'))
                        <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.site_key') }}"></div>
                        <script src="https://www.google.com/recaptcha/api.js" async defer></script>
                    @else
                        <div class="p-3 bg-amber-100 border border-amber-400 text-amber-900 text-sm rounded-sm">
                            Google reCAPTCHA is not configured yet. Set <code>RECAPTCHA_SITE_KEY</code> and <code>RECAPTCHA_SECRET_KEY</code> in <code>.env</code>.
                        </div>
                    @endif
                </div>

                <div>
                    <button type="submit"
                            class="w-full sm:w-auto px-8 py-3 bg-[#E74C25] hover:bg-[#0A303A] text-white font-semibold uppercase tracking-wide transition-colors cursor-pointer">
                        Send
                    </button>
                </div>
            </form>
        </div>
    </section>

    {{-- Gallery Lightbox Modal --}}
    <div id="gallery-lightbox" class="hidden fixed inset-0 z-50 bg-black/90 flex items-center justify-center p-4">
        <button id="lightbox-close" type="button" aria-label="Close lightbox"
                class="absolute top-4 right-5 text-white/80 hover:text-white text-4xl leading-none">&times;</button>
        <button id="lightbox-prev" type="button" aria-label="Previous image"
                class="absolute left-4 top-1/2 -translate-y-1/2 text-white/80 hover:text-white p-2">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>
        </button>
        <img id="lightbox-img" src="" alt="" class="max-h-[85vh] max-w-[90vw] object-contain">
        <button id="lightbox-next" type="button" aria-label="Next image"
                class="absolute right-4 top-1/2 -translate-y-1/2 text-white/80 hover:text-white p-2">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
            </svg>
        </button>
    </div>

@endsection
