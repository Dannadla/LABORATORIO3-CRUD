<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // Campos que se pueden llenar de forma masiva (al usar Product::create)
    protected $fillable = ['description', 'price', 'stock'];
}
