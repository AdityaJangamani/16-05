<?php
$host = 'localhost';
$user = 'root'; // default XAMPP user
$pass = '';     // default XAMPP password
$db   = 'hr_ai_system';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    // Set PDO error mode to exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Set default fetch mode to associative array
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    // Log the real error server-side; never expose it to the browser
    error_log("Database Connection failed: " . $e->getMessage());
    http_response_code(503);
    echo "<!DOCTYPE html><html><head><title>Service Unavailable</title></head>
          <body style='font-family:sans-serif;text-align:center;padding:4rem;'>
          <h1>Service Temporarily Unavailable</h1>
          <p>We are unable to connect to the database. Please try again later.</p>
          </body></html>";
    exit();
}
?>

