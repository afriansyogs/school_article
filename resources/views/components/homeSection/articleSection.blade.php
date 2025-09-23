<div class="px-6 pt-6" id="article">
  <div class="flex items-center">
    <div class="w-4 h-7 lg:w-5 lg:h-10 bg-red-600 rounded-md"></div>
    <div class="ms-2 lg:ms-4 text-md text-red-600 font-semibold">Article</div>
  </div>
  <div class="mt-2 flex justify-between items-end">
    <div class="text-2xl md:text-4xl lg:text-[36px] font-bold">Article Terbaru</div>
      <a href="{{ route('articlePage') }}" class="hidden lg:flex items-center justify-center w-40 h-14 rounded-md bg-red-600 text-white border-2 hover:bg-white hover:text-red-500 hover:border-red-500 active:scale-95 transition duration-200">
        View All
      </a>
  </div>  
  <div class="grid grid-cols-1 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-4 gap-6 mt-4 sm:mt-8">
    @foreach ($articleHomes as $article)
    <div class="card border-transparent bg-transparent rounded-none">
      <figure class="w-full h-full md:h-60">
        <img 
          src="{{ asset('storage/' . $article->article_img) }}" 
          alt="{{ $article->title }}"
          class="w-full h-full object-cover hover:scale-110 transition-transform duration-500"
        >
      </figure>
      <div class="card-body p-0">
        <div div class="flex space-x-3 mt-3">
          <span class="px-3 py-1 bg-purple-600 text-white text-xs rounded-full inline-block">{{ $article->category->category_name }}</span>
          <span class="px-3 py-1 bg-red-600 text-white text-xs rounded-full inline-block">New</span>
        </div>
        <div class="mx-1">
          <h2 class="card-title">{{ $article->title }}</h2>
          <p>{{ $article->description }}</p>
        </div>
        <div class="mt-4 flex justify-end">
          <a href={{ route('detailArticle', $article->id) }} class="flex items-center gap-2 btn bg-blue-600 text-white px-4 py-2 rounded-lg shadow-md hover:bg-blue-700 transition">
            Baca Selengkapnya <i class="fas fa-arrow-right"></i>
          </a>
        </div>
      </div>
    </div>
    @endforeach
  </div>
  <div class="lg:hidden flex justify-center mt-12 md:mt-16 bg-transparent">
    <a href="{{ route('articlePage') }}" class="w-72 h-14 flex items-center justify-center rounded-md bg-red-600 text-white border-2 hover:bg-white hover:text-red-500 hover:border-red-500 active:scale-90 transition duration-200">
      View All
    </a>
  </div>
</div>