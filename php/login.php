<?php
session_start();
require_once "config.php"; // assumes $connection is defined

header('Content-Type: application/json');

// Check if required fields are set
if (isset($_POST['email'], $_POST['password'], $_POST['login'])) {
    $email = mysqli_real_escape_string($connection, $_POST['email']);
    $password = mysqli_real_escape_string($connection, $_POST['password']);

    // Look for the user in the database
    $query = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($connection, $query);

    if (mysqli_num_rows($result) === 1) {
        $user = mysqli_fetch_assoc($result);

        // Verify the password
        if (password_verify($password, $user['password'])) {
            $_SESSION['email'] = $user['email'];

            echo json_encode([
                "success" => true,
                "message" => "Login successful!"
            ]);
            exit;
        } else {
            echo json_encode([
                "success" => false,
                "message" => "Incorrect password"
            ]);
            exit;
        }
    } else {
        echo json_encode([
            "success" => false,
            "message" => "No user found with this email"
        ]);
        exit;
    }
} else {
    echo json_encode([
        "success" => false,
        "message" => "Both email and password are required"
    ]);
    exit;
}
