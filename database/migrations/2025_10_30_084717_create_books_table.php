<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id(); // Primary key, auto-increment
            $table->string('title'); 
            $table->string('author'); 
            $table->decimal('price', 8, 2);
            $table->integer('stock'); 
            $table->unsignedBigInteger('book_category_id'); // Foreign key
            $table->timestamps(); // created_at & updated_at

            
            $table->foreign('book_category_id')
                  ->references('id')
                  ->on('book_cate') 
                  ->onDelete('cascade'); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
