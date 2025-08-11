<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>SCHOOL ARTICLE</title>
        @include('link.link')
        {{-- @vite('resources/css/app.css') --}}
    </head>
    <body>
        @include('components.navbar')
        {{-- @php dd($menuData); @endphp --}}
        @yield('content')
        @include('components.footer')
    </body>
</html>
