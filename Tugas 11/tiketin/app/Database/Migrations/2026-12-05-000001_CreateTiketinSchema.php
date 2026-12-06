<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTiketinSchema extends Migration
{
    public function up()
    {
        $sqlPath = ROOTPATH . 'db_tiketin.sql';
        if (is_file($sqlPath)) {
            $sql = file_get_contents($sqlPath);
            foreach (array_filter(array_map('trim', explode(';', $sql))) as $statement) {
                if ($statement !== '' && stripos($statement, 'CREATE DATABASE') === false && stripos($statement, 'DROP DATABASE') === false && stripos($statement, 'USE ') === false) {
                    $this->db->query($statement);
                }
            }
        }
    }

    public function down()
    {
        $tables = [
            'event_officers', 'activity_logs', 'payment_logs', 'check_ins',
            'e_tickets', 'payments', 'booking_items', 'bookings',
            'ticket_categories', 'events', 'event_categories', 'users', 'roles'
        ];
        $this->db->query('SET FOREIGN_KEY_CHECKS = 0');
        foreach ($tables as $table) {
            $this->forge->dropTable($table, true);
        }
        $this->db->query('SET FOREIGN_KEY_CHECKS = 1');
    }
}
