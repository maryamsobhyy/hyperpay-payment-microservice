<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class TenantRolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $collection = collect([
            'role',
            'user',
            'ad',
            'lookup',
            'organization',
            'package',
            'subscription',
            'support',
            'package',
            'translation',
            'notification',
            'notification message',
            'area',
            'city',
            'invoice',
            'setting',
            'campaign',
            'report',
            'transactions',

        ]);

        if(tenant('id') != null){
            $collection = $collection->merge([
                'entity',
                'mission',
                'employee',
                'group',
                'branch',
                'mission',
                'checklist',
            ]);
        }

        $collection->each(function ($item, $key) {
            $itemExist = Permission::where('name', 'view_' . $item)->orWhere('name', 'create_' . $item)->first();

            if (!$itemExist) {
                $ids = [];


                if($item == 'notification')     {
                    // create permissions for each collection item
                    $p_view = Permission::create(['name' => 'view_' . $item ]);



                    $p_receive = Permission::create(['name' => 'receive_' . $item ]);

                    $p_delete = Permission::create(['name' => 'delete_' . $item ]);
                    $ids[] = $p_view->id;
                    $ids[] = $p_receive->id;
                    $ids[] = $p_delete->id;


                }elseif ($item == 'report') {
                    // create permissions for each collection item
                    $p_view = Permission::create(['name' => 'view_' . $item]);
                    $p_download = Permission::create(['name' => 'download_' . $item]);
                    $ids[] = $p_view->id;
                    $ids[] = $p_download->id;

                }else {
                    // create permissions for each collection item
                    $p_view = Permission::create(['name' => 'view_' . $item]);

                    $p_create = Permission::create(['name' => 'create_' . $item]);

                    $p_update = Permission::create(['name' => 'update_' . $item]);

                    $p_delete = Permission::create(['name' => 'delete_' . $item]);

                    $ids[] = $p_view->id;
                    $ids[] = $p_create->id;
                    $ids[] = $p_update->id;
                    $ids[] = $p_delete->id;
                }

                //create model
                $module = \App\Models\Module::create(['name' => $item, 'display_name' => 'module_' . $item]);

                $module->permissions()->attach($ids);
            }
        });

        $owner_role = Role::firstOrCreate(['name' => 'super-admin'])->syncPermissions(Permission::all());

        if(User::count() > 0){
            $user = User::findOrFail(1);
            $user->syncRoles($owner_role)->syncPermissions(Permission::all());
        }
        \Artisan::call('optimize:clear');
    }
}
