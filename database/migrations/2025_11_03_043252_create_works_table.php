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
        Schema::create('works', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('summary')->nullable();
            $table->integer('user_id');
            $table->datetime('created_at');
            $table->datetime('updated_at');
            $table->string('language')->nullable();
            $table->string('status')->default('ongoing');
            $table->integer('chapter_count')->default(0);
            $table->string('cover_image')->nullable();
            
           
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('works');
    }
};
