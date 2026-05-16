<?php

namespace App\Controllers;

use Framework\Database;

class ListingController
{
    protected $db;

    public function __construct()
    {
        $config = require basePath('config/db.php');
        $this->db = new Database($config);
    }

    /**
     * Display all listings
     */
    public function index($params = [])
    {
        // Get all listings from database
        $listings = $this->db->conn->query("SELECT * FROM listings")->fetchAll(\PDO::FETCH_OBJ);

        loadView('listings/index', [
            'listings' => $listings
        ]);
    }

    /**
     * Show create listing form
     */
    public function create($params = [])
    {
        loadView('listings/create');
    }

    /**
     * Show single listing
     */
    public function show($params = [])
    {
        // Get ID from params
        $id = $params['id'] ?? null;

        if (!$id) {
            \App\Controllers\ErrorController::notFound('Listing not found');
            return;
        }

        // Get single listing from database
        $queryParams = ['id' => $id];
        $listing = $this->db->query("SELECT * FROM listings WHERE id = :id", $queryParams)->fetch(\PDO::FETCH_OBJ);

        // Check if listing exists
        if (!$listing) {
            \App\Controllers\ErrorController::notFound('Listing not found');
            return;
        }

        loadView('listings/show', [
            'listing' => $listing
        ]);
    }
}
