<?php
// tells the browser JSON is coming
header('Content-Type: application/json');

require_once __DIR__ . '/db.php';

$username = trim(filter_input(INPUT_GET, 'username') ?? '');

if($username === ''){
    echo json_encode(['available' => false, 'message' => "Username is required."]);
    exit; // stops PHP from running the next checks and database query
} elseif (str_contains($username, '@')){
    echo json_encode(['available' => false, 'message' => "Username cannot contain '@'."]);
    exit; 
} elseif (strlen($username) > 50){
    echo json_encode(['available' => false, 'message' => "Username must be 50 characters or fewer."]);
    exit;
}

// Check if username already exists using a prepared statement
$stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE username = ?");
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);

// Checks if username is available or not
$taken = mysqli_stmt_num_rows($stmt) > 0;   // true if a user already has this name
mysqli_stmt_close($stmt);

if ($taken) {
    echo json_encode(['available' => false, 'message' => 'Username is taken.']);
} else {
    echo json_encode(['available' => true, 'message' => 'Username is available.']);
}
