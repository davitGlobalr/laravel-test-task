<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class InitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        Role::create(['name' => 'admin']);
        Role::create(['name' => 'manager']);

        $admin = User::factory()->create([
            'name' => 'Test Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
        ]);

        $admin->assignRole('admin');

        $manager = User::factory()->create([
            'name' => 'Test Manager',
            'email' => 'manager@example.com',
            'password' => bcrypt('password'),
        ]);

        $manager->assignRole('manager');

        Customer::factory()
            ->count(10)
            ->has(Ticket::factory()->count(2))
            ->create();

    }
}
