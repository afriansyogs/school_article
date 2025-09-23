@extends('layout.layoutUser')
@section('content')
    <div class="w-full  px-8 py-12 mt-20">
        <div class="mx-auto">
            <h1 class="text-4xl font-bold text-gray-900 text-center">Visi & Misi Sekolah</h1>
            <p class="mt-3 text-lg text-gray-600 text-center">Menjadi sekolah unggulan yang berlandaskan nilai-nilai
                pendidikan berkualitas.</p>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-10 items-center">
                <div>
                    <!-- Visi -->
                    <div class="mt-6 bg-gray-100 p-6 rounded-lg shadow-md">
                        <h2 class="text-2xl font-semibold text-gray-800">Visi</h2>
                        <p class="mt-3 text-gray-700 leading-relaxed">
                            Menjadi lembaga pendidikan yang mencetak generasi unggul, berakhlak mulia, dan berprestasi dalam
                            bidang akademik maupun non-akademik.
                        </p>
                    </div>
                    <!-- Misi -->
                    <div class="mt-6 bg-white p-6 rounded-lg shadow-md">
                        <h2 class="text-2xl font-semibold text-gray-800">Misi</h2>
                        <ul class="mt-3 space-y-3 list-disc list-inside text-gray-700">
                            <li>Menyediakan lingkungan belajar yang nyaman dan kondusif.</li>
                            <li>Mengembangkan kurikulum yang inovatif dan sesuai dengan perkembangan zaman.</li>
                            <li>Mengutamakan pendidikan karakter dan nilai-nilai moral.</li>
                            <li>Meningkatkan kompetensi tenaga pendidik melalui pelatihan berkala.</li>
                            <li>Menjalin kerjasama dengan orang tua dan masyarakat dalam mendukung pendidikan siswa.</li>
                        </ul>
                    </div>
                </div>
                <div class="flex justify-center">
                    <img src="{{ asset('assets/img/smapediaPict2.jpg') }}" alt="Sekolah"
                        class="w-full md:w-[80%] rounded-lg shadow-lg">
                </div>
            </div>
        </div>
    </div>
@endsection