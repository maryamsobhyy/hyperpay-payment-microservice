<?php

namespace Database\Seeders;

use App\Models\MissionReviewStatus;
use Illuminate\Database\Seeder;

class TenantDatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {

        $this->call(TenantPermissionTableSeeder::class);
        $this->call(TenantRolesSeeder::class);
        $this->call(ProductivityLookupSeeder::class);
        $this->call(MissionStatusSeeder::class);
        $this->call(NotificationKeySeeder::class);
        $this->call(MissionReviewStatusSeeder::class);
        //$this->call(CitiesSeeder::class);
    }
}
