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
        Schema::create('newsitem_link', function (Blueprint $table) {
            $table->foreignId('newsitem_id')->constrained()->onDelete('cascade');;
            $table->foreignId('link_id')->constrained()->onDelete('cascade');;
            $table->primary(['newsitem_id', 'link_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('newsitem_link');
    }
};
