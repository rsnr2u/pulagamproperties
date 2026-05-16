<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class FixAdmin extends BaseCommand
{
    protected $group       = 'Admin';
    protected $name        = 'admin:fix';
    protected $description = 'Fixes the admin user password.';

    public function run(array $params)
    {
        $db = \Config\Database::connect();
        $username = 'admin@lumina.com';
        $password = password_hash('admin123', PASSWORD_DEFAULT);

        $user = $db->table('users')->where('username', $username)->get()->getRow();

        if ($user) {
            $db->table('users')->where('id', $user->id)->update([
                'password' => $password
            ]);
            CLI::write('Admin password updated successfully!', 'green');
        } else {
            // Check by email
            $user = $db->table('users')->where('email', $username)->get()->getRow();
            if ($user) {
                $db->table('users')->where('id', $user->id)->update([
                    'username' => $username,
                    'password' => $password
                ]);
                CLI::write('Admin user updated (username was different)!', 'green');
            } else {
                $db->table('users')->insert([
                    'username' => $username,
                    'email'    => $username,
                    'password' => $password,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);
                CLI::write('Admin user created successfully!', 'green');
            }
        }
    }
}
