<?php
require_once __DIR__ . "/includes/bootstrap.php";
if (session_status() === PHP_SESSION_ACTIVE) {
    echo "Session active";
} else {
    echo "Session inactive";
}