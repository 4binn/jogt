<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\JobOrder;
use App\Models\JobOrderItem;
use App\Models\JobPurpose;
use App\Models\JobType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JobOrderSchedulingTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Uji Algoritma 1: Penentuan Urgensi Otomatis
     */
    public function test_determine_urgency_level(): void
    {
        // Simpan data master jenis dan tujuan pekerjaan untuk pengujian
        $typeSafety = JobPurpose::create(['name' => 'Safety', 'code' => 'safety']);
        $typeQuality = JobPurpose::create(['name' => 'Quality', 'code' => 'quality']);
        $typeCreation = JobType::create(['name' => 'New Creation', 'code' => 'new_creation']);
        $typeRandom = JobType::create(['name' => 'Random', 'code' => 'random']);

        $jo = new JobOrder();

        // Kasus 1: Tujuan pekerjaan mencakup 'safety' -> Urgensi = 4 (Kritis)
        $this->assertEquals(4, $jo->determineUrgencyLevel([], [$typeSafety->id]));

        // Kasus 2: Tujuan pekerjaan mencakup 'quality' -> Urgensi = 3 (Tinggi)
        $this->assertEquals(3, $jo->determineUrgencyLevel([], [$typeQuality->id]));

        // Kasus 3: Jenis pekerjaan mencakup 'new_creation' -> Urgensi = 2 (Sedang)
        $this->assertEquals(2, $jo->determineUrgencyLevel([$typeCreation->id], []));

        // Kasus 4: Hanya jenis pekerjaan umum/biasa -> Urgensi = 1 (Rendah)
        $this->assertEquals(1, $jo->determineUrgencyLevel([$typeRandom->id], []));
    }

    /**
     * Uji Algoritma 2: Perhitungan Target Tanggal Selesai Dinamis
     */
    public function test_calculate_target_date(): void
    {
        // Setup data departemen dan user pembuat
        $deptOrigin = Department::create(['name' => 'IT Department', 'code' => 'ITD', 'is_active' => true]);
        $deptDest = Department::create(['name' => 'Utility Department', 'code' => 'UTD', 'is_active' => true]);
        $creator = User::create([
            'name' => 'Admin Tester',
            'email' => 'tester@gt.com',
            'nip' => '123456',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'department_id' => $deptOrigin->id
        ]);

        // Kasus Dasar: Urgensi Kritis (Base Days = 2 hari), 0 item, 0 antrian
        $jo = JobOrder::create([
            'job_number' => 'ITD/001/07/2026',
            'origin_department_id' => $deptOrigin->id,
            'destination_department_id' => $deptDest->id,
            'created_by' => $creator->id,
            'job_description' => 'Kerusakan darurat panel listrik utama',
            'job_date' => now(),
            'urgency_level' => 4,
            'status' => 'pending_origin_section_head'
        ]);

        // Hasil yang diharapkan: Now + 2 hari
        $this->assertEquals(now()->addDays(2)->startOfDay(), $jo->calculateTargetDate());

        // Kasus Tambahan 1 (Kompleksitas): Tambah 12 item pekerjaan
        // Formula tambahan: floor(12 / 5) = 2 hari tambahan
        // Total target days = 2 (base) + 2 (complexity) = 4 hari
        for ($i = 0; $i < 12; $i++) {
            JobOrderItem::create([
                'job_order_id' => $jo->id,
                'item_name' => "Item Kabel Kategori $i",
                'quantity' => 1.5,
                'sort_order' => $i
            ]);
        }
        $this->assertEquals(now()->addDays(4)->startOfDay(), $jo->calculateTargetDate());

        // Kasus Tambahan 2 (Beban Antrian): Buat 7 JO aktif di departemen pelaksana
        // Formula tambahan: floor(7 / 3) = 2 hari tambahan beban antrian
        // Total target days = 2 (base) + 2 (complexity) + 2 (queue_load) = 6 hari
        for ($i = 0; $i < 7; $i++) {
            JobOrder::create([
                'job_number' => "UTD/QUEUE/00$i/2026",
                'origin_department_id' => $deptOrigin->id,
                'destination_department_id' => $deptDest->id,
                'created_by' => $creator->id,
                'job_description' => "Job Queue $i",
                'job_date' => now(),
                'urgency_level' => 2,
                'status' => 'in_queue' // status aktif penambah beban antrian
            ]);
        }
        $this->assertEquals(now()->addDays(6)->startOfDay(), $jo->calculateTargetDate());
    }

    /**
     * Uji Algoritma 3: Perhitungan Skor Prioritas Dinamis (Overdue Penalty)
     */
    public function test_calculate_priority_score(): void
    {
        $jo = new JobOrder();
        $jo->urgency_level = 3; // Urgensi Tinggi (Base Score = 300)

        // Kasus 1: Belum terlambat (Target Date di masa depan)
        $jo->target_date = now()->addDays(3);
        $this->assertEquals(300, $jo->calculatePriorityScore());

        // Kasus 2: Terlambat selama 4 hari
        // Penalty: 4 hari * 10 poin = 40 poin
        // Total Score: 300 + 40 = 340
        $jo->target_date = now()->subDays(4);
        $this->assertEquals(340, $jo->calculatePriorityScore());
    }
}
