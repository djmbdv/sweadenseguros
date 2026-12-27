<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $adminEmail = trim((string) env('app.adminEmail'));
        $adminPassword = (string) env('app.adminPassword');

        if ($adminEmail === '' || $adminPassword === '') {
            throw new \RuntimeException(
                'app.adminEmail y app.adminPassword son obligatorios para crear el usuario administrador.'
            );
        }

        $data = [
            'name'       => (string) env('app.adminName', 'Administrador'),
            'user'       => $adminEmail,
            'password'   => password_hash($adminPassword, PASSWORD_DEFAULT),
            'created_at' => date('Y-m-d H:i:s'),
        ];

        $existingUser = $this->db->table('users')
            ->where('user', $data['user'])
            ->get()
            ->getFirstRow('array');

        if ($existingUser === null) {
            $this->db->table('users')->insert($data);
        }
    }
}
