<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class PortalUserSeeder extends Seeder
{
  public function run(): void
  {
    $users = [
      [
        'name' => 'Admin Portal',
        'email' => 'admin@example.test',
        'password' => Hash::make('Password123!'),
        'role' => 'ADMIN',
        'nim' => null,
        'prodi' => null,
        'gender' => null,
        'birth_place' => null,
        'birth_date' => null,
        'nik' => null,
        'address' => null,
        'department' => null,
        'class_name' => null,
        'semester' => null,
        'active_date' => null,
      ],
      [
        'name' => 'Staf BAAK',
        'email' => 'baak@example.test',
        'password' => Hash::make('Password123!'),
        'role' => 'BAAK',
        'nim' => null,
        'prodi' => null,
        'gender' => null,
        'birth_place' => null,
        'birth_date' => null,
        'nik' => null,
        'address' => null,
        'department' => null,
        'class_name' => null,
        'semester' => null,
        'active_date' => null,
      ],
      [
        'name' => 'Staf HRD',
        'email' => 'hrd@example.test',
        'password' => Hash::make('Password123!'),
        'role' => 'HRD',
        'nim' => null,
        'prodi' => null,
        'gender' => null,
        'birth_place' => null,
        'birth_date' => null,
        'nik' => null,
        'address' => null,
        'department' => null,
        'class_name' => null,
        'semester' => null,
        'active_date' => null,
      ],
      [
        'name' => 'Nabila Putri Rahma',
        'email' => 'mahasiswa@example.test',
        'password' => Hash::make('Password123!'),
        'role' => 'MAHASISWA',
        'nim' => '230101045',
        'prodi' => 'S1 Keperawatan',
        'gender' => 'Perempuan',
        'birth_place' => 'Malang',
        'birth_date' => '2004-08-17',
        'nik' => '3573015708040001',
        'address' => 'Jl. Cendrawasih No. 14, Lowokwaru, Kota Malang',
        'department' => 'Keperawatan',
        'class_name' => '7A',
        'semester' => 7,
        'active_date' => '2026-08-24',
      ],
    ];

    $optionalUserCols = [
      'gender',
      'birth_place',
      'birth_date',
      'nik',
      'address',
      'department',
      'class_name',
      'semester',
      'active_date',
    ];

    foreach ($users as $data) {
      $payload = [
        'name' => $data['name'],
        'password' => $data['password'],
        'role' => $data['role'],
        'nim' => $data['nim'],
        'prodi' => $data['prodi'],
      ];

      foreach ($optionalUserCols as $col) {
        if (Schema::hasColumn('users', $col)) {
          $payload[$col] = $data[$col];
        }
      }

      User::updateOrCreate(
        ['email' => Str::lower($data['email'])],
        $payload
      );
    }

    $this->seedAcademicYears();
    $this->seedOfficials();
  }

  private function seedAcademicYears(): void
  {
    if (!Schema::hasTable('academic_years')) {
      return;
    }

    $now = now();
    $years = [
      ['label' => '2025/2026', 'term' => 'Genap', 'is_active' => false],
      ['label' => '2026/2027', 'term' => 'Ganjil', 'is_active' => true],
    ];

    foreach ($years as $year) {
      DB::table('academic_years')->updateOrInsert(
        ['label' => $year['label']],
        [
          'term' => $year['term'],
          'is_active' => $year['is_active'],
          'updated_at' => $now,
          'created_at' => $now,
        ]
      );
    }
  }

  private function seedOfficials(): void
  {
    if (!Schema::hasTable('officials')) {
      return;
    }

    $now = now();
    $officials = [
      [
        'role_key' => 'WAKET_3',
        'name' => 'Ns. Hendra Wijaya, M.Kep.',
        'nidn_nip' => '0715048201',
        'position' => 'Wakil Ketua III Bidang Kemahasiswaan',
        'institution' => 'STIKes Kendedes Malang',
        'prodi' => null,
        'is_active' => true,
      ],
      [
        'role_key' => 'KAPRODI',
        'name' => 'Dr. Ratna Kusuma, S.Kep., Ns., M.Kep.',
        'nidn_nip' => '0720097902',
        'position' => 'Ketua Program Studi S1 Keperawatan',
        'institution' => 'STIKes Kendedes Malang',
        'prodi' => 'S1 Keperawatan',
        'is_active' => true,
      ],
      [
        'role_key' => 'KETUA',
        'name' => 'Nama Ketua (contoh)',
        'nidn_nip' => '0700000000',
        'position' => 'Ketua STIKes Kendedes Malang',
        'institution' => 'STIKes Kendedes Malang',
        'prodi' => null,
        'is_active' => true,
      ],
    ];

    foreach ($officials as $official) {
      // Nama yang sudah diisi Admin tidak ditimpa data contoh.
      if (DB::table('officials')->where('role_key', $official['role_key'])->where('prodi', $official['prodi'])->exists()) {
        continue;
      }
      DB::table('officials')->updateOrInsert(
        [
          'role_key' => $official['role_key'],
          'prodi' => $official['prodi'],
        ],
        [
          'name' => $official['name'],
          'nidn_nip' => $official['nidn_nip'],
          'position' => $official['position'],
          'institution' => $official['institution'],
          'is_active' => $official['is_active'],
          'updated_at' => $now,
          'created_at' => $now,
        ]
      );
    }
  }
}