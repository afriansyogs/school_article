@extends('layout.layoutUser')
@section('content')
<div class="mt-12 min-h-screen bg-gradient-to-b from-white to-red-50">
  <div class="container mx-auto px-4 py-8">
    <!-- Hero Section -->
    <div class="mt-10 mb-8 text-center">
      <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900 mb-4">
        <span class="bg-clip-text text-transparent bg-gradient-to-r from-red-600 to-red-800">
          Cari Article Kami!
        </span>
      </h1>
      <p class="text-gray-600 max-w-2xl mx-auto">Temukan Informasi di Article Kami</p>
    </div>

    <!-- Search & Filter Section -->
    <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
      <form method="GET" action="{{ route('articlePage') }}" class="space-y-4 md:space-y-0 md:flex md:flex-wrap md:items-end md:gap-4">
        <!-- Search Input -->
        <div class="flex-1 min-w-[250px]">
          <label class="input input-bordered flex items-center gap-2 w-full hover:border-red-400 transition-colors">
            <input type="text" name="search" class="grow" placeholder="Search article..." value="{{ request('search') }}"/>
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="w-4 h-4 text-red-500">
              <path d="M9.965 11.026a5 5 0 1 1 1.06-1.06l2.755 2.754a.75.75 0 1 1-1.06 1.06l-2.755-2.754ZM10.5 7a3.5 3.5 0 1 1-7 0 3.5 3.5 0 0 1 7 0Z"/>
            </svg>
          </label>
        </div>

        <!-- Category Select -->
        <div class="w-auto">
          <select name="category" class="select select-bordered w-full md:w-[200px] hover:border-red-400 transition-colors" onchange="this.form.submit()">
            <option value="">Semua Category</option>
            @foreach($categories as $cat)
              <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                {{ $cat->category_name }}
              </option>
            @endforeach
          </select>
        </div>

        <!-- Search Button -->
        <button type="submit" class="btn bg-gradient-to-r from-red-600 to-red-800 text-white hover:from-red-700 hover:to-red-900 w-auto">
          Search
        </button>
      </form>
    </div>

    <!-- article Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 xl:grid-cols-4 gap-6 px-6 mt-6 sm:mt-10">
      @foreach ($articles as $article)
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
          </div>
          <div class="mx-1">
            <h2 class="card-title">{{ $article->title }}</h2>
            <p>{{ $article->description }}</p>
          </div>
          <div class="mt-4 flex justify-end">
            <a href="{{ route('detailArticle', $article->id) }}" class="flex items-center gap-2 btn bg-blue-600 text-white px-4 py-2 rounded-lg shadow-md hover:bg-blue-700 transition">
              Baca Selengkapnya <i class="fas fa-arrow-right"></i>
            </a>
          </div>
        </div>
      </div>
      @endforeach
    </div>

    <!-- Pagination -->
    <div class="mt-12 flex justify-center">
      {{ $articles->links() }}
    </div>
  </div>
</div>
@endsection