<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run()
    {
        $data = [
            'username' => 'admin',
            'user_nama' => 'Indraprasta',
            'user_email' => 'admin@admin.com',
            'user_password' => password_hash('admin123', PASSWORD_DEFAULT),
        ];

        // Simple Queries
        // $this->db->query('INSERT INTO users (username, email) VALUES(:username:, :email:)', $data);

        // Using Query Builder
        $this->db->table('loginAdmin')->insert($data);
    }
}
