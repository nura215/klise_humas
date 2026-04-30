<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('article_clicks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('media_report_id')->constrained('media_reports')->cascadeOnDelete();
            $table->string('session_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();

            $table->index('created_at');
            $table->index(['media_report_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('article_clicks');
    }
};
