<?php
include "config.php"; // Your DB connection file
header('Content-Type: application/json');

// Only handle POST requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if all required fields are set
    if (empty($_POST['email']) || empty($_POST['otp']) || empty($_POST['password'])) {
        echo json_encode([
            "success" => false,
            "message" => "All fields are required."
        ]);
        exit;
    }

    // Sanitize and fetch inputs
    $email = mysqli_real_escape_string($connection, $_POST['email']);
    $otp = mysqli_real_escape_string($connection, $_POST['otp']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    // Validate email and OTP
    $query = "SELECT * FROM users WHERE email = '$email' AND verification_code = '$otp'";
    $result = mysqli_query($connection, $query);

    if (mysqli_num_rows($result) === 1) {
        // Update password and clear OTP
        $update = mysqli_query($connection, "UPDATE users SET password = '$password', verification_code = '000000' WHERE email = '$email'");

        if ($update) {
            echo json_encode([
                "success" => true,
                "message" => "Password reset successful. Redirecting to login..."
            ]);
        } else {
            echo json_encode([
                "success" => false,
                "message" => "Failed to update password. Please try again."
            ]);
        }
    } else {
        echo json_encode([
            "success" => false,
            "message" => "Invalid email or OTP."
        ]);
    }
} else {
    echo json_encode([
        "success" => false,
        "message" => "Invalid request method."
    ]);
}
