@extends('layouts.microsite')

@section('content')
    {{-- --- MENU SECTION --- --}}
    <section id="menu" class="py-24 bg-slate-50">
        <div class="max-w-4xl mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-black mb-4">{{ app()->getLocale() === 'it' ? 'Il Nostro Menu' : 'Our Menu' }}</h2>
                <div class="w-20 h-1.5 bg-brand mx-auto rounded-full"></div>
            </div>

            {{-- Make sure your menu partial is also updated to use accessors --}}
            @include('restaurant.menu', [
                'menu' => $restaurant->menus()->where('is_active', true)->with('categories.items')->first(),
            ])
        </div>
    </section>

    {{-- --- GALLERY --- --}}
    @if ($restaurant->subscription_level > 1)
        <section id="gallery" class="py-24 bg-white">
            {{-- Gallery content... --}}
        </section>
    @endif

    {{-- --- CONTACT & FOOTER --- --}}
    <section id="contact" class="py-24 bg-slate-900 text-white">
        <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-16">
            <div>
                <h2 class="text-4xl font-black mb-8">{{ app()->getLocale() === 'it' ? 'Vieni a Trovarci' : 'Visit Us' }}
                </h2>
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
