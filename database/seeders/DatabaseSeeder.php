<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\User;
use App\Models\WorkType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Work Types
        $workTypes = [
            'Backend development',
            'Frontend development',
            'Systémová integrace',
            'Testování',
            'UX/Design',
            'Analýza',
            'Projektové řízení',
        ];

        foreach ($workTypes as $workType) {
            WorkType::create([
                'name' => $workType,
                'is_active' => true,
            ]);
        }

        // Admin User
        User::create([
            'name' => 'Admin',
            'email' => 'admin@ticketing.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        // Garant User
        User::create([
            'name' => 'Karel Garant',
            'email' => 'garant@ticketing.test',
            'password' => Hash::make('password'),
            'role' => 'garant',
            'is_active' => true,
        ]);

        // Realizátoři
        User::create([
            'name' => 'Tomáš Dvořák',
            'email' => 'tomas.dvorak@agency.cz',
            'password' => Hash::make('password'),
            'role' => 'realizator',
            'phone' => '+420 777 111 222',
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Marie Procházková',
            'email' => 'marie.prochazkova@agency.cz',
            'password' => Hash::make('password'),
            'role' => 'realizator',
            'phone' => '+420 777 333 444',
            'is_active' => true,
        ]);

        // Test Company
        $company = Company::create([
            'name' => 'Test Firma s.r.o.',
            'is_active' => true,
        ]);

        // Client Users for Test Company
        User::create([
            'name' => 'Jan Novák',
            'email' => 'jan.novak@testfirma.cz',
            'password' => Hash::make('password'),
            'role' => 'client',
            'phone' => '+420 777 123 456',
            'company_id' => $company->id,
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Petra Svobodová',
            'email' => 'petra.svobodova@testfirma.cz',
            'password' => Hash::make('password'),
            'role' => 'client',
            'phone' => '+420 777 654 321',
            'company_id' => $company->id,
            'is_active' => true,
        ]);

        // Second Company
        $company2 = Company::create([
            'name' => 'Acme Corporation',
            'is_active' => true,
        ]);

        User::create([
            'name' => 'John Doe',
            'email' => 'john.doe@acme.com',
            'password' => Hash::make('password'),
            'role' => 'client',
            'company_id' => $company2->id,
            'is_active' => true,
        ]);
    }
}
