<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder {
    public function run(): void {
        foreach (['admin','operations','buyer','viewer'] as $r) Role::firstOrCreate(['name'=>$r,'guard_name'=>'web']);
    }
}
