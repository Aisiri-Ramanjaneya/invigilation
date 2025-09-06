<?php

include 'db.php';

session_start();

ini_set('display_errors', 1);
error_reporting(E_ALL);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $errors = [];

    if (empty($username)) {
        $errors[] = "Username is required.";
    }
    if (empty($password)) {
        $errors[] = "Password is required.";
    }

    if (!empty($errors)) {
        $_SESSION['login_errors'] = $errors;
        header("Location: admin_signin.html"); 
        exit();
    }

    $stmt = $conn->prepare("SELECT * FROM admins WHERE username = ?");
    if ($stmt === false) {
        die('MySQL prepare error: ' . $conn->error); 
    }
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_type'] = 'admin';

            header("Location: admin_dashboard.html");
            exit();
        } else {
            $_SESSION['login_errors'] = ["Invalid username or password."];
            header("Location: admin_signin.html");
            exit();
        }
    } else {
        $_SESSION['login_errors'] = ["Invalid username or password."];
        header("Location: admin_signin.html");
        exit();
    }

    if ($stmt) {
        $stmt->close();
    }
}

$conn->close();
?>