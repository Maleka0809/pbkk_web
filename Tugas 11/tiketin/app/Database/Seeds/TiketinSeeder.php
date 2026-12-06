<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class TiketinSeeder extends Seeder
{
    public function run()
    {
        // Default roles & demo accounts seeded via db_tiketin.sql
        $this->db->table('activity_logs')->insert([
            'user_id'     => 1,
            'activity'    => 'DB_SEED',
            'description' => 'TiketinSeeder executed via CodeIgniter 4 Spark CLI.',
            'ip_address'  => '127.0.0.1',
            'created_at'  => date('Y-m-d H:i:s'),
        ]);
    }
}
