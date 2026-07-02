<?php
// Import the database connection file
require_once 'db.php';

// Initialize the database connection
$pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PASSWORD);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Function to validate user role
function validateUserRole($role) {
    // For this example, we assume the user role is stored in a session variable
    if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== $role) {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }
}

// Handle GET requests
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Validate user role (logged-in users only)
    validateUserRole('user');

    // Prepare the SQL query
    $stmt = $pdo->prepare('SELECT * FROM products');

    // Execute the query
    $stmt->execute();

    // Fetch the results
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Set the HTTP response headers
    header('Content-Type: application/json');
    http_response_code(200);

    // Output the results
    echo json_encode($products);
}

// Handle POST requests
elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate user role (admin-only)
    validateUserRole('admin');

    // Read the input data
    $data = json_decode(file_get_contents('php://input'), true);

    // Validate the input data
    if (!isset($data['name']) || !isset($data['description']) || !isset($data['price'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid input data']);
        exit;
    }

    // Prepare the SQL query
    $stmt = $pdo->prepare('INSERT INTO products (name, description, price) VALUES (:name, :description, :price)');

    // Bind the input data to the query parameters
    $stmt->bindParam(':name', $data['name']);
    $stmt->bindParam(':description', $data['description']);
    $stmt->bindParam(':price', $data['price']);

    // Execute the query
    if ($stmt->execute()) {
        // Set the HTTP response headers
        header('Content-Type: application/json');
        http_response_code(201);

        // Output the created product ID
        echo json_encode(['id' => $pdo->lastInsertId()]);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to create product']);
    }
}

// Handle PUT requests
elseif ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    // Validate user role (admin-only)
    validateUserRole('admin');

    // Read the input data
    $data = json_decode(file_get_contents('php://input'), true);

    // Validate the input data
    if (!isset($data['id']) || !isset($data['name']) || !isset($data['description']) || !isset($data['price'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid input data']);
        exit;
    }

    // Prepare the SQL query
    $stmt = $pdo->prepare('UPDATE products SET name = :name, description = :description, price = :price WHERE id = :id');

    // Bind the input data to the query parameters
    $stmt->bindParam(':id', $data['id']);
    $stmt->bindParam(':name', $data['name']);
    $stmt->bindParam(':description', $data['description']);
    $stmt->bindParam(':price', $data['price']);

    // Execute the query
    if ($stmt->execute()) {
        // Set the HTTP response headers
        header('Content-Type: application/json');
        http_response_code(200);

        // Output a success message
        echo json_encode(['message' => 'Product updated successfully']);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to update product']);
    }
}

// Handle DELETE requests
elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    // Validate user role (admin-only)
    validateUserRole('admin');

    // Read the input data
    $data = json_decode(file_get_contents('php://input'), true);

    // Validate the input data
    if (!isset($data['id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid input data']);
        exit;
    }

    // Prepare the SQL query
    $stmt = $pdo->prepare('DELETE FROM products WHERE id = :id');

    // Bind the input data to the query parameter
    $stmt->bindParam(':id', $data['id']);

    // Execute the query
    if ($stmt->execute()) {
        // Set the HTTP response headers
        header('Content-Type: application/json');
        http_response_code(200);

        // Output a success message
        echo json_encode(['message' => 'Product deleted successfully']);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to delete product']);
    }
}

// Handle invalid request methods
else {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
}