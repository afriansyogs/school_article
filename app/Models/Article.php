<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Article extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'category_id',
        'title',
        'article_img',
        'description'
    ];

    public function category() {
        return $this->belongsTo(Category::class, 'category_id');
    }
}
