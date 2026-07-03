<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_orders', function (Blueprint $table) {
            $table->id();
            $table->string('job_number')->unique()->comment('Nomor JO, contoh: EFS/004/06/2025');
            $table->foreignId('origin_department_id')->constrained('departments')->comment('Departemen pembuat/pemesan');
            $table->foreignId('destination_department_id')->constrained('departments')->comment('Departemen pelaksana');
            $table->foreignId('created_by')->constrained('users')->comment('Admin yang membuat JO');

            // Info Pekerjaan (sesuai form fisik)
            $table->text('job_description')->comment('Deskripsi pekerjaan');
            $table->string('cc')->nullable()->comment('CC/Tembusan');
            $table->date('job_date');



            // Detail form
            $table->string('cep_no')->nullable();
            $table->string('attachment')->nullable()->comment('Lampiran (Ya/Tidak/Jumlah)');
            $table->string('dwg_no')->nullable();
            $table->string('machine_no')->nullable()->comment('Mesin/No');
            $table->string('ejo_no')->nullable();
            $table->text('notes')->nullable()->comment('Catatan');

            // Assigned To (Ditugaskan/Diselesaikan/Diperiksa)
            $table->string('assigned_to')->nullable();
            $table->string('completed_by_field')->nullable();
            $table->string('checked_by')->nullable();

            // Priority Scheduling
            $table->tinyInteger('urgency_level')->default(2)
                ->comment('1=Rendah, 2=Sedang, 3=Tinggi, 4=Kritis');
            $table->date('target_date')->nullable()->comment('Target penyelesaian');
            $table->integer('priority_score')->default(0)->comment('Skor kalkulasi prioritas (auto)');

            // Workflow Status
            $table->enum('status', [
                'draft',
                'pending_origin_section_head',
                'pending_origin_dept_head',
                'in_queue',
                'in_progress',
                'pending_destination_section_head',
                'pending_destination_dept_head',
                'completed',
                'rejected',
            ])->default('pending_origin_section_head');

            $table->text('rejection_reason')->nullable();
            $table->timestamp('submitted_to_destination_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Index untuk priority scheduling query
            $table->index(['status', 'destination_department_id', 'urgency_level', 'created_at'], 'jo_priority_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_orders');
    }
};
