@extends('layout.layoutUser')
@section('content')
    <div class="max-w-6xl min-h-screen mx-auto p-6 mt-24">
        <!-- Gambar Artikel -->
        <div class="w-full h-64 md:h-96 rounded-lg overflow-hidden shadow-lg">
            <img src="{{ asset('storage/' . $articleDetail->article_img) }}" alt="{{ $articleDetail->title }}"
                class="w-full h-full object-cover">
        </div>
        <!-- Konten Artikel -->
        <div class="mt-6">
            <h1 class="text-3xl font-bold text-gray-900">{{ $articleDetail->title }}</h1>
            <div class="flex items-center gap-3 text-gray-500 mt-2">
                <span class="badge badge-primary px-3 py-1">{{ $articleDetail->category->category_name }}</span>
                <span class="text-sm">{{ $articleDetail->created_at->format('d M Y') }}</span>
            </div>
            <p class="mt-4 text-gray-700 leading-relaxed whitespace-pre-line">
                {{ $articleDetail->description }}
            </p>
        </div>
    </div>
@endsection