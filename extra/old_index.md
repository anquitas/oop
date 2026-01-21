


```php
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

$pdo = Database::getConnection(); // get db connection



// SERVICE INIT ---

$authService = new AuthService($pdo); // dependency injection
$testService = new TestService($pdo);



// TEST DATABASE WITH TEST SERVICE ---

// echo $testService->findUserByName("Test");
echo $testService->listAllUsers();
// echo $testService->testInsertUser('test3', 'test3@mail.com', 'password123', 'User');



// STEPS ---
 
// regular  Login
// echo $authService->authenticate("test@mail.com", "password123") . "<br>";

// echo $authService->register("test5", "test5@mail.com", "password123") . "<br>";



// SESSION CHECK ---
// print_r($_SESSION);


// TODO: Admin Logout
// echo $admin->logout();
?> 


```