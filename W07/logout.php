<?php
require_once __DIR__ . "/includes/auth.php";
if ($_SERVER["REQUEST_METHOD"] !== "POST" || !validCsrfToken()) {
    http_response_code(400);
    exit("Invalid request");
}

$_SESSION = array();
$params = session_get_cookie_params();
setcookie(session_name(), "", array(
    "expires" => time() - 3600,
    "path" => $params["path"],
    "domain" => $params["domain"],
    "secure" => $params["secure"],
    "httponly" => $params["httponly"],
    "samesite" => $params["samesite"]
));
session_destroy();
header("Location: login.php", true, 303);
exit;