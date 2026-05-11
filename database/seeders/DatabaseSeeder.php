<?php

namespace Database\Seeders;

use App\Enums\AttendanceStatus;
use App\Enums\UserStatus;
use App\Models\Attendance;
use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $classes = collect([
            'X IPA 1',
            'XI IPS 2',
            'XII TKJ 1',
        ])->map(fn (string $name) => SchoolClass::query()->create(['name' => $name]));

        $superadmin = User::factory()->superadmin()->create([
            'name' => 'Super Admin',
            'email' => 'admin@smartschool.test',
        ]);

        $teacher = User::factory()->teacher()->active()->create([
            'name' => 'Guru Wali',
            'email' => 'guru@smartschool.test',
            'nip' => '198812122019031001',
        ]);

        $student = User::factory()->student()->active()->create([
            'name' => 'Siswa Demo',
            'email' => 'siswa@smartschool.test',
            'nis' => '20260001',
            'class_id' => $classes->first()->id,
        ]);

        Attendance::query()->create([
            'user_id' => $student->id,
            'date' => today()->subDay()->toDateString(),
            'time' => '07:15:00',
            'status' => AttendanceStatus::Present,
            'source' => 'seed',
        ]);

        Attendance::query()->create([
            'user_id' => $student->id,
            'date' => today()->toDateString(),
            'time' => '07:18:00',
            'status' => AttendanceStatus::Late,
            'source' => 'seed',
        ]);
    }
}
