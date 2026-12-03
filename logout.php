<?php
session_start();
session_unset(); // unsets the session
// deletes the session cookie
$params = session_get_cookie_params();
setcookie(session_name(),
    '',
    time() - 42000,
    $params['path'], 
    $params['domain'], 
    $params['secure'], 
    $params['httponly']
);
session_destroy(); // delete the session on the server

$param = [
    'message' => 'You have been logged out'
];

$queryString = http_build_query($param);

header("Location: index.php?" . $queryString);
exit();
