


<?php
// IMPORTS ---
require 'autoload.php';
use App\Core\Database;
use App\Services\AuthService; 


// STATE VARIABLES ---
session_start();

// SECURITY CHECK ---
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// MOCK DATA (In a real app, you would fetch the latest from DB using $_SESSION['user_id'])
$userName  = $_SESSION['user_name'] ?? 'User';
$userEmail = $_SESSION['user_id']; // Usually stored as email in your session
$userRole  = $_SESSION['role'] ?? 'User';

// LOGIC HANDLING ---
$message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $pdo = Database::getConnection(); 
    $authService = new AuthService($pdo);

    if (isset($_POST['update_profile'])) {
        // Logic for updating profile would go here
        $newName = $_POST['name'] ?? '';

        $message = $authService->updateUserName($userEmail, $newName);

        $userName = $newName;
    }
    
    if (isset($_POST['logout'])) {
        session_destroy();
        header("Location: login.php");
        exit();
    }
}

// Prepare layout variables
$pageTitle = "Dashboard";
$cardTitle = "User Profile";
$cardMaxWidth = "500px"; // Dashboard card can be slightly wider than login

// 1. CAPTURE FORM BODY (for cardBody)
ob_start(); 
?>
    <?php if ($message): ?>
        <div class="alert alert-success small py-2"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3 text-start">
            <label class="form-label small fw-bold"> Name</label>
            <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($userName) ?>">
        </div>
        
        <div class="mb-3 text-start">
            <label class="form-label small fw-bold">Email Address</label>
            <input type="email" class="form-control" value="<?= htmlspecialchars($userEmail) ?>" disabled>
            <div class="form-text text-muted">Email cannot be changed.</div>
        </div>

        <div class="mb-4 text-start">
            <label class="form-label small fw-bold">Role</label>
            <input type="text" class="form-control" value="<?= htmlspecialchars($userRole) ?>" disabled>
        </div>

        <div class="d-grid gap-2">
            <button type="submit" name="update_profile" class="btn btn-primary">Update Information</button>
            <button type="submit" name="logout" class="btn btn-outline-danger border-0 mt-2">Logout</button>
        </div>
    </form>
<?php 
$cardBody = ob_get_clean(); 

// 2. CAPTURE COMPONENT
ob_start(); 
?>
<div class="d-flex justify-content-center align-items-center" style="min-height: 70vh;">
    <?php include 'app/components/card.php'; ?>
</div>
<?php 
$mainContent = ob_get_clean(); 

// 3. FINAL LAYOUT
include 'app/layouts/app.php'; 
?>