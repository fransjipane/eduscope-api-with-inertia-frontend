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
        Schema::create('newsitems', function (Blueprint $table) {
            $table->id();
            $table->foreignId('newsletter_id')->nullable()->constrained();
            $table->foreignId('writer_id')->constrained()->references('id')->on('users');
            $table->foreignId('category_id')->constrained()->onDelete('cascade');;
            $table->enum('status', ['SENT', 'DECLINED', 'DRAFT', 'READY'])->default('DRAFT');
            $table->string('title');
            $table->string('image_url')->nullable();
            $table->string('image_alt');
            $table->string('admin_comment')->nullable();
            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('newsitems');
    }
};
