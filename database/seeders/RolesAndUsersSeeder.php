<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Models\User;

class RolesAndUsersSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // create roles
        $roleSuperAdmin = Role::create(['name' => 'Super-Admin']);
        $roleAgent = Role::create(['name' => 'Agent']);
        $roleAthlete = Role::create(['name' => 'Athlete_Client']);
        $roleClub = Role::create(['name' => 'Club_Partenaire']);
        $roleSponsor = Role::create(['name' => 'Marque_Sponsor']);

        // create admin user
        $admin = User::firstOrCreate([
            'email' => 'admin@sore-sports.com'
        ], [
            'name' => 'Admin SSM',
            'password' => bcrypt('Prodesk@2965'),
        ]);
        $admin->assignRole($roleSuperAdmin);

        // create agent
        $agent = User::firstOrCreate([
            'email' => 'agent@sore-sports.com'
        ], [
            'name' => 'Marc Leroy',
            'password' => bcrypt('Prodesk@2965'),
        ]);
        $agent->assignRole($roleAgent);

        // create athlete demo
        $athlete = User::firstOrCreate([
            'email' => 'thomas@exemple.com'
        ], [
            'name' => 'Thomas Girard',
            'password' => bcrypt('Prodesk@2965'),
        ]);
        $athlete->assignRole($roleAthlete);
    }
}
