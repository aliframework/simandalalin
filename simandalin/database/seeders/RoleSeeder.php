<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        Role::create(['name'=>'Administrator']);

        Role::create(['name'=>'Verifikator']);

        Role::create(['name'=>'Penilai']);

        Role::create(['name'=>'Kasi']);

        Role::create(['name'=>'Kabid']);

        Role::create(['name'=>'Kadishub']);

        Role::create(['name'=>'Pemohon']);

        Role::create(['name'=>'Konsultan']);
    }
}