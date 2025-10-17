<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use CodeIgniter\I18n\Time;

class AdminSeeder extends Seeder
{
    public function run()
    {
        // Get admin credentials from environment or use defaults
        $adminEmail = getenv('ADMIN_EMAIL') ?: 'admin@familydirectory.com';
        $adminPassword = getenv('ADMIN_PASSWORD') ?: 'admin123';
        
        $hashedPassword = password_hash($adminPassword, PASSWORD_BCRYPT);
        
        $data = [
            'firstname' => 'Admin',
            'middlename' => '',
            'lastname' => 'User',
            'email' => $adminEmail,
            'password' => $hashedPassword,
            'whatsapp_number' => '1234567890',
            'contact_number' => '1234567890',
            'role' => 'admin',
            'address' => 'System Generated Admin',
            'branch' => 'Head Office',
            'sub_branch' => 'Administration',
            'approved_by' => 0,
            'created_at' => Time::now(),
        ];

        // Using Query Builder
        $this->db->table('users')->insert($data);
        
        echo "Admin user created successfully.\n";
        echo "Email: " . $adminEmail . "\n";
        echo "Password: " . $adminPassword . "\n";
        echo "IMPORTANT: Please change this password after first login!\n";
    }
}
