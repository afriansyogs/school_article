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
            ['name' => 'Profile', 'url' => url('/order')],
            ['name' => 'Contact', 'url' => url('/contact')],
        ];

        View::share([
            'menuData' => $menuData,
        ]);
    }
}
