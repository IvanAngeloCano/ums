<?php
session_start();
error_reporting(E_ERROR | E_PARSE);
header('Content-Type: application/json');

include 'db.php'; // make sure $conn is defined

function sendJSON($success, $message = '') {
    echo json_encode(['success' => $success, 'message' => $message]);
    exit();
}

$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

if ($username === '' || $password === '') {
    sendJSON(false, 'Please enter username and password.');
}

try {
    // Simple query (no prepared statements)
    $query = "SELECT * FROM users WHERE username='$username' LIMIT 1";
    $result = $conn->query($query);

    if ($user = $result->fetch_assoc()) {
        if ($password === $user['password']) { // plain text password check
            // Store session correctly
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['fullname'] = $user['fullname'];
            $_SESSION['user_role'] = $user['user_role'];

            sendJSON(true);
        } else {
            sendJSON(false, 'Incorrect password.');
        }
    } else {
        sendJSON(false, 'User not found.');
    }
} catch (Exception $e) {
    sendJSON(false, 'Server error. Please try again later.');
}
