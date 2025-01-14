<?php
// Start or resume the session
session_start();

// Check if the user is already logged in
if (isset($_SESSION['email'])) {
    // User is already logged in, redirect to the success page
    header('Location: ../../pages/profile.php');
    exit(); // Ensure that no further code execution happens after the redirect
}

// User is not logged in, continue with the login process
include_once('../../includes/session.php');
include_once('../../database/db_user.php');

$csrf = isset($_POST['csrf']) ? $_POST['csrf'] : NULL;
if ($csrf != $_SESSION['csrf']) {
    $_SESSION['messages'][] = array('type' => 'error', 'content' => 'Login failed!');
    header('Location: ' . $_SERVER['HTTP_REFERER']);
    exit();
}

$email = isset($_POST['email']) ? $_POST['email'] : NULL;
$password = isset($_POST['password']) ? $_POST['password'] : NULL;

if (checkUserPassword($email, $password)) {
    
    // Set user email in the session
    $_SESSION['email'] = $email;
    $_SESSION['messages'][] = array('type' => 'success', 'content' => 'Logged in successfully!');
    $user = getUserInfo($email);

    // Redirect to the profile page
    header('Location: ../../pages/profile.php');
    exit();
} else {
    $_SESSION['messages'][] = array('type' => 'error', 'content' => 'Login failed!');
    header('Location: ../../pages/login.php');
    exit();
}
?>
