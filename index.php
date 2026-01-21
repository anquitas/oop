<?php
// IMPORTS ---
require 'autoload.php';
use App\Core\Database;
use App\Services\AuthService;
use App\Services\TestService;

// STATE ---
session_start();

$pdo = Database::getConnection();
$testService = new TestService($pdo);

// Prepare layout variables
$pageTitle = "Home - OOP System";
$cardTitle = "Welcome to our System";
$cardMaxWidth = "600px";

// 1. CAPTURE CONTENT FOR THE CARD
ob_start(); 
?>
    <div class="text-center">
        <p class="text-muted">OOP ASSIGNMENT SYSTEM</p>
        
        <hr>

        <?php if (isset($_SESSION['user_id'])): ?>
            <div class="alert alert-light border small mb-4">
                Logged in as: <strong><?= htmlspecialchars($_SESSION['user_name']) ?></strong> 
                (<?= htmlspecialchars($_SESSION['role']) ?>)
            </div>
            <div class="d-grid gap-2">
                <a href="dashboard.php" class="btn btn-primary">Go to Dashboard</a>
            </div>
        <?php else: ?>
            <div class="row g-2">
                <div class="col-6">
                    <a href="login.php" class="btn btn-primary w-100">Login</a>
                </div>
                <div class="col-6">
                    <a href="signup.php" class="btn btn-outline-primary w-100">Sign Up</a>
                </div>
            </div>
        <?php endif; ?>

        <div class="mt-4 pt-3 border-top">
            
            <div class="text-start small text-secondary">
                <?= $testService->listAllUsers(); ?>
            </div>
        </div>
    </div>
<?php 
$cardBody = ob_get_clean(); 

// 2. WRAP CARD IN CENTERED FLEXBOX
ob_start(); 
?>
<div class="d-flex justify-content-center align-items-center" style="min-height: 80vh;">
    <?php include 'app/components/card.php'; ?>
</div>
<?php 
$mainContent = ob_get_clean(); 

// 3. FINAL LAYOUT
include 'app/layouts/app.php'; 
?>