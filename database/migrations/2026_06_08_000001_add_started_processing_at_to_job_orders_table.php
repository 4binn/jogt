<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('job_orders', function (Blueprint $table) {
            $table->timestamp('started_processing_at')
                ->nullable()
                ->after('submitted_to_destination_at')
                ->comment('Waktu mulai dikerjakan (in_progress) — digunakan untuk hitung Burst Time');
        });
    }

    public function down(): void
    {
        Schema::table('job_orders', function (Blueprint $table) {
            $table->dropColumn('started_processing_at');
        });
    }
};
