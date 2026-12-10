<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('sell_books')) {
            Schema::create('sell_books', function (Blueprint $table) {
                $table->string('id', 10)->primary();
                $table->string('owner_id', 16);
                $table->string('owner_name', 255)->nullable();
                $table->string('hall', 10)->nullable();
                $table->string('title', 255);
                $table->string('author', 255);
                $table->string('condition', 50);
                $table->string('category', 100);
                $table->longText('description')->nullable();
                $table->string('cover_image', 255)->nullable();
                $table->decimal('price', 10, 2);
                $table->string('discount_type', 20)->nullable();
                $table->decimal('discount_value', 10, 2)->nullable();
                $table->decimal('final_price', 10, 2);
                $table->string('pages', 20)->nullable();
                $table->string('isbn', 30)->nullable();
                $table->string('publisher', 255)->nullable();
                $table->string('publication_year', 10)->nullable();
                $table->string('bought_at', 100)->nullable();
                $table->string('edition', 100)->nullable();
                $table->string('language', 50)->nullable();
                $table->string('status', 20)->default('available');
                $table->integer('views')->default(0);
                $table->timestamp('locked_at')->nullable();
                $table->timestamp('sold_at')->nullable();
                $table->timestamps();

                $table->foreign('owner_id')->references('id')->on('users')->onDelete('cascade');
                $table->index('status', 'idx_sell_books_status');
                $table->index('category', 'idx_sell_books_category');
                $table->index('owner_id', 'idx_sell_books_owner');
                $table->index('final_price', 'idx_sell_books_final_price');
                $table->index('created_at', 'idx_sell_books_created_at');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('sell_books');
    }
};
