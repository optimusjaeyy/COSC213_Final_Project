<?php
session_start();
// Guard against direct GET requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit();
}

// Include database connection
require_once __DIR__ . '/db.php';

// Retrieve form inputs and validate
$login = trim($_POST['user'] ?? '');
$password = $_POST['password'] ?? '';

if ($login === '' || $password === '') {
    $param = [
        'message' => 'Invalid username or password'
    ];

    $queryString = http_build_query($param);
    
    header("Location: index.php?" . $queryString);
    exit();
}

// Query user credentials using a prepared statement
$stmt = mysqli_prepare($conn, "SELECT id, password, email, username, role FROM users WHERE username = ? OR email = ?");
mysqli_stmt_bind_param($stmt, "ss", $login, $login );
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// Check if user exists and verify password
if ($row = mysqli_fetch_assoc($result)) {
    if (password_verify($password, $row['password'])) {
        $username = $row['username'];
        $email = $row['email'];
        $id = $row['id'];
        $role = $row['role'];
        
        // gives user a brand-new session id, and their session data
        // moves over to it
        session_regenerate_id(true);

        $_SESSION['username'] = $username;
        $_SESSION['email'] = $email;
        $_SESSION['user_id'] = $id;
        $_SESSION['role'] = $role;

        mysqli_stmt_close($stmt);
        mysqli_close($conn);

        header("Location: listings.php");
        exit();
    }
}

mysqli_stmt_close($stmt);
mysqli_close($conn);

// Failed login: redirect back to login page
$param = [
    'message' => 'Invalid username or password'
];

$queryString = http_build_query($param);
    
header("Location: index.php?" . $queryString);
exit();