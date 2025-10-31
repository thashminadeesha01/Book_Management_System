<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookCategory extends Model
{
    use HasFactory;

    protected $table = 'book_cate';

    // Allow mass assignment for these fields
    protected $fillable = [
        'name',
    ];

    // Relationship with books
    public function books()
    {
        return $this->hasMany(Book::class, 'book_category_id');
    }
}
