<?php
// IMPORTS ---
require 'autoload.php';
use App\Core\Database;
use App\Services\AuthService;

// STATE VARIABLES ---
session_start();
$message = "";

// LOGIC HANDLING ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pdo = Database::getConnection();
    $authService = new AuthService($pdo);
    
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $message = $authService->authenticate($email, $password);

    // Redirect if the response from AuthService indicates success
    if (strpos($message, 'successfully') !== false) {
        header("Location: index.php");
        exit();
    }
}

// LOGIN FORM COMPOSITION ---
$msgHtml = $message ? "<div class='alert alert-info'>$message</div>" : "";

$loginForm = "
<div class='row justify-content-center'>
    <div class='col-md-5'>
        <div class='card shadow-sm p-4'>
            <h3 class='text-center mb-4'>Login</h3>
            $msgHtml
            <form method='POST'>
                <div class='mb-3'>
                    <label class='form-label'>Email</label>
                    <input type='email' name='email' class='form-control' required>
                </div>
                <div class='mb-3'>
                    <label class='form-label'>Password</label>
                    <input type='password' name='password' class='form-control' required>
                </div>
                <button type='submit' class='btn btn-primary w-100'>Sign In</button>
            </form>
        </div>
    </div>
</div>";

// LAYOUT USE ---
$pageTitle = "Login Page";
$mainContent = $loginForm;

// Corrected path based on your error message
include 'app/layouts/app.php';