<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expert extends Model
{
    protected $fillable = ['name', 'description', 'exp', 'rank', 'phone_number', 'email', 'image', 'skills'];

    protected $casts = [
        'skills' => 'array', // Chuyển JSON thành array khi lấy dữ liệu
    ];
}
