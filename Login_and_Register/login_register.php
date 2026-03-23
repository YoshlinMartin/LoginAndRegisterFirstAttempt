<?php

session_start();
require_once 'config.php';


// ================= REGISTER =================
if (isset($_POST['register'])) {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $rawPassword = $_POST['password'];
    $role = $_POST['role'];

    // 🔒 Validation
    if (empty($name) || empty($email) || empty($rawPassword) || empty($role)) {
        $_SESSION['register_error'] = 'All fields are required!';
        $_SESSION['active_form'] = 'register';
        header("Location: index.php");
        exit();
    }

    // Hash password
    $password = password_hash($rawPassword, PASSWORD_DEFAULT);

    // 🔍 Check if email exists (SAFE)
    $stmt = $conn->prepare("SELECT email FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $_SESSION['register_error'] = 'Email is already registered!';
        $_SESSION['active_form'] = 'register';
        header("Location: index.php");
        exit();
    }

    // ✅ Insert user (SAFE)
    $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $password, $role);

    if ($stmt->execute()) {
        $_SESSION['success'] = 'Registration successful! Please login.';
    } else {
        $_SESSION['register_error'] = 'Something went wrong. Try again.';
        $_SESSION['active_form'] = 'register';
    }

    header("Location: index.php");
    exit();
}


// ================= LOGIN =================
if (isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // 🔒 Validation
    if (empty($email) || empty($password)) {
        $_SESSION['login_error'] = 'All fields are required!';
        $_SESSION['active_form'] = 'login';
        header("Location: index.php");
        exit();
    }

    // 🔍 Get user (SAFE)
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {

        $user = $result->fetch_assoc();

        // 🔑 Verify password
        if (password_verify($password, $user['password'])) {

            session_regenerate_id(true); // 🔐 security

            $_SESSION['name'] = $user['name'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];

            // 🔁 Redirect based on role
            if ($user['role'] === 'admin') {
                header("Location: admin_page.php");
            } else {
                header("Location: user_page.php");
            }
            exit();
        }
    }

    // If login fails
    $_SESSION['login_error'] = 'Incorrect email or password';
    $_SESSION['active_form'] = 'login';
    header("Location: index.php");
    exit();
}

?>