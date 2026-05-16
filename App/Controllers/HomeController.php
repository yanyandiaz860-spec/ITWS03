<?php

namespace App\Controllers;

use Framework\Database;

class HomeController
{
    protected $db;

    public function __construct()
    {
        $config = require basePath('config/db.php');
        $this->db = new Database($config);
    }

    public function index($params = [])
    {
        // Get listings from database (limit 6 for home page)
        $listings = $this->db->conn->query("SELECT * FROM listings ORDER BY created_at DESC LIMIT 6")->fetchAll(\PDO::FETCH_OBJ);

        loadView('home', [
            'listings' => $listings
        ]);
    }
}
