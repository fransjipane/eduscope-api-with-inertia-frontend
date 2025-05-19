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
            $table->foreignId('newsitems_id')->constrained();
            $table->foreignId('links_id')->constrained();
            $table->primary(['newsitems_id', 'links_id']);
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
