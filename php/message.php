<?php

require_once "config.php";

header('Content-Type: application/json');

// Assuming $connection is already defined and connected to the database

$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$subject = $_POST['subject'] ?? '';
$message = $_POST['message'] ?? '';

if ($name && $email && $subject && $message) {
    // Escape input to avoid SQL injection
    $name = mysqli_real_escape_string($connection, $name);
    $email = mysqli_real_escape_string($connection, $email);
    $subject = mysqli_real_escape_string($connection, $subject);
    $message = mysqli_real_escape_string($connection, $message);

    $query = "INSERT INTO contact_us (name, email, subject, message) 
              VALUES ('$name', '$email', '$subject', '$message')";

    if (mysqli_query($connection, $query)) {
        echo json_encode([
            'message' => "Message sent successfully!"
        ]);
    } else {
        echo json_encode([
            'message' => "Error: " . mysqli_error($connection)
        ]);
    }
} else {
    echo json_encode([
        'message' => 'Please fill out all fields.'
    ]);
}
