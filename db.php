<?php
// Opens one MySQLi connection ($conn)
require_once __DIR__ . '/config.php';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// for connections
try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    $conn->set_charset('utf8mb4');

} catch (mysqli_sql_exception $ex) {
    http_response_code(500);
    exit('Database connection failed.');   // do not leak details to visitors or were cooked
}

// Small helpers so EVERY query is a MySQLi prepared statement

//$types uses mysqli_stmt_bind_param letters: s = string, i = integer, d = double

/* Run a SELECT and return all rows as an array of assoc arrays */
function db_all(mysqli $conn, string $sql, string $types = '', array $params = []): array
{
    $stmt = $conn->prepare($sql);                       // mysqli_prepare
    if ($types !== '') {
        $stmt->bind_param($types, ...$params);          // mysqli_stmt_bind_param
    }
    $stmt->execute();                                   // mysqli_stmt_execute
    $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    return $rows;
}

/* Run a SELECT and return the first row, or null */
function db_one(mysqli $conn, string $sql, string $types = '', array $params = []): ?array
{
    $rows = db_all($conn, $sql, $types, $params);
    return $rows[0] ?? null;
}

/* Run INSERT / UPDATE / DELETE and return the num of affected rows */
function db_exec(mysqli $conn, string $sql, string $types = '', array $params = []): int
{
    $stmt = $conn->prepare($sql);
    if ($types !== '') {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $affected = $stmt->affected_rows;
    $stmt->close();
    return $affected;
}
