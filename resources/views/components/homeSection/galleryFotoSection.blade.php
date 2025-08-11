<div class="container mx-auto px-6 py-8">
    {{-- <h1 class="mt-10 text-center font-bold text-5xl">Gallery</h1> --}}
    <div class="text-center mb-12 mt-10">
        <h2 class="text-3xl md:text-5xl font-bold text-gray-900 mb-4">
            Kegiatan
        </h2>
        <div class="w-40 h-1 bg-gradient-to-r from-red-600 to-red-800 mx-auto rounded-full"></div>
    </div>
    <x-point text="Foto" />
    <div class="mt-2 flex justify-between items-end">
        <div class="text-2xl md:text-4xl lg:text-4xl font-bold">Foto Kegiatan</div>
        <a href="{{ route('articlePage') }}" class="hidden lg:flex items-center justify-center w-40 h-14 rounded-md bg-red-600 text-white border-2 hover:bg-white hover:text-red-500 hover:border-red-500 active:scale-95 transition duration-200">
            View All
        </a>
    </div>  
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-6 mt-5">
        @foreach ($galleryFotoHome as $galleryFoto)
            <div
                class="relative group overflow-hidden rounded-lg shadow-lg transition-all duration-300 hover:shadow-2xl">
                <!-- Klik gambar untuk membuka modal -->
                <div onclick="openModal('{{ $galleryFoto->id }}')" class="cursor-pointer">
                    <img src="{{ asset('storage/' . $galleryFoto->gallery_img) }}" alt="{{ $galleryFoto->title }}"
                        class="w-full h-64 object-cover transition-transform duration-300 group-hover:scale-110">
                    <!-- Overlay judul ketika hover -->
                    <div
                        class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-50 flex items-center justify-center transition-all duration-300">
                        <h1
                            class="text-white text-lg font-bold opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            {{ $galleryFoto->title }}
                        </h1>
                    </div>
                </div>
            </div>

            <!-- Modal -->
            <div id="modal-container-{{ $galleryFoto->id }}"
                class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-60 z-50 hidden">
                <div class="modal-box relative max-w-4xl bg-white p-6 rounded-lg shadow-lg">
                    <button class="btn btn-sm btn-circle absolute right-4 top-4"
                        onclick="closeModal('{{ $galleryFoto->id }}')">✕</button>
                    <h2 class="text-xl font-bold text-center">{{ $galleryFoto->title }}</h2>
                    <img src="{{ asset('storage/' . $galleryFoto->gallery_img) }}" alt="{{ $galleryFoto->title }}"
                        class="w-full mt-4 rounded-lg">
                </div>
            </div>
        @endforeach
    </div>
</div>

<!-- JavaScript untuk Modal -->
<script>
    function openModal(id) {
        document.getElementById(`modal-container-${id}`).classList.remove('hidden');
        document.body.style.overflow = 'hidden'; // Hilangkan scrollbar saat modal terbuka
    }

    function closeModal(id) {
        document.getElementById(`modal-container-${id}`).classList.add('hidden');
        document.body.style.overflow = ''; // Kembalikan scrollbar setelah modal tertutup
    }
</script>
