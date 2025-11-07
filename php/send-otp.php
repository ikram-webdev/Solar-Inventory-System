<?php
header('Content-Type: application/json');

// Include your DB connection
require_once "config.php";
require_once "gmail.php";

if (!isset($_POST['email']) || empty(trim($_POST['email']))) {
    echo json_encode([
        "success" => false,
        "message" => "Email is required."
    ]);
    exit;
}

$email = mysqli_real_escape_string($connection, $_POST['email']);

// Check if user exists
$query = "SELECT `name`, `email` FROM `users` WHERE `email` = '$email' LIMIT 1";
$result = mysqli_query($connection, $query);

if (!$result || mysqli_num_rows($result) == 0) {
    echo json_encode([
        "success" => false,
        "message" => "No account found with this email."
    ]);
    exit;
}

$user = mysqli_fetch_assoc($result);

// Generate unique OTP (6-digit)
$verification_code = rand(100000, 999999);
$body = "
    <h2>Email Verification</h2>
    <p>Hi {$user['name']},</p>
    <p>Your verification code is:</p>
    <h3 style='color: #2c3e50;'>$verification_code</h3>
    <p>Please use this code to complete your password reset process.</p>
    <br>
    <p>Thanks,<br>Solar Inventory Team</p>
";

// Update the user with the verification code
$update = "UPDATE `users` SET `verification_code` = '$verification_code' WHERE `email` = '$email'";
if (mysqli_query($connection, $update)) {
    sendMail($email, $user['name'], "Verification Code", $body);
    echo json_encode([
        "success" => false,
        "message" => "Verification code send to your email address. $verification_code"
    ]);
    exit;
}

?>
