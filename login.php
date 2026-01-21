<?php
// IMPORTS ---
require 'autoload.php';
use App\Core\Database;
use App\Services\AuthService;

// STATE VARIABLES ---
session_start();

// 1. Get flash message from session if it exists (for PRG pattern)
$message = $_SESSION['flash_message'] ?? "";
unset($_SESSION['flash_message']);

// LOGIC HANDLING ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pdo = Database::getConnection();
    $authService = new AuthService($pdo);
    
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $result = $authService->authenticate($email, $password);

    // If success, go to dashboard/index
    if (strpos($result, 'successfully') !== false) {
        header("Location: dashboard.php");
        exit();
    } else {
        // If failure, save message to session and redirect to clear POST data
        $_SESSION['flash_message'] = $result;
        header("Location: login.php");
        exit();
    }
}

// Prepare layout variables
$pageTitle = "Login";
$cardTitle = "Login"; // Variable for card.php

// 2. START BUFFERING: Capture the Form for $cardBody
ob_start(); 
?>

    <?php if ($message): ?>
        <div class="alert alert-info small"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" placeholder="email@example.com" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Sign In</button>
        
        <div class="text-center mt-3">
            <a href="signup.php" class="text-decoration-none small">Create an account</a>
        </div>
    </form>

<?php 
$cardBody = ob_get_clean(); // Stop recording form content


// 3. START BUFFERING: Capture the Component for $mainContent
ob_start();
    include 'app/components/card.php'; // This file uses $cardTitle and $cardBody
$mainContent = ob_get_clean(); // Stop recording the card


// 4. FINAL LAYOUT
include 'app/layouts/app.php'; 
?>