<?php
include '../database/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = $_POST['fullname'];
    $email    = $_POST['email'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $checkStmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
    $checkStmt->bind_param("ss", $username, $email);
    $checkStmt->execute();
    $checkStmt->store_result();

    if ($checkStmt->num_rows > 0) {
        header("Location: registration-form.php?error=Username or Email already exists.");
        exit();
    } else {
        $stmt = $conn->prepare("INSERT INTO users (fullname, email, username, password) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $fullname, $email, $username, $password);

        if ($stmt->execute()) {
            echo "<script>alert('Account created successfully!');</script>";
            error_log("EVENT: REGISTRATION_SUCCESS | Email: " . $email . " | Timestamp: " . date("Y-m-d H:i:s"));
            header("Location: login-form.php?success=Registered successfully!");
            exit();
        } else {
            header("Location: registration-form.php?error=Registration failed. Try again.");
            echo "black";
            exit();
        }
    }

    
}
?>