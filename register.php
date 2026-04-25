<?php
session_start();
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit();
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$department = trim($_POST['department'] ?? '');

if ($name === '' || $email === '' || $password === '' || $department === '') {
    header('Location: index.php?type=error&message=' . urlencode('All fields are required.'));
    exit();
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: index.php?type=error&message=' . urlencode('Please enter a valid email address.'));
    exit();
}

if (strlen($password) < 6) {
    header('Location: index.php?type=error&message=' . urlencode('Password must be at least 6 characters long.'));
    exit();
}

$checkStmt = $conn->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
$checkStmt->bind_param('s', $email);
$checkStmt->execute();
$checkStmt->store_result();

if ($checkStmt->num_rows > 0) {
    $checkStmt->close();
    $conn->close();
    header('Location: index.php?type=error&message=' . urlencode('An account already exists with this email.'));
    exit();
}
$checkStmt->close();

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);
$insertStmt = $conn->prepare('INSERT INTO users (full_name, email, password, department) VALUES (?, ?, ?, ?)');
$insertStmt->bind_param('ssss', $name, $email, $hashedPassword, $department);

if ($insertStmt->execute()) {
    $insertStmt->close();
    $conn->close();
    header('Location: index.php?type=success&message=' . urlencode('Registration successful. Please login now.'));
    exit();
}

$insertStmt->close();
$conn->close();
header('Location: index.php?type=error&message=' . urlencode('Registration failed. Please try again.'));
exit();
?>
