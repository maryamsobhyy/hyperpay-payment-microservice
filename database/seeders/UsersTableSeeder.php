<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $data = [
            ['name' => 'Admin', 'email' => 'admin@admin.dev', 'jop' => 'Developer', 'phone' => '+20134501165'],
            ['name' => 'Ahmed', 'email' => 'ahmed@admin.dev', 'jop' => 'Designer', 'phone' => '+20123456789'],
            ['name' => 'Mohamed', 'email' => 'mohamed@admin.dev', 'jop' => 'Supervisor', 'phone' => '+20100011001'],
        ];

        foreach ($data as $row_key => $row) {
            if (! User::getBy('email', $row['email'])) {
                $resource = User::create([
                    'uuid' => (string) \Illuminate\Support\Str::uuid(),
                    'name' => $row['name'],
                    'email' => $row['email'],
                    'jop' => $row['jop'],
                    'phone' => $row['phone'],
                    'password' => Hash::make('12345678'),
                ]);
            }
        }
    }
}
