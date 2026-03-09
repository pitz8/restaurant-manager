@extends('layouts.app')

@section('content')
    <div class="text-center">
        @if ($restaurant->logo)
            <img src="{{ $restaurant->logo }}" alt="{{ $restaurant->name }}"
                class="w-32 h-32 mx-auto rounded-full shadow-md mb-4">
        @endif

        <h1 class="text-3xl font-bold">{{ $restaurant->name }}</h1>
        <p class="text-gray-600 mt-2">{{ $restaurant->description }}</p>

        <div class="mt-8 space-y-4">
            <a href="{{ url('/r/' . $restaurant->slug . '/menu') }}"
                class="block w-full bg-orange-500 hover:bg-orange-600 text-white font-bold py-4 rounded-xl shadow-lg transition">
                View Digital Menu
            </a>
        </div>

        <div class="mt-10 pt-8 border-t border-gray-200 text-left space-y-3">
            <h3 class="font-semibold text-lg">Contact & Location</h3>
            <p class="text-sm">📍 {{ $restaurant->address }}</p>
            <p class="text-sm">📞 <a href="tel:{{ $restaurant->phone }}" class="text-blue-600">{{ $restaurant->phone }}</a>
            </p>
            <p class="text-sm">✉️ {{ $restaurant->email }}</p>
            @if ($restaurant->google_maps_link)
                <a href="{{ $restaurant->google_maps_link }}" target="_blank" class="text-sm text-blue-500 underline">Open
                    in Google Maps</a>
            @endif
        </div>
    </div>
@endsection
