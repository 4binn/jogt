<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_order_signatures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_order_id')->constrained('job_orders')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users');
            $table->enum('signer_role', [
                'origin_section_head',
                'origin_dept_head',
                'destination_section_head',
                'destination_dept_head',
            ])->comment('Peran penanda tangan dalam alur JO');
            $table->enum('action', ['approved', 'rejected'])->default('approved');
            $table->text('notes')->nullable()->comment('Catatan/alasan penolakan');
            $table->text('signature_image')->nullable()->comment('Data base64 tanda tangan digital');
            $table->timestamp('signed_at')->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_order_signatures');
    }
};
