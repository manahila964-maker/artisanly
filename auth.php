<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Safely fallback to an empty string if 'action' isn't set
    $action = isset($_POST['action']) ? $_POST['action'] : '';

    // 1. HANDLE LOGIN
    if ($action === 'login') {
        $username = trim($_POST['username']);
        $password = trim($_POST['password']);

        // Fetch user from database to verify password
        $stmt = $conn->prepare("SELECT password, email FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows > 0) {
            $user = $result->fetch_assoc();
            
            // Verify password using password_hash compatibility
            if (password_verify($password, $user['password'])) {
                $_SESSION['username'] = $username;
                $_SESSION['email'] = $user['email']; 

                header("Location: profile.php");
                exit();
            } else {
                echo "<script>alert('Invalid password.'); window.location.href='login.php';</script>";
                exit();
            }
        } else {
            echo "<script>alert('User not found.'); window.location.href='login.php';</script>";
            exit();
        }
    }

    // 2. HANDLE SIGNUP (Changed to elseif using the safe $action variable)
    elseif ($action === 'signup') {
        $username = trim($_POST['username']);
        $first_name = trim($_POST['first_name']);
        $last_name = trim($_POST['last_name']);
        $email = trim($_POST['email']);
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $phone = trim($_POST['phone']);
        $address = ""; // Initialized empty; will be configured inside profile.php

        // Check if username or email already exists to prevent duplicate sql errors
        $check_stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $check_stmt->bind_param("ss", $username, $email);
        $check_stmt->execute();
        $check_res = $check_stmt->get_result();

        if ($check_res && $check_res->num_rows > 0) {
            echo "<script>alert('Username or Email already registered!'); window.location.href='login.php';</script>";
            exit();
        }

        // Insert fresh registration profile details row
        $stmt = $conn->prepare("INSERT INTO users (username, first_name, last_name, email, password, phone, address) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssss", $username, $first_name, $last_name, $email, $password, $phone, $address);
        $stmt->execute();
        
        // Log in session and transfer right over to account area dashboard setup
        $_SESSION['username'] = $username;
        header("Location: profile.php");
        exit();
    }
}

// 3. PROCESS LOGOUT
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] === 'logout') {
    $_SESSION = array();
    session_destroy();
    header("Location: login.php");
    exit();
}
?>