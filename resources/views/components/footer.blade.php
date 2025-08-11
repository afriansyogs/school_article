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
                <li><a href="{{ route('homePage') }}" class="hover:text-primary">Home</a></li>
                <li><a href="{{ route('articlePage') }}" class="hover:text-primary">Article</a></li>
                <li><a href="{{ route('visiMisiPage') }}" class="hover:text-primary">Visi Misi</a></li>
                <li><a href="{{ route('contactPage') }}" class="hover:text-primary">Contact</a></li>
                {{-- <li><a href="{{ route() }}" class="hover:text-primary">Profile</a></li> --}}
            </ul>
        </div>

        <!-- Sosial Media -->
        <div>
            <h3 class="text-lg font-semibold text-white">Ikuti Kami</h3>
            <div class="mt-2 flex justify-center md:justify-start space-x-4">
                <a href="#" class="text-gray-400 hover:text-primary text-2xl"><i
                        class="fa-brands fa-facebook"></i></a>
                <a href="#" class="text-gray-400 hover:text-primary text-2xl"><i
                        class="fa-brands fa-twitter"></i></a>
                <a href="#" class="text-gray-400 hover:text-primary text-2xl"><i
                        class="fa-brands fa-instagram"></i></a>
            </div>
        </div>
    </div>

    <!-- Copyright -->
    <div class="text-center text-sm text-gray-500 mt-10 border-t border-gray-700 pt-4">
        &copy; 2024 MyArticle. Semua hak dilindungi.
    </div>
</footer>
