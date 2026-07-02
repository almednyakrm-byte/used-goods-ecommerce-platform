<?php
require_once 'db.php';

// Initialize PDO connection
$pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PASSWORD);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Function to validate user role
function validateUserRole($role) {
    // For demonstration purposes, assume a logged-in user has a valid session
    if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role'])) {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized access']);
        exit;
    }
    if ($role === 'admin' && $_SESSION['user_role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden access']);
        exit;
    }
}

// Handle GET requests
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    validateUserRole('user');
    $stmt = $pdo->prepare('SELECT * FROM orders');
    $stmt->execute();
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($orders);
}

// Handle POST requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validateUserRole('user');
    $data = json_decode(file_get_contents('php://input'), true);
    if (!isset($data['customer_id'], $data['order_date'], $data['total'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request data']);
        exit;
    }
    $stmt = $pdo->prepare('INSERT INTO orders (customer_id, order_date, total) VALUES (:customer_id, :order_date, :total)');
    $stmt->bindParam(':customer_id', $data['customer_id']);
    $stmt->bindParam(':order_date', $data['order_date']);
    $stmt->bindParam(':total', $data['total']);
    if ($stmt->execute()) {
        http_response_code(201);
        echo json_encode(['message' => 'Order created successfully']);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to create order']);
    }
}

// Handle PUT requests
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    validateUserRole('admin');
    $data = json_decode(file_get_contents('php://input'), true);
    if (!isset($data['id'], $data['customer_id'], $data['order_date'], $data['total'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request data']);
        exit;
    }
    $stmt = $pdo->prepare('UPDATE orders SET customer_id = :customer_id, order_date = :order_date, total = :total WHERE id = :id');
    $stmt->bindParam(':id', $data['id']);
    $stmt->bindParam(':customer_id', $data['customer_id']);
    $stmt->bindParam(':order_date', $data['order_date']);
    $stmt->bindParam(':total', $data['total']);
    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode(['message' => 'Order updated successfully']);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to update order']);
    }
}

// Handle DELETE requests
if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    validateUserRole('admin');
    $data = json_decode(file_get_contents('php://input'), true);
    if (!isset($data['id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request data']);
        exit;
    }
    $stmt = $pdo->prepare('DELETE FROM orders WHERE id = :id');
    $stmt->bindParam(':id', $data['id']);
    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode(['message' => 'Order deleted successfully']);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to delete order']);
    }
}