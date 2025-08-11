@php
$currentUrl = url()->current();
@endphp
<!-- Navbar -->
<div id="navbar" class="fixed top-0 left-0 w-full bg-gradient-to-r from-red-600 to-red-800 z-50 shadow-lg">
  <div class="flex justify-between items-center px-4 py-1">
    <!-- Logo -->
    {{-- <div class="w-12 h-12">
      <img src="{{ asset('assets/img/logo_orilook.png') }}" alt="Logo" class="w-full h-full object-contain invert">
    </div> --}}
    <h1 class="text-white font-bold">SMAPMedia.</h1>
    <!-- Menu untuk Desktop -->
    <div class="hidden lg:flex flex-none">
      <ul class="menu menu-horizontal px-1">
        @foreach ($menuData as $menu)
          @if (isset($menu['submenu']) || isset($menu['submenuGalery']))
            <li>
              <details>
                <summary class="text-white">{{ $menu['name'] }}</summary>
                <ul class="bg-base-100 rounded-t-none p-2">
                  @if (isset($menu['submenu']))
                    @foreach ($menu['submenu'] as $submenu)
                      <li>
                        <a href="{{ route('articlePage', ['category' => $submenu['id']]) }}">
                          {{ $submenu['name'] }}
                        </a>
                      </li>
                    @endforeach
                  @endif

                  @if (isset($menu['submenuGalery']))
                    @foreach ($menu['submenuGalery'] as $submenu)
                      <li>
                        <a href="{{ route('galleryPage', ['gallery_category' => $submenu['gallery_category']]) }}">
                          {{ $submenu['gallery_category'] }}
                      </a>                      
                      </li>
                    @endforeach
                  @endif
                </ul>
              </details>
            </li>
          @else
            <li>
              <a href="{{ $menu['url'] }}" 
                  class="relative text-white 
                  {{ request()->url() == $menu['url'] ? 'after:absolute after:left-0 after:bottom-0 after:w-full after:h-[2px] after:bg-white' 
                  : 'hover:after:absolute hover:after:left-0 hover:after:bottom-0 hover:after:w-full hover:after:h-[2px] hover:after:bg-red-300' }}">
                    {{ $menu['name'] }}
                  </a>
            </li>
          @endif
        @endforeach
      </ul>    
    </div>
  
    <!-- Menu End (User & Cart) -->
    <div class="flex items-center gap-x-2">
      <!-- Toggle Button -->
      <button id="navbar-toggle" class="rounded-full px-3 py-2 text-white hover:bg-white hover:text-red-600 lg:hidden" 
        aria-expanded="false" aria-label="Toggle navigation">
        <i class="fa-solid fa-bars"></i>
      </button>
    </div>
  </div>
  <!-- Navbar (Mobile) -->
  <div id="collapsible-navbar" class="hidden absolute top-full left-0 w-full bg-white shadow-md z-40 lg:hidden">
    <ul class="py-3 px-4 space-y-2 lg:hidden">
      @foreach ($menuData as $menu)
        @if (isset($menu['submenu']) || isset($menu['submenuGalery']))
          <li>
            <details class="w-full">
              <summary class="px-4 py-2 text-red-700 cursor-pointer hover:bg-red-300 rounded-md"> <!-- Perubahan: Warna teks biar terlihat -->
                {{ $menu['name'] }}
              </summary>
              <ul class="bg-base-100 rounded-md p-2 block w-full"> <!-- Perubahan: Menambahkan 'block' agar dropdown tampil -->
                @if (isset($menu['submenu']))
                  @foreach ($menu['submenu'] as $submenu)
                    <li>
                      <a href="{{ route('articlePage', ['category' => $submenu['id']]) }}" class="block px-4 py-2 text-red-700 hover:bg-red-300 rounded-md">
                        {{ $submenu['name'] }}
                      </a>
                    </li>
                  @endforeach
                @endif
  
                @if (isset($menu['submenuGalery']))
                  @foreach ($menu['submenuGalery'] as $submenu)
                    <li>
                      <a href="{{ route('galleryPage', ['gallery_category' => $submenu['gallery_category']]) }}" class="block px-4 py-2 text-red-700 hover:bg-red-300 rounded-md">
                        {{ $submenu['gallery_category'] }}
                      </a>
                    </li>
                  @endforeach
                @endif
              </ul>
            </details>
          </li>
        @else
          <li>
            <a href="{{ $menu['url'] }}" 
                class="block px-4 py-2 hover:bg-red-300 rounded-md text-red-700 
                {{ request()->url() == $menu['url'] ? 'bg-red-600 text-white' : 'text-red-700' }}">
                  {{ $menu['name'] }}
            </a>
          </li>
        @endif
      @endforeach
    </ul>
  </div>
  
</div>

<script>
  document.addEventListener("DOMContentLoaded", function () {
    const toggleButton = document.getElementById("navbar-toggle");
    const collapsibleNavbar = document.getElementById("collapsible-navbar");

    toggleButton.addEventListener("click", () => {
      collapsibleNavbar.classList.toggle("hidden");
    });
  });
</script>

