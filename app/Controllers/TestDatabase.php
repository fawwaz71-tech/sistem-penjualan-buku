<?php

namespace App\Controllers;

use Config\Database;

class TestDatabase extends BaseController
{
    public function index()
    {
        try {
            $db = Database::connect();
            $db->initialize();
            $name = $db->getDatabase();
            $db->query('SELECT 1');
            return 'Koneksi PostgreSQL berhasil! Database: ' . esc($name);
        } catch (\Throwable $e) {
            return 'Koneksi database gagal: ' . esc($e->getMessage());
        }
    }
}
