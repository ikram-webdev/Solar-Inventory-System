<?php
session_start();

require_once "config.php"; // Database connection
require_once "gmail.php";
header('Content-Type: application/json');
ini_set('display_errors', 0); // Prevent PHP from printing errors as HTML
ini_set('log_errors', 1);
error_reporting(E_ALL);

if (isset($_SESSION["email"])) {
    $email = $_SESSION["email"];
} else {
    echo json_encode([
        "status" => "error",
        "message" => "User not logged in"
    ]);
    exit;
}

// Sanitize input
function sanitize($data) {
    return htmlspecialchars(trim($data));
}

// Collect and sanitize POST data
$type     = isset($_POST['type']) ? sanitize($_POST['type']) : null;
$name     = isset($_POST['name']) ? sanitize($_POST['name']) : null;
$price    = isset($_POST['price']) ? floatval($_POST['price']) : null;
$units    = isset($_POST['units']) ? intval($_POST['units']) : null;
$plates   = isset($_POST['plates']) ? sanitize($_POST['plates']) : null;
$battery  = isset($_POST['battery']) ? sanitize($_POST['battery']) : null;
$invertor = isset($_POST['invertor']) ? sanitize($_POST['invertor']) : null;
$number   = isset($_POST['numberjz']) ? sanitize($_POST['numberjz']) : null;
$username = isset($_POST['usernamejz']) ? sanitize($_POST['usernamejz']) : null;
$tid      = isset($_POST['tidjz']) ? sanitize($_POST['tidjz']) : null;

// Check required fields
if ($type && $name && $price && $units && $plates && $battery && $invertor && $number && $username && $tid) {

    // Check if TID already exists
    $checkTid = $connection->prepare("SELECT id FROM plans WHERE jztid = ?");
    $checkTid->bind_param("s", $tid);
    $checkTid->execute();
    $checkTid->store_result();

    if ($checkTid->num_rows > 0) {
        echo json_encode([
            "status" => "duplicate",
            "message" => "Duplicate transaction is not allowed"
        ]);
        $checkTid->close();

        exit;
    } else {
        $checkTid->close();

        // Insert new record
        $stmt = $connection->prepare("INSERT INTO plans (email, type, name, price, units, plates, battery, invertor, jznumber, jzusername, jztid) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssisssssss", $email, $type, $name, $price, $units, $plates, $battery, $invertor, $number, $username, $tid);
        
        if ($stmt->execute()) {
            echo json_encode([
                "status" => "success",
                "message" => "Plan '$name' successfully subscribed!. Please wait confirmation email."
            ]);
            flush();
            // send mail function
            confirmationemail($email, $name, $price, $units,$plates, $username);

        } else {
            echo json_encode([
                "status" => "error",
                "message" => "Failed to book plan"
            ]);
        }

        $stmt->close();
        exit;
    }
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Missing or invalid input"
    ]);
    exit;
}

$connection->close();
?>
