<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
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
      ],
      [
        'name' => 'Staf BAAK',
        'email' => 'baak@example.test',
        'password' => Hash::make('Password123!'),
        'role' => 'BAAK',
        'nim' => null,
        'prodi' => null,
      ],
      [
        'name' => 'Staf HRD',
        'email' => 'hrd@example.test',
        'password' => Hash::make('Password123!'),
        'role' => 'HRD',
        'nim' => null,
        'prodi' => null,
      ],
      [
        'name' => 'Nabila Putri Rahma',
        'email' => 'mahasiswa@example.test',
        'password' => Hash::make('Password123!'),
        'role' => 'MAHASISWA',
        'nim' => '230101045',
        'prodi' => 'S1 Keperawatan',
      ],
    ];

    foreach ($users as $data) {
      User::updateOrCreate(
        ['email' => Str::lower($data['email'])],
        [
          'name' => $data['name'],
          'password' => $data['password'],
          'role' => $data['role'],
          'nim' => $data['nim'],
          'prodi' => $data['prodi'],
        ]
      );
    }
  }
}