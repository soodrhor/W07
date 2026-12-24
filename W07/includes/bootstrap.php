<?php
$basePath = rtrim(str_replace("\\", "/", dirname($_SERVER["SCRIPT_NAME"])), "/") . "/";

if (session_status() === PHP_SESSION_NONE) {
    session_start(array(
        "use_strict_mode" => 1,
        "use_only_cookies" => 1,
        "cookie_path" => $basePath,
        "cookie_httponly" => true,
        "cookie_secure" => false,
        "cookie_samesite" => "Lax"
    ));
}

require_once __DIR__ . "/functions.php";

if (!isset($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

function validCsrfToken()
{
    if (!isset($_POST["csrf_token"]) || !is_string($_POST["csrf_token"])) {
        return false;
    }
    return hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"]);
}