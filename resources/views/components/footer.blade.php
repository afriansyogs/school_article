<footer class="bg-gray-900 text-gray-300 py-10">
    <div class="container mx-auto px-6 grid grid-cols-1 md:grid-cols-3 gap-8 text-center md:text-left">
        <!-- Brand / Logo -->
        <div class="lg:pe-1">
            <h2 class="text-2xl font-bold text-white">SMAPMedia.</h2>
            <p class="mt-2 text-sm">Temukan beragam artikel informatif, liputan kegiatan sekolah, dan wawasan mendalam tentang SMAN 4 Semarang di SMAPMedia.</p>
        </div>

        <!-- Navigasi -->
        <div>
            <h3 class="text-lg font-semibold text-white">Navigasi</h3>
            <ul class="mt-2 space-y-2">
                <li><a href="{{ route('homePage') }}" class="hover:text-gray-400">Home</a></li>
                <li><a href="{{ route('articlePage') }}" class="hover:text-gray-400">Article</a></li>
                <li><a href="{{ route('visiMisiPage') }}" class="hover:text-gray-400">Visi Misi</a></li>
                <li><a href="{{ route('contactPage') }}" class="hover:text-gray-400">Contact</a></li>
            </ul>
        </div>

        <!-- Sosial Media -->
        <div>
            <h3 class="text-lg font-semibold text-white">Ikuti Kami</h3>
            <div class="mt-2 flex justify-center md:justify-start space-x-4">
                @foreach ($sosmedData as $sosmed)
                    <a href={{ $sosmed['link'] }} class="text-2xl text-gray-400 hover:text-gray-500">
                        <i class="{{ $sosmed['icon'] }}"></i>
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Copyright -->
    <div class="text-center text-sm text-gray-500 mt-10 border-t border-gray-700 pt-4">
        &copy; 2024 SMAPMedia.
    </div>
</footer>
