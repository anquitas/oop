<?php

// IMPORTS ---
require 'autoload.php';

use App\Models\Admin;
use App\Models\RegularUser;
use App\Services\AuthService;

use App\Core\Database;


// DATABASE INIT ---

// 1. Get the shared database connection
$pdo = Database::getConnection();

// 2. Pass it to the AuthService
$authService = new AuthService($pdo);





// STEPS ---

// TODO: make the new user creation work with auth service
 
// Create an Admin user
$admin = new Admin("Alice", "alice@example.com", "admin123");
 
// Create a Regular User
$user = new RegularUser("Bob", "bob@example.com", "user123");
 
// Create AuthService
$authService = new AuthService();
 
// Admin Login
echo $authService->authenticate($admin, "alice@example.com", "admin123") . "<br>";
 
// Regular User Login
echo $authService->authenticate($user, "bob@example.com", "newpassword") . "<br>";
 
// Admin Logout
echo $admin->logout();
?>
