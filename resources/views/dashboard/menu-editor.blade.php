@extends('layouts.app')

@section('content')
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>

    <div class="max-w-5xl mx-auto px-4 py-8" x-data="menuEditor()">

        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-2xl font-black text-gray-900 uppercase tracking-tight">Menu Editor</h1>
                <p class="text-xs text-indigo-600 font-bold uppercase tracking-widest">⇅ Drag categories to reorder</p>
            </div>
            <button @click="showCatModal = true"
                class="bg-black text-white px-6 py-2 rounded-full font-bold text-xs tracking-widest hover:bg-gray-800 transition shadow-lg">
                + NEW CATEGORY
            </button>
        </div>

        <div id="category-list" class="space-y-6">
            @foreach ($menu->categories()->orderBy('position')->get() as $category)
                <div class="category-item bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm hover:border-indigo-300 transition-colors"
                    data-id="{{ $category->id }}">

                    <div class="px-6 py-4 bg-gray-50 border-b flex justify-between items-center cursor-move">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8h16M4 16h16">
                                </path>
                            </svg>
                            <h3 class="font-bold text-gray-800 text-lg uppercase tracking-tighter">{{ $category->name }}
                            </h3>
                        </div>
                        <button @click="showItemModal = true; activeCatId = {{ $category->id }}"
                            class="text-xs font-black text-indigo-600 hover:text-indigo-800 uppercase bg-indigo-50 px-3 py-1 rounded-full">
                            + Add Item
                        </button>
                    </div>

                    <div class="divide-y divide-gray-100">
                        @forelse($category->items as $item)
                            <div class="px-6 py-4 flex justify-between items-center">
                                <div class="flex-1">
                                    <h4 class="font-bold text-gray-900 text-sm">{{ $item->name }}</h4>
                                    <p class="text-xs text-gray-500 truncate max-w-xs">{{ $item->description }}</p>
                                </div>
                                <span
                                    class="font-mono font-bold text-gray-700 text-sm">${{ number_format($item->price, 2) }}</span>
                            </div>
                        @empty
                            <div class="p-6 text-center text-gray-400 text-sm italic">Empty category.</div>
                        @endforelse
                    </div>
                </div>
            @endforeach
        </div>

    </div>

    <script>
        function menuEditor() {
            return {
                showCatModal: false,
                showItemModal: false,
                activeCatId: null,

                init() {
                    const el = document.getElementById('category-list');
                    Sortable.create(el, {
                        animation: 150,
                        handle: '.cursor-move', // Restrict dragging to the header
                        ghostClass: 'bg-indigo-50',
                        onEnd: () => {
                            let ids = Array.from(el.querySelectorAll('.category-item')).map(item => item.dataset
                                .id);
                            this.updateOrder(ids);
                        }
                    });
                },

                updateOrder(ids) {
                    fetch("{{ route('categories.reorder') }}", {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({
                                ids: ids
                            })
                        })
                        .then(res => res.json())
                        .then(data => console.log('Order saved'))
                        .catch(err => alert('Failed to save order'));
                }
            }
        }
    </script>
@endsection
