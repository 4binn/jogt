<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\JobOrder;
use App\Models\JobOrderItem;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── 0. JOB TYPES & PURPOSES ─────────────────────────
        $jobTypes = [
            ['name' => 'Pembuatan Baru', 'code' => 'new_creation'],
            ['name' => 'Modifikasi',     'code' => 'modification'],
            ['name' => 'Pemasangan',     'code' => 'installation'],
            ['name' => 'Pemindahan',     'code' => 'relocation'],
        ];
        foreach ($jobTypes as $jt) {
            \App\Models\JobType::create($jt);
        }

        $jobPurposes = [
            ['name' => 'Produksi Baru',   'code' => 'new_production'],
            ['name' => 'Quality Naik',    'code' => 'quality'],
            ['name' => 'Menurunkan Scrap','code' => 'reduce_waste'],
            ['name' => 'Produksi Naik',   'code' => 'production_increase'],
            ['name' => 'Mengurangi Tenaga','code' => 'reduce_manpower'],
            ['name' => 'Keselamatan',     'code' => 'safety'],
            ['name' => 'Penggantian',     'code' => 'replacement'],
            ['name' => 'Cadangan',        'code' => 'cadangan'],
            ['name' => 'Dll.',            'code' => 'dll'],
        ];
        foreach ($jobPurposes as $jp) {
            \App\Models\JobPurpose::create($jp);
        }

        $typeNewCreation = \App\Models\JobType::where('code', 'new_creation')->first();
        $typeModification = \App\Models\JobType::where('code', 'modification')->first();
        $purposeNewProd = \App\Models\JobPurpose::where('code', 'new_production')->first();
        $purposeSafety = \App\Models\JobPurpose::where('code', 'safety')->first();

        // ── 1. DEPARTMENTS ─────────────────────────────────────
        $departments = [
            ['name' => 'Engineering',        'code' => 'ENG',  'description' => 'Departemen Engineering & Maintenance'],
            ['name' => 'Production',          'code' => 'PROD', 'description' => 'Departemen Produksi'],
            ['name' => 'Quality Control',     'code' => 'QC',   'description' => 'Departemen Quality Control'],
            ['name' => 'Human Resources',     'code' => 'HR',   'description' => 'Departemen Sumber Daya Manusia'],
            ['name' => 'Finance',             'code' => 'FIN',  'description' => 'Departemen Keuangan'],
            ['name' => 'General Affairs',     'code' => 'GA',   'description' => 'Departemen General Affairs'],
            ['name' => 'Industrial Estate Management', 'code' => 'IEM', 'description' => 'Departemen Industrial Estate Management'],
            ['name' => 'Health, Safety & Environment', 'code' => 'HSE', 'description' => 'Departemen Health, Safety & Environment'],
        ];

        foreach ($departments as $dept) {
            Department::create($dept);
        }

        $eng  = Department::where('code', 'ENG')->first();
        $prod = Department::where('code', 'PROD')->first();
        $qc   = Department::where('code', 'QC')->first();
        $ga   = Department::where('code', 'GA')->first();
        $iem  = Department::where('code', 'IEM')->first();
        $hse  = Department::where('code', 'HSE')->first();

        // ── 2. USERS ────────────────────────────────────────────
        // Engineering Department
        $engAdmin = User::create([
            'name'          => 'Ryan A.',
            'nip'           => 'ENG-001',
            'email'         => 'admin.eng@gt.com',
            'password'      => Hash::make('password'),
            'role'          => 'admin',
            'department_id' => $eng->id,
        ]);
        $engSectionHead = User::create([
            'name'          => 'Karwita S.K.',
            'nip'           => 'ENG-002',
            'email'         => 'sh.eng@gt.com',
            'password'      => Hash::make('password'),
            'role'          => 'section_head',
            'department_id' => $eng->id,
        ]);
        $engDeptHead = User::create([
            'name'          => 'Joko S.',
            'nip'           => 'ENG-003',
            'email'         => 'dh.eng@gt.com',
            'password'      => Hash::make('password'),
            'role'          => 'dept_head',
            'department_id' => $eng->id,
        ]);
        User::create([
            'name'          => 'Andi Firmansyah',
            'nip'           => 'ENG-004',
            'email'         => 'tl.eng@gt.com',
            'password'      => Hash::make('password'),
            'role'          => 'team_leader',
            'department_id' => $eng->id,
        ]);
        User::create([
            'name'          => 'Hendra Wijaya',
            'nip'           => 'ENG-005',
            'email'         => 'tl2.eng@gt.com',
            'password'      => Hash::make('password'),
            'role'          => 'team_leader',
            'department_id' => $eng->id,
        ]);

        // Production Department
        $prodAdmin = User::create([
            'name'          => 'Taufik H.',
            'nip'           => 'PROD-001',
            'email'         => 'admin.prod@gt.com',
            'password'      => Hash::make('password'),
            'role'          => 'admin',
            'department_id' => $prod->id,
        ]);
        User::create([
            'name'          => 'Siti Aminah',
            'nip'           => 'PROD-002',
            'email'         => 'sh.prod@gt.com',
            'password'      => Hash::make('password'),
            'role'          => 'section_head',
            'department_id' => $prod->id,
        ]);
        User::create([
            'name'          => 'Budi Santoso',
            'nip'           => 'PROD-003',
            'email'         => 'dh.prod@gt.com',
            'password'      => Hash::make('password'),
            'role'          => 'dept_head',
            'department_id' => $prod->id,
        ]);
        User::create([
            'name'          => 'Rizky Pratama',
            'nip'           => 'PROD-004',
            'email'         => 'tl.prod@gt.com',
            'password'      => Hash::make('password'),
            'role'          => 'team_leader',
            'department_id' => $prod->id,
        ]);
        User::create([
            'name'          => 'Fajar Nugroho',
            'nip'           => 'PROD-005',
            'email'         => 'tl2.prod@gt.com',
            'password'      => Hash::make('password'),
            'role'          => 'team_leader',
            'department_id' => $prod->id,
        ]);

        // GA Department
        User::create([
            'name'          => 'Dian Pertiwi',
            'nip'           => 'GA-001',
            'email'         => 'admin.ga@gt.com',
            'password'      => Hash::make('password'),
            'role'          => 'admin',
            'department_id' => $ga->id,
        ]);
        User::create([
            'name'          => 'Ahmad Ridwan',
            'nip'           => 'GA-002',
            'email'         => 'sh.ga@gt.com',
            'password'      => Hash::make('password'),
            'role'          => 'section_head',
            'department_id' => $ga->id,
        ]);
        User::create([
            'name'          => 'Sri Wahyuni',
            'nip'           => 'GA-003',
            'email'         => 'dh.ga@gt.com',
            'password'      => Hash::make('password'),
            'role'          => 'dept_head',
            'department_id' => $ga->id,
        ]);
        User::create([
            'name'          => 'Team Leader GA',
            'nip'           => 'GA-004',
            'email'         => 'tl.ga@gt.com',
            'password'      => Hash::make('password'),
            'role'          => 'team_leader',
            'department_id' => $ga->id,
        ]);

        // IEM Department
        User::create([
            'name'          => 'Admin IEM',
            'nip'           => 'IEM-001',
            'email'         => 'admin.iem@gt.com',
            'password'      => Hash::make('password'),
            'role'          => 'admin',
            'department_id' => $iem->id,
        ]);
        User::create([
            'name'          => 'Section Head IEM',
            'nip'           => 'IEM-002',
            'email'         => 'sh.iem@gt.com',
            'password'      => Hash::make('password'),
            'role'          => 'section_head',
            'department_id' => $iem->id,
        ]);
        User::create([
            'name'          => 'Dept Head IEM',
            'nip'           => 'IEM-003',
            'email'         => 'dh.iem@gt.com',
            'password'      => Hash::make('password'),
            'role'          => 'dept_head',
            'department_id' => $iem->id,
        ]);
        User::create([
            'name'          => 'Team Leader IEM',
            'nip'           => 'IEM-004',
            'email'         => 'tl.iem@gt.com',
            'password'      => Hash::make('password'),
            'role'          => 'team_leader',
            'department_id' => $iem->id,
        ]);

        // HSE Department
        User::create([
            'name'          => 'Admin HSE',
            'nip'           => 'HSE-001',
            'email'         => 'admin.hse@gt.com',
            'password'      => Hash::make('password'),
            'role'          => 'admin',
            'department_id' => $hse->id,
        ]);
        User::create([
            'name'          => 'Section Head HSE',
            'nip'           => 'HSE-002',
            'email'         => 'sh.hse@gt.com',
            'password'      => Hash::make('password'),
            'role'          => 'section_head',
            'department_id' => $hse->id,
        ]);
        User::create([
            'name'          => 'Dept Head HSE',
            'nip'           => 'HSE-003',
            'email'         => 'dh.hse@gt.com',
            'password'      => Hash::make('password'),
            'role'          => 'dept_head',
            'department_id' => $hse->id,
        ]);
        User::create([
            'name'          => 'Team Leader HSE',
            'nip'           => 'HSE-004',
            'email'         => 'tl.hse@gt.com',
            'password'      => Hash::make('password'),
            'role'          => 'team_leader',
            'department_id' => $hse->id,
        ]);

        // ── 3. SAMPLE JOB ORDERS (sesuai foto form) ─────────────
        $jo1 = JobOrder::create([
            'job_number'               => 'EFS/004/06/2025',
            'origin_department_id'     => $eng->id,
            'destination_department_id'=> $prod->id,
            'created_by'               => $engAdmin->id,
            'job_description'          => 'Mohon dibuatkan Plant E Corner material dari akrilik. Gambar terlampir.',
            'cc'                       => 'EFS/500300/0001/000008',
            'job_date'                 => '2025-06-24',
            'cep_no'                   => 'M&K',
            'attachment'               => 'Ya',
            'urgency_level'            => 3,
            'target_date'              => now()->addDays(7),
            'priority_score'           => 300,
            'status'                   => 'in_queue',
            'submitted_to_destination_at' => now()->subHours(2),
        ]);
        $jo1->jobTypes()->attach($typeNewCreation->id);
        $jo1->jobPurposes()->attach($purposeNewProd->id);
 
        JobOrderItem::insert([
            ['job_order_id' => $jo1->id, 'item_name' => 'ACP White Glossy 122x299', 'quantity' => 1, 'unit' => 'Lembar', 'sort_order' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['job_order_id' => $jo1->id, 'item_name' => 'Sticker Oracal Hitam G61', 'quantity' => 4, 'unit' => 'Meter', 'sort_order' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['job_order_id' => $jo1->id, 'item_name' => 'Sticker Oracal G61 Merah', 'quantity' => 3, 'unit' => 'Meter', 'sort_order' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['job_order_id' => $jo1->id, 'item_name' => 'Sticker Oracal G61 Hijau', 'quantity' => 3, 'unit' => 'Meter', 'sort_order' => 4, 'created_at' => now(), 'updated_at' => now()],
            ['job_order_id' => $jo1->id, 'item_name' => 'Besi Hollow 20x40', 'quantity' => 13, 'unit' => 'Batang', 'sort_order' => 5, 'created_at' => now(), 'updated_at' => now()],
            ['job_order_id' => $jo1->id, 'item_name' => 'Ceiling Shell Zinc', 'quantity' => 2, 'unit' => 'Pcs', 'sort_order' => 6, 'created_at' => now(), 'updated_at' => now()],
            ['job_order_id' => $jo1->id, 'item_name' => 'Cat Khalit Hitam', 'quantity' => 1, 'unit' => 'Pcs', 'sort_order' => 7, 'created_at' => now(), 'updated_at' => now()],
            ['job_order_id' => $jo1->id, 'item_name' => 'Thiner', 'quantity' => 1, 'unit' => 'Pcs', 'sort_order' => 8, 'created_at' => now(), 'updated_at' => now()],
        ]);
 
        // JO Kritis
        $jo2 = JobOrder::create([
            'job_number'               => 'EFS/005/06/2025',
            'origin_department_id'     => $qc->id,
            'destination_department_id'=> $eng->id,
            'created_by'               => User::where('email', 'admin.ga@gt.com')->first()->id,
            'job_description'          => 'Perbaikan mesin press line 3 - URGENT, produksi terhenti.',
            'job_date'                 => now()->toDateString(),
            'urgency_level'            => 4,
            'target_date'              => now()->addDays(1),
            'priority_score'           => 410,
            'status'                   => 'in_queue',
            'submitted_to_destination_at' => now()->subHour(),
        ]);
        $jo2->jobTypes()->attach($typeModification->id);
        $jo2->jobPurposes()->attach($purposeSafety->id);
 
        JobOrderItem::insert([
            ['job_order_id' => $jo2->id, 'item_name' => 'Bearing 6205 2RS', 'quantity' => 2, 'unit' => 'Pcs', 'sort_order' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['job_order_id' => $jo2->id, 'item_name' => 'V-Belt A52', 'quantity' => 4, 'unit' => 'Pcs', 'sort_order' => 2, 'created_at' => now(), 'updated_at' => now()],
        ]);
 
        // JO Sedang (Dalam Progress)
        $jo3 = JobOrder::create([
            'job_number'               => 'GA/001/06/2025',
            'origin_department_id'     => $ga->id,
            'destination_department_id'=> $eng->id,
            'created_by'               => User::where('email', 'admin.ga@gt.com')->first()->id,
            'job_description'          => 'Pembuatan rak penyimpanan gudang spare part area workshop.',
            'job_date'                 => now()->subDays(3)->toDateString(),
            'urgency_level'            => 2,
            'target_date'              => now()->addDays(14),
            'priority_score'           => 200,
            'status'                   => 'in_progress',
            'submitted_to_destination_at' => now()->subDays(2),
        ]);
        $jo3->jobTypes()->attach($typeNewCreation->id);
        $jo3->jobPurposes()->attach($purposeNewProd->id);
 
        JobOrderItem::insert([
            ['job_order_id' => $jo3->id, 'item_name' => 'Besi Siku 40x40', 'quantity' => 20, 'unit' => 'Batang', 'sort_order' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['job_order_id' => $jo3->id, 'item_name' => 'Cat Besi Primer', 'quantity' => 2, 'unit' => 'Kaleng', 'sort_order' => 2, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
