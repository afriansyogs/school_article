<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use App\Models\Category;

class StaticDataProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $categories = Category::all()->map(function ($category) {
            return [
                'id' => $category->id,
                'name' => $category->category_name,
            ];
        });

        $galeries = [
            ['id' => 1, 'gallery_category' => 'Foto'], 
            ['id' => 2, 'gallery_category' => 'Vidio']
        ];

        $menuData = [
            ['name' => 'Home', 'url' => url('/')],
            ['name' => 'Article', 'url' => url('/article')],
            ['name' => 'Category', 'url' => '#', 'submenu' => $categories->toArray()],
            ['name' => 'Gallery', 'url' => '#', 'submenuGalery' => $galeries],
            ['name' => 'Visi Misi', 'url' => url('/visiMisi')],
            ['name' => 'Contact', 'url' => url('/contact')],
        ];

        $sosmedData = [
            ['name' => 'Instagram', 'icon' => 'fa-brands fa-instagram', 'link' => "https://www.instagram.com/smanegeri4semarang"],
            ['name' => 'Youtube', 'icon' => 'fa-brands fa-youtube', 'link' => "https://www.youtube.com/@smanegeri4semarang"],
            ['name' => 'TikTok', 'icon' => 'fa-brands fa-tiktok', 'link' => "https://www.tiktok.com/@sman4semarang"],
            ['name' => 'Facebook', 'icon' => 'fa-brands fa-facebook-f', 'link' => "https://web.facebook.com/p/SMA-Negeri-4-Semarang-100067903942836/?_rdc=1&_rdr#"],
        ];

        View::share([
            'menuData' => $menuData,
            'sosmedData' => $sosmedData
        ]);
    }
}
