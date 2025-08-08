<?php
header('Content-Type: application/json');

try {
    // Include database connection
    require 'db.php';
    
    if($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Get and sanitize input
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        
        // Validate input
        if(empty($name) || empty($email) || empty($password)) {
            throw new Exception('All fields are required');
        }
        
        if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception('Invalid email format');
        }
        
        // Hash password before storing
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        // Prepare and execute statement
        $stmt = $mysqli->prepare("INSERT INTO form (name, email, password) VALUES (?, ?, ?)");
        if(!$stmt) {
            throw new Exception('Prepare failed: ' . $mysqli->error);
        }
        
        $stmt->bind_param("sss", $name, $email, $hashed_password);
        
        if($stmt->execute()) {
            http_response_code(201);
            echo json_encode([
                'success' => true,
                'message' => 'User registered successfully',
                'user' => [
                    'name' => $name,
                    'email' => $email
                ]
            ]);
        } else {
            throw new Exception('Execute failed: ' . $stmt->error);
        }
        
        $stmt->close();
        $mysqli->close();
    } else {
        http_response_code(405);
        echo json_encode([
            'success' => false,
            'error' => 'Method not allowed'
        ]);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}