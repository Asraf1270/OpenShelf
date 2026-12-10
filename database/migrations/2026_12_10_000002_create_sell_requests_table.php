<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('sell_requests')) {
            Schema::create('sell_requests', function (Blueprint $table) {
                $table->string('id', 30)->primary();
                $table->string('sell_book_id', 10);
                $table->string('book_title', 255);
                $table->string('book_author', 255);
                $table->string('book_cover', 255)->nullable();
                $table->decimal('agreed_price', 10, 2);
                $table->string('owner_id', 16);
                $table->string('owner_name', 255);
                $table->string('owner_phone', 30)->nullable();
                $table->string('buyer_id', 16);
                $table->string('buyer_name', 255);
                $table->string('buyer_phone', 30)->nullable();
                $table->string('payment_method', 30)->default('cash_on_delivery');
                $table->text('message')->nullable();
                $table->string('status', 20)->default('locked');
                $table->string('cancelled_by', 16)->nullable();
                $table->string('cancelled_by_role', 20)->nullable();
                $table->text('cancel_reason')->nullable();
                $table->timestamp('cancelled_at')->nullable();
                $table->timestamp('completed_at')->nullable();
                $table->timestamps();

                $table->foreign('sell_book_id')->references('id')->on('sell_books')->onDelete('cascade');
                $table->foreign('owner_id')->references('id')->on('users')->onDelete('cascade');
                $table->foreign('buyer_id')->references('id')->on('users')->onDelete('cascade');
                $table->index('sell_book_id', 'idx_sell_requests_book');
                $table->index('owner_id', 'idx_sell_requests_owner');
                $table->index('buyer_id', 'idx_sell_requests_buyer');
                $table->index('status', 'idx_sell_requests_status');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('sell_requests');
    }
};
