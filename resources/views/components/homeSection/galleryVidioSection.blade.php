<div class="container mx-auto px-6  py-8">
    <x-point text="Vidio" />
    <div class="mt-2 flex justify-between items-end">
        <div class="text-2xl md:text-4xl lg:text-4xl font-bold">Vidio Album</div>
        <a href="{{ route('articlePage') }}" class="hidden lg:flex items-center justify-center w-40 h-14 rounded-md bg-red-600 text-white border-2 hover:bg-white hover:text-red-500 hover:border-red-500 active:scale-95 transition duration-200">
            View All
        </a>
    </div>  
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 mt-5">
        @foreach ($galleryVidioHome as $galleryVidio)
            @php
                // Mengubah format URL menjadi embed yt
                $embedLink = str_replace('youtu.be/', 'www.youtube.com/embed/', $galleryVidio->link);
            @endphp
            <div
                class="relative group overflow-hidden rounded-lg  transition-all duration-300 ">
                <div class="w-full h-72">
                    <iframe class="w-full h-full rounded-lg" src="{{ $embedLink }}" title="YouTube video player"
                        frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                        referrerpolicy="strict-origin-when-cross-origin" allowfullscreen>
                    </iframe>
                </div>
                <h1 class="mt-2 font-bold text-xl text-center">{{ $galleryVidio->title }}</h1>
            </div>
        @endforeach
    </div>
</div>
