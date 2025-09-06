<?php
session_start();
$errors = [];

// Database connection details
$servername = "localhost";
$db_username = "if0_38248793";
$db_password = "";
$dbname = "f0_38248793_exam_invigilation";

// Create connection
$conn = new mysqli($servername, $db_username, $db_password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    // Validation
    if (empty($username)) {
        $errors[] = "Username is required.";
    }
    if (empty($email)) {
        $errors[] = "Email is required.";
    }
    if (empty($password)) {
        $errors[] = "Password is required.";
    }
    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match.";
    }

    // If no errors, proceed with registration
    if (empty($errors)) {
        $stmt = $conn->prepare("SELECT * FROM admins WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        // Check if email is already taken
        if ($result->num_rows > 0) {
            $errors[] = "Email is already taken.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Insert new admin
            $stmt = $conn->prepare("INSERT INTO admins (username, email, password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $username, $email, $hashed_password);
            if ($stmt->execute()) {
                $_SESSION['signup_success'] = "Registration successful!";
                header("Location: admin_signin.html"); 
                exit();
            } else {
                $errors[] = "Error occurred during registration.";
            }
        }
        $stmt->close();
    }

    // Store errors in session and redirect back to signup page
    $_SESSION['signup_errors'] = $errors;
    header("Location: admin_signup.html"); 
    exit();
}

$conn->close();
?>