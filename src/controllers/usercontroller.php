<?php
// src/Controllers/UserController.php
class UserController {
    public function index() {
        $data = [
            ["id" => 1, "name" => "Admin"],
            ["id" => 2, "name" => "Novi"]
        ];

        header('Content-Type: application/json');
        echo json_encode(["success" => true, "data" => $data]);
    }

    public function show($params) {
        $id = $params['id'] ?? null;
        $data = ["id" => $id, "name" => "User " . $id];

        header('Content-Type: application/json');
        echo json_encode(["success" => true, "data" => $data]);
    }
}
