<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            ['name' => 'Wendy Mapalad',   'username' => 'admin',     'email' => 'admin@terminaltrack.test',     'role' => 'admin'],
            ['name' => 'Juan Conductor',  'username' => 'conductor', 'email' => 'conductor@terminaltrack.test', 'role' => 'conductor'],
            ['name' => 'Maria Passenger', 'username' => 'passenger', 'email' => 'user@terminaltrack.test',      'role' => 'user'],
        ];

        foreach ($accounts as $account) {
            User::updateOrCreate(
                ['email' => $account['email']],
                $account + ['password' => 'password'] // hashed by the model cast
            );
        }

        $this->call(OperationsSeeder::class);
    }
}
