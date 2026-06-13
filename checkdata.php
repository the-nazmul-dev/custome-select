<?php

include "db.php";


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';
    $age = $_POST['age'] ?? '';

    // Validate input 
    if (empty($id) || empty($age)) {
        echo json_encode(['status' => 'error', 'message' => 'Customer Name and Age are required.']);
        exit;
    }
 
    // Prepare and execute the query to check data
    $stmt = $mysqli->prepare("SELECT * FROM `users` WHERE `id` = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result(); 

    if ($result->num_rows > 0) {
        echo json_encode(['status' => 'success', 'message' => $result->fetch_assoc()]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'No matching data found.']);
    }
} 