<?php
require_once "config.php"; // $connection should be initialized here

header('Content-Type: application/json');

if (isset($_POST['user_name'], $_POST['email'], $_POST['password'], $_POST['signup'])) {
    $user_name = mysqli_real_escape_string($connection, $_POST['user_name']);
    $email = mysqli_real_escape_string($connection, $_POST['email']);
    $password = mysqli_real_escape_string($connection, $_POST['password']);

    // Check if user already exists
    $checkQuery = "SELECT * FROM users WHERE email = '$email'";
    $checkResult = mysqli_query($connection, $checkQuery);

    if (mysqli_num_rows($checkResult) > 0) {
        echo json_encode([
            "status" => "error",
            "message" => "Email is already registered"
        ]);
        exit;
    }

    // Hash the password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Insert the user
    $insertQuery = "INSERT INTO users (name, email, password) VALUES ('$user_name', '$email', '$hashedPassword')";
    $insertResult = mysqli_query($connection, $insertQuery);

    if ($insertResult) {
        echo json_encode([
            "status" => "success",
            "message" => "Registration successful. Welcome!",
            "green" => true
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Failed to register user"
        ]);
    }
} else {
    echo json_encode([
        "status" => "error",
        "message" => "All fields are required"
    ]);
}
?>
