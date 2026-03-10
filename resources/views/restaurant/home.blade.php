@extends('layouts.microsite')

@section('content')

    {{-- --- PREMIUM SIDE NAV (Only for Paid) --- --}}
    @if (true)
        <div x-show="sideMenu" x-cloak class="fixed inset-0 z-[100] flex">
            {{-- Backdrop --}}
            <div @click="sideMenu = false" class="fixed inset-0 bg-black/60 backdrop-blur-sm"></div>

            {{-- Menu Content --}}
            <nav class="relative w-80 bg-white h-full p-8 shadow-2xl flex flex-col justify-between">
                <div>
                    <div class="mb-12">
                        @if ($restaurant->logo)
                            <img src="{{ asset('storage/' . $restaurant->logo) }}" class="h-12 w-auto">
                        @else
                            <span class="text-2xl font-black tracking-tighter uppercase">{{ $restaurant->name }}</span>
                        @endif
                    </div>

                    <ul class="space-y-6 text-xl font-bold">
                        <li><a href="#home" @click="sideMenu = false" class="hover:text-brand transition-colors">Home</a>
                        </li>
                        <li><a href="#menu" @click="sideMenu = false" class="hover:text-brand transition-colors">Menu</a>
                        </li>
                        <li><a href="#gallery" @click="sideMenu = false"
                                class="hover:text-brand transition-colors">Gallery</a></li>
                        <li><a href="#contact" @click="sideMenu = false" class="hover:text-brand transition-colors">Find
                                Us</a></li>
                    </ul>
                </div>

                {{-- Premium Badge / Socials --}}
                <div class="pt-8 border-t border-slate-100 flex gap-4">
                    <a href="{{ $restaurant->instagram_url }}" class="text-slate-400 hover:text-brand">IG</a>
                    <a href="{{ $restaurant->facebook_url }}" class="text-slate-400 hover:text-brand">FB</a>
                </div>
            </nav>
        </div>
    @endif

    {{-- --- HEADER / NAV BAR --- --}}
    <header class="fixed top-0 w-full z-50 transition-all duration-300"
        :class="window.scrollY > 50 ? 'bg-white/90 backdrop-blur shadow-sm py-3' : 'bg-transparent py-6'">
        <div class="max-w-7xl mx-auto px-6 flex justify-between items-center">
            <a href="#" class="text-xl font-black uppercase tracking-tighter"
                :class="window.scrollY > 50 ? 'text-slate-900' : 'text-white'">
                {{ $restaurant->name }}
            </a>

            @if (true)
                <button @click="sideMenu = true" class="p-2 rounded-full bg-white shadow-lg text-slate-900">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
                    </svg>
                </button>
            @endif
        </div>
    </header>

    {{-- --- HERO SECTION --- --}}
    <section id="home" class="relative h-screen flex items-center justify-center overflow-hidden bg-slate-900">
        @if ($restaurant->hero_image)
            <img src="{{ asset('storage/' . $restaurant->hero_image) }}"
                class="absolute inset-0 w-full h-full object-cover opacity-60">
        @endif

        <div class="relative z-10 text-center px-6">
            <h1 class="text-6xl md:text-8xl text-white font-black mb-6">{{ $restaurant->name }}</h1>
            <p class="text-xl text-white/90 max-w-2xl mx-auto mb-10 leading-relaxed font-medium">
                {{ $restaurant->description }}
            </p>
            <a href="#menu"
                class="bg-brand text-white px-10 py-4 rounded-full font-bold text-lg hover:scale-105 transition-transform inline-block">
                Explore Our Menu
            </a>
        </div>
    </section>

    {{-- --- MENU SECTION --- --}}
    <section id="menu" class="py-24 bg-slate-50">
        <div class="max-w-4xl mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-black mb-4">Our Menu</h2>
                <div class="w-20 h-1.5 bg-brand mx-auto rounded-full"></div>
            </div>
            @include('restaurant.menu', ['menu' => $restaurant->menus()
            ->where('is_active', true)
            ->with('categories.items')
            ->first()])
        </div>
    </section>

    {{-- --- PREMIUM: GALLERY SECTION --- --}}
    @if (true)
        <section id="gallery" class="py-24 bg-white">
            <div class="max-w-7xl mx-auto px-6">
                <h2 class="text-4xl font-black mb-12 text-center">In Our Kitchen</h2>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    {{-- Assuming you add a gallery relationship later --}}
                    @foreach (range(1, 4) as $index)
                        <div class="aspect-square bg-slate-100 rounded-2xl overflow-hidden group">
                            <div
                                class="w-full h-full bg-slate-200 animate-pulse group-hover:scale-110 transition-transform">
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- --- CONTACT & FOOTER --- --}}
    <section id="contact" class="py-24 bg-slate-900 text-white">
        <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-16">
            <div>
                <h2 class="text-4xl font-black mb-8">Visit Us</h2>
                <p class="text-slate-400 text-lg mb-8">{{ $restaurant->address }}</p>
                <div class="space-y-4">
                    <p class="flex items-center gap-4">
                        <span class="text-brand font-bold">Phone:</span> {{ $restaurant->phone }}
                    </p>
                    <p class="flex items-center gap-4">
                        <span class="text-brand font-bold">Email:</span> {{ $restaurant->email }}
                    </p>
                </div>
            </div>

            @if ($restaurant->google_maps_link)
                <div class="rounded-3xl overflow-hidden h-64 bg-slate-800 border border-slate-700">
                    <iframe width="100%" height="100%" frameborder="0" style="border:0"
                        src="{{ $restaurant->google_maps_link }}" allowfullscreen>
                    </iframe>
                </div>
            @endif
        </div>

        <div class="text-center mt-24 pt-8 border-t border-slate-800 text-slate-500 text-sm">
            &copy; {{ date('Y') }} {{ $restaurant->name }}. Powered by YourSoftwareName.
        </div>
    </section>

@endsection
