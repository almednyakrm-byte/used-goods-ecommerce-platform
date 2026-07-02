<?php
require_once 'db.php';

// Initialize the database connection
$dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME;
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];
$pdo = new PDO($dsn, DB_USER, DB_PASSWORD, $options);

// Function to validate and sanitize user input
function validateInput($input) {
    return trim(htmlspecialchars($input));
}

// Function to check if the user is logged in
function isLoggedIn() {
    if (isset($_SESSION['user_id'])) {
        return true;
    }
    return false;
}

// Function to check if the user is an admin
function isAdmin() {
    if (isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin') {
        return true;
    }
    return false;
}

// Handle GET requests
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    // Check if the user is logged in
    if (!isLoggedIn()) {
        http_response_code(401);
        echo json_encode(['message' => 'You must be logged in to perform this action.']);
        exit;
    }

    // Retrieve all users
    $stmt = $pdo->prepare('SELECT * FROM users');
    $stmt->execute();
    $users = $stmt->fetchAll();

    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($users);
}

// Handle POST requests
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Check if the user is logged in
    if (!isLoggedIn()) {
        http_response_code(401);
        echo json_encode(['message' => 'You must be logged in to perform this action.']);
        exit;
    }

    // Get the input data
    $input = json_decode(file_get_contents('php://input'), true);

    // Validate and sanitize the input data
    $name = validateInput($input['name']);
    $email = validateInput($input['email']);
    $password = validateInput($input['password']);

    // Check if the input data is valid
    if (empty($name) || empty($email) || empty($password)) {
        http_response_code(400);
        echo json_encode(['message' => 'Please fill in all fields.']);
        exit;
    }

    // Insert the new user into the database
    $stmt = $pdo->prepare('INSERT INTO users (name, email, password) VALUES (:name, :email, :password)');
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':password', $password);
    $stmt->execute();

    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'User created successfully.']);
}

// Handle PUT requests
if ($_SERVER['REQUEST_METHOD'] == 'PUT') {
    // Check if the user is logged in and an admin
    if (!isLoggedIn() || !isAdmin()) {
        http_response_code(401);
        echo json_encode(['message' => 'You must be an admin to perform this action.']);
        exit;
    }

    // Get the input data
    $input = json_decode(file_get_contents('php://input'), true);

    // Validate and sanitize the input data
    $id = validateInput($input['id']);
    $name = validateInput($input['name']);
    $email = validateInput($input['email']);

    // Check if the input data is valid
    if (empty($id) || empty($name) || empty($email)) {
        http_response_code(400);
        echo json_encode(['message' => 'Please fill in all fields.']);
        exit;
    }

    // Update the user in the database
    $stmt = $pdo->prepare('UPDATE users SET name = :name, email = :email WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':email', $email);
    $stmt->execute();

    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'User updated successfully.']);
}

// Handle DELETE requests
if ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
    // Check if the user is logged in and an admin
    if (!isLoggedIn() || !isAdmin()) {
        http_response_code(401);
        echo json_encode(['message' => 'You must be an admin to perform this action.']);
        exit;
    }

    // Get the input data
    $input = json_decode(file_get_contents('php://input'), true);

    // Validate and sanitize the input data
    $id = validateInput($input['id']);

    // Check if the input data is valid
    if (empty($id)) {
        http_response_code(400);
        echo json_encode(['message' => 'Please fill in all fields.']);
        exit;
    }

    // Delete the user from the database
    $stmt = $pdo->prepare('DELETE FROM users WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'User deleted successfully.']);
}