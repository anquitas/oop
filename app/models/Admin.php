<?php
namespace App\Models;

// IMPORTS ---
use App\Core\AbstractUser;
use App\Core\AuthInterface;
use App\Core\LoggerTrait;
 

// CLASS DEF --- Admin, AbstractUser, AuthInterface, LoggerTrait
class Admin extends AbstractUser implements AuthInterface {
	use LoggerTrait;
 
	// METHOD OVERRIDES ---
	public function userRole() { // fra AbstractUser
    	return "Admin";
	}
 

	// METHOD OVERRIDES ---
	public function login($email, $password) { // fra AuthInterface
    	if ($email === $this->email && password_verify($password, $this->password)) {
        	$this->logActivity("Admin $this->name logged in.");
        	return "Admin logged in successfully.";
    	}
    	return "Invalid credentials.";
	}
 
	 
	public function logout() { // fra AuthInterface
    	$this->logActivity("Admin $this->name logged out.");
    	return "Admin logged out.";
	}
}
?>
