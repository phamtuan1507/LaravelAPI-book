<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    protected $fillable = ['title', 'content', 'image', 'category_blog_id', 'description'];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_blog_id');
    }
}
