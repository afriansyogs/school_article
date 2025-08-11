<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

use App\Models\Category;
use App\Models\Article;
use App\Models\Gallery;
use Illuminate\Support\Facades\DB;

class MasterController extends Controller
{
  // homePage 
  public function homePage() :View {
    $articleHomes = $this->getArticleHome();
    $galleryFotoHome = $this->getGalleryFotoHome();
    $galleryVidioHome = $this->getGalleryVidioHome();
    return view('pages.homePage', compact('articleHomes', 'galleryFotoHome', 'galleryVidioHome'));
  }

  private function getArticleHome() {
    return Article::orderBy('created_at', 'desc')
                        ->with('category')
                        ->select('*', DB::raw('IF(LENGTH(description) > 100, CONCAT(SUBSTRING(description, 1, 100), "..."), description) as description'))
                        ->limit(8)
                        ->get();  
    // return $articles;
  }

  private function getGalleryFotoHome() {
    return Gallery::where('gallery_category', 'Foto')
                    ->orderBy('created_at', 'desc')
                    ->select('title', 'gallery_img', 'gallery_category','created_at')
                    ->limit(5)
                    ->get();
  }

  private function getGalleryVidioHome() {
    return Gallery::where('gallery_category', 'Vidio')
                    ->orderBy('created_at', 'desc')
                    ->select('title', 'link', 'gallery_category','created_at')
                    ->limit(4)
                    ->get();
  }

  // aboutPage 
  public function aboutPage() :View {
    return view('pages.aboutPage');
  }

  // visiMisiPage 
  public function visiMisiPage() :View {
    return view('pages.visiMisiPage');
  }
  // contactPage 
  public function contactPage() :View {
    return view('pages.contactPage');
  }

  // articlePage
  public function articlePage (Request $request)  {
    $search = $request->input('search');
    $category_id = $request->input('category');
    // dd($request->all());

    $query = Article::with(['category']);

    // search article by name
    if ($search) {
      $query->where('title', 'like', "%$search%");
    }

    // Filter category
    if ($category_id) {
      $query->where('category_id', $category_id);
    }

    $query->select('*', DB::raw('IF(LENGTH(description) > 100, CONCAT(SUBSTRING(description, 1, 100), "..."), description) as description'));

    $articles = $query->paginate(12);

    // foreach ($articles as $article) {
    //   if (strlen($article->description) > 100) {
    //       $article->description = substr($article->description, 0, 100) . '...';
    //   }
    // }

    // Ambil semua kategori dan brand untuk dropdown filter
    $categories = Category::all();

    return view('pages.articlePage', compact('articles', 'categories'));
  }

  // detailArticlePage 
  public function detailArticle($id): View {
    $articleDetail = Article::findOrFail($id);
    return view('pages.articleDetailPage', compact('articleDetail'));
  }

  public function galleryPage(Request $request) {
    $gallery_category = $request->input('gallery_category');

    if ($gallery_category) {
      $gallery_items = Gallery::where('gallery_category', $gallery_category)->paginate(16);
    } else {
      $gallery_items = collect();
    }
    return view('pages.galleryPage', compact('gallery_items'));
  }
}
