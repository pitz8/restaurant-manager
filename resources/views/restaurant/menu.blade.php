<!DOCTYPE html>
<html lang="en">

<head>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Space+Mono&family=Inter:wght@400;700;900&family=Cormorant+Garamond:ital,wght@0,600;1,600&family=Montserrat:wght@900&family=Outfit:wght@300;800&family=Courier+Prime&display=swap"
        rel="stylesheet">

    <style>
        /* New Premium Theme Definitions */
        .theme-midnight {
            font-family: 'Outfit', sans-serif;
            background: linear-gradient(180deg, #020617 0%, #0f172a 100%);
        }

        .theme-botanical {
            font-family: 'Cormorant Garamond', serif;
            background-color: #f1f5f1;
        }

        .theme-neon {
            font-family: 'Montserrat', sans-serif;
            background-color: #000;
        }

        .theme-bistro {
            font-family: 'Courier Prime', monospace;
            background-color: #fff;
            border: 20px solid #f8f8f8;
        }

        /* Glassmorphism for Neon */
        .neon-card {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
        }
    </style>
</head>

<body
    class="min-h-screen transition-all duration-700 
    @if ($restaurant->theme == 'elegant') theme-elegant text-amber-200 
    @elseif($restaurant->theme == 'retro') theme-retro bg-orange-50 text-stone-900 
    @elseif($restaurant->theme == 'paper') theme-paper text-stone-800 
    @elseif($restaurant->theme == 'midnight') theme-midnight text-slate-100
    @elseif($restaurant->theme == 'botanical') theme-botanical text-green-900
    @elseif($restaurant->theme == 'neon') theme-neon text-fuchsia-500
    @elseif($restaurant->theme == 'bistro') theme-bistro text-red-700
    @else theme-modern bg-white text-slate-900 @endif">

    <div class="max-w-xl mx-auto px-6 py-12">
        <header class="text-center mb-16">
            <h1
                class="text-4xl @if ($restaurant->theme == 'neon') italic tracking-tighter @else font-black uppercase @endif mb-2">
                {{ $restaurant->name }}
            </h1>

            {{-- Theme Specific Accents --}}
            @if ($restaurant->theme == 'botanical')
                <span class="text-green-700 opacity-40">🌿 ━━━ 🌿</span>
            @elseif($restaurant->theme == 'neon')
                <div
                    class="h-1 w-full bg-gradient-to-r from-fuchsia-500 via-cyan-400 to-fuchsia-500 shadow-[0_0_15px_rgba(217,70,239,0.5)]">
                </div>
            @else
                <div class="flex justify-center items-center gap-3 opacity-40">
                    <div class="h-[1px] w-8 bg-current"></div>
                    <span class="text-[10px] tracking-[0.3em] uppercase">Menu</span>
                    <div class="h-[1px] w-8 bg-current"></div>
                </div>
            @endif
        </header>

        {{-- Items Loop --}}
        @foreach ($menu->categories as $category)
            <section class="mb-14">
                <h2
                    class="text-xl font-bold mb-8 @if ($restaurant->theme == 'bistro') border-double border-b-4 border-red-700 @else border-b border-current @endif pb-2 opacity-90 uppercase tracking-widest">
                    {{ $category->name }}
                </h2>

                <div class="space-y-10">
                    @foreach ($category->items as $item)
                        <div
                            class="@if ($restaurant->theme == 'neon') neon-card p-4 rounded-lg shadow-[0_0_10px_rgba(217,70,239,0.2)] @endif transition-transform">
                            <div class="flex justify-between items-baseline gap-2">
                                <h3
                                    class="font-bold text-lg leading-tight uppercase @if ($restaurant->theme == 'midnight') tracking-wide @endif">
                                    {{ $item->name }}</h3>
                                <div
                                    class="flex-grow border-b @if ($restaurant->theme == 'retro') border-dashed @else border-dotted @endif border-current opacity-20 mb-1">
                                </div>
                                <span
                                    class="font-black text-lg @if ($restaurant->theme == 'neon') text-cyan-400 @endif">
                                    ${{ number_format($item->price, 2) }}
                                </span>
                            </div>
                            @if ($item->description)
                                <p
                                    class="text-sm opacity-60 italic mt-1 leading-relaxed @if ($restaurant->theme == 'botanical') text-green-800 @endif">
                                    {{ $item->description }}
                                </p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </section>
        @endforeach
    </div>
</body>

</html>
