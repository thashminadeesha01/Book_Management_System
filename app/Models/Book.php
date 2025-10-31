<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    // Allow mass assignment for these fields
    protected $fillable = [
        'title',
        'author',
        'price',
        'stock',
        'book_category_id',
    ];

    // Relationship with category
    public function category()
    {
        return $this->belongsTo(BookCategory::class, 'book_category_id');
    }

    public function issuances()
    {
        return $this->hasMany(BookIssuance::class);
    }
}
