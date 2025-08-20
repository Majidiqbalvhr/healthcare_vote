<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "health_care";
$projectPath='healthcare_vote_assignment';
$baseUrl = $_SERVER['REQUEST_SCHEME'] . '://' . $_SERVER['HTTP_HOST'].'/'.$projectPath;

// Define Global Variables
if (!defined('BASE_URL')) {
    define("BASE_URL", $baseUrl);
}
if (!defined('UPLOADS_DIR')) {
    define("UPLOADS_DIR", $_SERVER['DOCUMENT_ROOT'] . "/" . $projectPath . "/uploads/");
}
if (!defined('MAX_UPLOAD_SIZE')) {
    define("MAX_UPLOAD_SIZE", 2 * 1024 * 1024); // 2MB max file size
}


$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (!function_exists('asset')) {
    function asset($path)
    {
        global $baseUrl;
        return $baseUrl . '/assets/' . $path;
    }
}

if (!function_exists('uploadPath')) {
    function uploadPath($path)
    {
        global $baseUrl;
        return $baseUrl . '/uploads/' . $path;
    }
}

if (!function_exists('path')) {
    function path($path)
    {
        global $baseUrl;
        return $baseUrl . '/' . $path;
    }
}