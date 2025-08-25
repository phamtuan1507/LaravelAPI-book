<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['name', 'description', 'price', 'image', 'sku', 'category_id', 'quantity'];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
}
