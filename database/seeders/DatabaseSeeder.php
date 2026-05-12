<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // \App\Models\User::factory(10)->create();

        $this->call(LookupsTableSeeder::class);
        $this->call(UsersTableSeeder::class);
        $this->call(TenantPermissionTableSeeder::class);
        $this->call(TenantRolesSeeder::class);
        $this->call(CountryCodeLookupsSeeder::class);
        $this->call(CitiesSeeder::class);
        $this->call(ProductivityLookupSeeder::class);
        $this->call(SettingsSeeder::class);
    }
}
