<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = ['title', 'image', 'category_id', 'content', 'description'];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
}
