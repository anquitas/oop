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
    
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'User';

    $message = $authService->register($name, $email, $password, $role);
}


// If successful, redirect
    if ($message === "Registration successful!") {
        $_SESSION['success_msg'] = $message;
        header("Location: login.php");
        exit();
    }

// Prepare data for app/layouts/app.php
$pageTitle = "Sign Up";

// 1. Set the variables that card.php expects
$cardTitle = "Create Account";

// 2. Start buffering to capture the form into $cardBody
ob_start(); 
?>

<?php if ($message): ?>
    <div class="alert alert-info"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<form method="POST">

    <!-- NAME INPUT -->
    <div class="mb-3">
        <label class="form-label">Name</label>
        <input type="text" name="name" class="form-control" required>
    </div>

    <!-- EMAIL INPUT -->
    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" required>
    </div>

    <!-- PASSWORD INPUT -->
    <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" required>
    </div>

    <!-- ACCAUNT TYPE INPUT -->
    <div class="mb-3">
        <label class="form-label">Account Type</label>
        <select name="role" class="form-select">
            <option value="User">Regular User</option>
            <option value="Admin">Admin</option>
        </select>
    </div>

    <!-- SUBMIT BUTTON -->
    <button type="submit" class="btn btn-success w-100">Register</button>
    <div class="text-center mt-3">
        <a href="login.php" class="text-decoration-none small">Already have an account? Login</a>
    </div>
</form>

<?php 
// 3. Capture form HTML into $cardBody
$cardBody = ob_get_clean(); 

// 4. Capture the COMPONENT into $mainContent for the layout
ob_start();
include 'app/components/card.php'; // This uses $cardTitle and $cardBody
$mainContent = ob_get_clean();

// 5. Finally, include the main layout
include 'app/layouts/app.php'; 
?>