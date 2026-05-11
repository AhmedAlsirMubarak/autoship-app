<?php
namespace Database\Seeders;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;


class UserSeeder extends Seeder {
    public function run(): void {
        $admin = User::firstOrCreate
        (['email'=>'admin@autoship.test'],['name'=>'Admin User',
        
        'password'=>Hash::make('password'),'email_verified_at'=>now()]);
        $admin->assignRole('admin');

        $ops = User::firstOrCreate
        (['email'=>'ops@autoship.test'],['name'=>'Operations Staff',
        
        'password'=>Hash::make('password'),'email_verified_at'=>now()]);
        $ops->assignRole('operations');

    
    }
}
