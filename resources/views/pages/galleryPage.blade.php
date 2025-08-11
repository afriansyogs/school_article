@extends('layout.layoutUser')
@section('content')
    <div class="container mx-auto p-4 min-h-screen">
        {{-- <h1 class="text-3xl font-bold text-center mb-6 mt-20">Gallery</h1> --}}
        <div class="text-center mb-12 mt-14">
            <h2 class="text-3xl md:text-5xl font-bold text-gray-900 mb-4">
                Album
            </h2>
            <div class="w-40 h-1 bg-gradient-to-r from-red-600 to-red-800 mx-auto rounded-full"></div>
        </div>
        @if ($gallery_items->isNotEmpty())
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @forelse($gallery_items as $item)
                    @if ($item->gallery_category == 'Foto')
                    <div
                    class="relative group overflow-hidden rounded-lg shadow-lg transition-all duration-300 hover:shadow-2xl">
                    <!-- Klik gambar untuk membuka modal -->
                    <div onclick="openModal('{{ $item->id }}')" class="cursor-pointer">
                        <img src="{{ asset('storage/' . $item->gallery_img) }}" alt="{{ $item->title }}"
                            class="w-full h-64 object-cover transition-transform duration-300 group-hover:scale-110">
                        <!-- Overlay judul ketika hover -->
                        <div
                            class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-50 flex items-center justify-center transition-all duration-300">
                            <h1
                                class="text-white text-lg font-bold opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                {{ $item->title }}
                            </h1>
                        </div>
                    </div>
                    <h1 class="text-center mt-2 text-lg font-bold">{{ $item->title }}</h1>
                </div>
                <!-- Modal -->
                <div id="modal-container-{{ $item->id }}"
                    class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-60 z-50 hidden">
                    <div class="modal-box relative max-w-4xl bg-white p-6 rounded-lg shadow-lg">
                        <button class="btn btn-sm btn-circle absolute right-4 top-4"
                            onclick="closeModal('{{ $item->id }}')">✕</button>
                        <h2 class="text-xl font-bold text-center">{{ $item->title }}</h2>
                        <img src="{{ asset('storage/' . $item->gallery_img) }}" alt="{{ $item->title }}"
                            class="w-full mt-4 rounded-lg">
                    </div>
                </div>
                    @elseif($item->gallery_category == 'Vidio')
                        @php
                        // Mengubah format URL menjadi embed
                        $embedLink = str_replace('youtu.be/', 'www.youtube.com/embed/', $item->link);
                        @endphp
                        <div
                            class="relative group overflow-hidden rounded-lg shadow-lg transition-all duration-300 hover:shadow-2xl">
                            <div class="w-full h-72">
                                <iframe class="w-full h-full rounded-lg" src="{{ $embedLink }}" title="YouTube video player"
                                    frameborder="0"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                    referrerpolicy="strict-origin-when-cross-origin" allowfullscreen>
                                </iframe>
                            </div>
                        </div>
                    @endif
                @empty
                    <p class="text-center text-gray-500 col-span-full">Tidak ada gallery tersedia.</p>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="mt-6 flex justify-center">
                {{ $gallery_items->appends(['gallery_category' => request('gallery_category')])->links() }}
            </div>
        @endif
    </div>
@endsection


