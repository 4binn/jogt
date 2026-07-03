<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel Master: Jenis Pekerjaan
        Schema::create('job_types', function (Blueprint $table) {
            $table->id();
            $table->string('name')->comment('Nama Jenis Pekerjaan (e.g. Pembuatan baru, Modifikasi)');
            $table->string('code')->unique()->comment('Kode (e.g. new_creation, modification)');
            $table->timestamps();
        });

        // Tabel Master: Tujuan Pekerjaan
        Schema::create('job_purposes', function (Blueprint $table) {
            $table->id();
            $table->string('name')->comment('Nama Tujuan Pekerjaan (e.g. Produksi Baru, Keselamatan)');
            $table->string('code')->unique()->comment('Kode (e.g. new_production, safety)');
            $table->timestamps();
        });

        // Tabel Pivot: Job Order <=> Job Type
        Schema::create('job_order_job_type', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_order_id')->constrained('job_orders')->cascadeOnDelete();
            $table->foreignId('job_type_id')->constrained('job_types')->cascadeOnDelete();
            $table->timestamps();
        });

        // Tabel Pivot: Job Order <=> Job Purpose
        Schema::create('job_order_job_purpose', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_order_id')->constrained('job_orders')->cascadeOnDelete();
            $table->foreignId('job_purpose_id')->constrained('job_purposes')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_order_job_purpose');
        Schema::dropIfExists('job_order_job_type');
        Schema::dropIfExists('job_purposes');
        Schema::dropIfExists('job_types');
    }
};
