<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run()
    {
        $data = [
            'username' => 'admin@lumina.com',
            'email'    => 'admin@lumina.com',
            'password' => password_hash('admin123', PASSWORD_DEFAULT),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        // Simple query
        $db = \Config\Database::connect();
        $builder = $db->table('users');
        
        // Check if exists
        $user = $builder->where('username', 'admin@lumina.com')->get()->getRow();
        
        if (!$user) {
            $builder->insert($data);
        } else {
            $builder->where('id', $user->id)->update([
                'password' => $data['password'],
                'updated_at' => $data['updated_at']
            ]);
        }
    }
}
