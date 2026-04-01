<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Student;
use App\Models\StudentProgress;
use Illuminate\Support\Facades\Hash;

class SampleDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Buat siswa
        $student = Student::updateOrCreate(
            ['nik' => '1234567890'],
            [
                'name' => 'Muhammad Ali',
                'class' => 'Kelas 5',
                'birth_date' => '2010-05-15'
            ]
        );

        // Buat orang tua
        $parent = User::updateOrCreate(
            ['email' => 'budi@example.com'],
            [
                'name' => 'Budi Santoso',
                'username' => $student->nik,
                'role' => 'parent',
                'password' => Hash::make('parent123')
            ]
        );

        // Update student with user_id
        $student->update(['user_id' => $parent->id]);

        // Buat progress hafalan
        StudentProgress::updateOrCreate(
            ['student_id' => $student->id, 'juz' => 1],
            [
                'detail' => 'Halaman 1-5',
                'amount' => 5,
                'date' => now()
            ]
        );

        StudentProgress::updateOrCreate(
            ['student_id' => $student->id, 'juz' => 2],
            [
                'detail' => 'Halaman 1-3',
                'amount' => 3,
                'date' => now()
            ]
        );

        // Buat data sample tambahan
        $student2 = Student::updateOrCreate(
            ['nik' => '0000000001'],
            [
                'name' => 'Fatimah Az-Zahra',
                'class' => 'Kelas 4',
                'birth_date' => '2011-03-20'
            ]
        );

        $parent2 = User::updateOrCreate(
            ['email' => 'siti@example.com'],
            [
                'name' => 'Siti Nurhaliza',
                'username' => $student2->nik,
                'role' => 'parent',
                'password' => Hash::make('parent123')
            ]
        );

        $student2->update(['user_id' => $parent2->id]);

        StudentProgress::updateOrCreate(
            ['student_id' => $student2->id, 'juz' => 1],
            [
                'detail' => 'Halaman 1-10',
                'amount' => 10,
                'date' => now()
            ]
        );

        StudentProgress::updateOrCreate(
            ['student_id' => $student2->id, 'juz' => 3],
            [
                'detail' => 'Halaman 1-7',
                'amount' => 7,
                'date' => now()
            ]
        );

        // Buat siswa ketiga
        $student3 = Student::updateOrCreate(
            ['nik' => '1122334455'],
            [
                'name' => 'Ahmad Rahman',
                'class' => 'Kelas 3',
                'birth_date' => '2012-07-10'
            ]
        );

        $parent3 = User::updateOrCreate(
            ['email' => 'rahman@example.com'],
            [
                'name' => 'Rahman Hakim',
                'username' => $student3->nik,
                'role' => 'parent',
                'password' => Hash::make('parent123')
            ]
        );

        $student3->update(['user_id' => $parent3->id]);

        StudentProgress::updateOrCreate(
            ['student_id' => $student3->id, 'juz' => 2],
            [
                'detail' => 'Halaman 1-10',
                'amount' => 10,
                'date' => now()
            ]
        );

        // Buat akun teacher
        User::updateOrCreate(
            ['email' => 'teacher@example.com'],
            [
                'name' => 'Guru Hafidz',
                'username' => 'teacher',
                'role' => 'teacher',
                'password' => Hash::make('teacher123')
            ]
        );
    }
}
