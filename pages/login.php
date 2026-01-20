<?php
session_start();
include '../database/db.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT password, username, fullname FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($db_password, $db_username, $db_fullname);
        $stmt->fetch();

        if (password_verify($password, $db_password)) {
            $_SESSION['email'] = $email;
            $_SESSION['is_logged_in'] = true;
            $_SESSION['username'] = $db_username;
            $_SESSION['fullname'] = $db_fullname;
            $_SESSION['login_time'] = date("Y-m-d H:i:s");
            error_log("EVENT: LOGIN_SUCCESS | User: " . $db_username . " | Email: " . $email);
            header("Location: welcome.php?login=success");
            exit();
        } else {
            header("Location: login-form.php?error=Invalid username or password");
            error_log("EVENT: LOGIN_FAILED | Reason: Incorrect Password | Email: " . $email);
            exit();
        }
    } else {
        header("Location: login-form.php?error=Invalid username or password");
        error_log("EVENT: LOGIN_FAILED | Reason: Incorrect Email | Email: " . $email);
        exit();
    }

    $stmt->close();
    $conn->close();
}
?>