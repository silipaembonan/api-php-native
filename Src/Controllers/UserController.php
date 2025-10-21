<?php
namespace Src\Controllers;

class UserController {

    public function index() {
        echo json_encode([
            "success" => true,
            "data" => [
                ["id" => 1, "name" => "Sili", "email" => "sili@example.com"],
                ["id" => 2, "name" => "Paembonan", "email" => "paembonan@example.com"]
            ]
        ]);
    }

    public function show($id) {
        echo json_encode([
            "success" => true,
            "data" => ["id" => $id, "name" => "User $id"]
        ]);
    }
}