<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // ── 1. Ubah kolom role di users ──────────────────────────
        // SQLite tidak support ALTER COLUMN, jadi kita recreate tabel
        // Backup: gunakan pendekatan rebuild table

        // Tambah kolom baru sebagai string
        Schema::table('users', function (Blueprint $table) {
            $table->string('role_new')->default('admin')->after('password');
        });

        // Copy data dari role lama ke baru
        DB::table('users')->get()->each(function ($user) {
            DB::table('users')->where('id', $user->id)->update(['role_new' => $user->role]);
        });

        // Drop kolom lama dan rename
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->renameColumn('role_new', 'role');
        });

        // ── 2. Ubah kolom status di job_orders ───────────────────
        Schema::table('job_orders', function (Blueprint $table) {
            $table->dropIndex('jo_priority_idx');
        });

        Schema::table('job_orders', function (Blueprint $table) {
            $table->string('status_new')->default('pending_origin_section_head')->after('priority_score');
        });

        DB::table('job_orders')->get()->each(function ($jo) {
            DB::table('job_orders')->where('id', $jo->id)->update(['status_new' => $jo->status]);
        });

        Schema::table('job_orders', function (Blueprint $table) {
            $table->dropColumn('status');
        });

        Schema::table('job_orders', function (Blueprint $table) {
            $table->renameColumn('status_new', 'status');
        });

        Schema::table('job_orders', function (Blueprint $table) {
            $table->index(['status', 'destination_department_id', 'urgency_level', 'created_at'], 'jo_priority_idx');
        });

        // ── 3. Tambah kolom assigned_to_user_id ──────────────────
        Schema::table('job_orders', function (Blueprint $table) {
            $table->foreignId('assigned_to_user_id')
                ->nullable()
                ->after('created_by')
                ->constrained('users')
                ->nullOnDelete();
        });

        // ── 4. Ubah signer_role di job_order_signatures ──────────
        Schema::table('job_order_signatures', function (Blueprint $table) {
            $table->string('signer_role_new')->default('origin_section_head')->after('user_id');
        });

        DB::table('job_order_signatures')->get()->each(function ($sig) {
            DB::table('job_order_signatures')->where('id', $sig->id)->update(['signer_role_new' => $sig->signer_role]);
        });

        Schema::table('job_order_signatures', function (Blueprint $table) {
            $table->dropColumn('signer_role');
        });

        Schema::table('job_order_signatures', function (Blueprint $table) {
            $table->renameColumn('signer_role_new', 'signer_role');
        });
    }

    public function down(): void
    {
        Schema::table('job_orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('assigned_to_user_id');
        });

        // Reverting string columns back to enum would require another rebuild
        // For simplicity, we leave them as strings in down()
    }
};
