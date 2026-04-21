<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Spatie\Permission\Models\Role;


class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = ['Admin', 'User'];
        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role, 'guard_name' => 'web']);
        }
        $permissions = [
            'create-documents','update-documents','read-documents','delete-documents',
            'create-broadcast','update-broadcast','read-broadcast','delete-broadcast',
            'read-logchatbot','delete-logchatbot','live-chat','chatbot', 'accept-livechat',
            'end-livechat','delete-livechat'
        ];
        
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        $adminRole = Role::findByName('Admin');
        $adminRole->givePermissionTo(Permission::all());  

        $userRole = Role::findByName('User');
        $userRole->givePermissionTo(['chatbot', 'live-chat']);  

        $adminUser = User::create([
            'name' => 'Admin',
            'username' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('password123'),
            'whatsapp' => '087711056064',
        ]);
        $adminUser->assignRole('Admin'); 

        $calonjamaahUser = User::create([
            'name' => 'Siti',
            'username' => 'siti',
            'email' => 'siti@gmail.com',
            'password' => bcrypt('password123'),
            'whatsapp' => '087711056065',
        ]);
        $calonjamaahUser->assignRole('User'); 
        
    }
}
