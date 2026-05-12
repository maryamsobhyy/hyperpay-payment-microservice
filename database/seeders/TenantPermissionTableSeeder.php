<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class TenantPermissionTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        $login = Permission::where('name','login-admin')->first();

        if(!$login ){
            Permission::updateOrCreate([
                'name' => 'login-admin'
            ],['name' => 'login-admin']);
        }

        $owner_role = Role::firstOrCreate(['name' => 'super-admin'])->syncPermissions(Permission::all());

        if(User::count() > 0){
            $user = User::findOrFail(1);
            $user->syncRoles($owner_role)->syncPermissions(Permission::all());
        }

        \Artisan::call('optimize:clear');

    }
}
