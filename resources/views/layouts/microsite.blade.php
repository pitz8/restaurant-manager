<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- SEO & Meta Tags --}}
    <title>{{ $restaurant->meta_title ?? $restaurant->name . ' | Official Site' }}</title>
    <meta name="description" content="{{ $restaurant->meta_description ?? $restaurant->description }}">
    <meta property="og:title" content="{{ $restaurant->name }}">
    <meta property="og:image" content="{{ asset('storage/' . $restaurant->hero_image) }}">

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&family=Playfair+Display:wght@700;900&display=swap"
        rel="stylesheet">

    {{-- Tailwind & Alpine --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        :root {
            --primary: {{ $restaurant->primary_color ?? '#4f46e5' }};
            --font-heading: {{ ($restaurant->font_family ?? 'sans') === 'serif' ? "'Playfair Display', serif" : "'Inter', sans-serif" }};
            --font-body: 'Inter', sans-serif;
        }

        h1,
        h2,
        h3,
        .font-heading {
            font-family: var(--font-heading);
        }

        body {
            font-family: var(--font-body);
        }

        .bg-brand {
            background-color: var(--primary);
        }

        .text-brand {
            color: var(--primary);
        }

        .border-brand {
            border-color: var(--primary);
        }
    </style>

    {{-- JSON-LD Local Business SEO --}}

</head>

<body class="bg-white text-slate-900 antialiased" x-data="{ sideMenu: false }">
    @yield('content')
</body>

</html>
