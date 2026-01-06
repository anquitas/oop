<?php

// IMPORTS ---

// structural imports
require 'autoload.php';
use App\Core\Database;

// model imports 
use App\Models\Admin;
use App\Models\RegularUser;

// service imports 
use App\Services\AuthService;
use App\Services\TestService; // for development



// DATABASE INIT ---

// get db connection
$pdo = Database::getConnection();

// dependency injection
$authService = new AuthService($pdo);
$testService = new TestService($pdo);

// test database functions

// echo $testService->findUserByName("Test");
echo $testService->listAllUsers();
// echo $testService->testInsertUser('test3', 'test3@mail.com', 'password123', 'User');



// STEPS ---

// TODO: make the new user creation work with auth service

// Create AuthService
$authService = new AuthService($pdo);
 
// regular  Login
echo $authService->authenticate("test@mail.com", "password123") . "<br>";
echo $authService->register("test4", "test4@mail.com", "password123") . "<br>";

// session check
print_r($_SESSION);


// TODO: Admin Logout
// echo $admin->logout();
?>


