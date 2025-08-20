<?php
session_start();

$users = [
    "admin" => "12345"  // Dummy data (username => password)
];

// Handle login
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if (isset($users[$username]) && $users[$username] == $password) {
        header("Location: main.html");
        exit;
    } else {
        echo "Invalid login credentials!";
    }
}

// Handle registration
if (isset($_POST['register'])) {
    $new_username = $_POST['new_username'];
    $new_password = $_POST['new_password'];

    // Add logic to save users (e.g., in a database or a file)
    echo "User registered successfully!";
    header("Location: index.html");
    exit;
}
?>
