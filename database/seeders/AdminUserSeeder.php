<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder {
  
  public function run(): void {
    User::updateOrCreate(
      // Kunci pencarian (unik)
      ['username' => 'admin4096'],

      // Data yang akan dibuat / diupdate
      [
        'name'     => 'Harry Awanda',
        'role'     => 'admin',
        'password' => Hash::make('admin4096'),
      ]
    );
  }
}