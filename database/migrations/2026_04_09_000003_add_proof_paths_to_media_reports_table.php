<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('media_reports', function (Blueprint $table) {
            $table->json('proof_paths')->nullable()->after('proof_path');
        });

        DB::table('media_reports')
            ->select(['id', 'proof_path'])
            ->whereNotNull('proof_path')
            ->orderBy('id')
            ->get()
            ->each(function (object $report): void {
                if (! filled($report->proof_path)) {
                    return;
                }

                DB::table('media_reports')
                    ->where('id', $report->id)
                    ->update([
                        'proof_paths' => json_encode([$report->proof_path], JSON_THROW_ON_ERROR),
                    ]);
            });
    }

    public function down(): void
    {
        Schema::table('media_reports', function (Blueprint $table) {
            $table->dropColumn('proof_paths');
        });
    }
};
