<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('slug')->unique();
            $table->string('reporter_name');
            $table->string('media_name');
            $table->string('headline');
            $table->date('publish_date');
            $table->string('media_type');
            $table->string('article_url', 2048)->nullable();
            $table->string('preview_title')->nullable();
            $table->text('preview_description')->nullable();
            $table->string('preview_image_url', 2048)->nullable();
            $table->string('proof_path')->nullable();
            $table->unsignedBigInteger('views_count')->default(0);
            $table->timestamps();

            $table->index('created_at');
            $table->index(['user_id', 'created_at']);
            $table->index(['views_count', 'publish_date']);
            $table->index(['media_type', 'publish_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media_reports');
    }
};
