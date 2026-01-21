<?php
namespace App\Models;

// IMPORTS ---
use App\Core\AbstractUser;
use App\Core\AuthInterface;
use App\Core\LoggerTrait;
 

// CLASS DEF --- Admin, AbstractUser, AuthInterface, LoggerTrait
class Admin extends AbstractUser implements AuthInterface {

	// TRAITS ---
	use LoggerTrait;
 


	// METHOD OVERRIDES ---

	public function userRole() { // fra AbstractUser
    	return "Admin";
	}

	public function login($email, $password) { // fra AuthInterface
    	// 1. Specific Admin behavior (from LoggerTrait)
    $this->logActivity("Admin " . $this->name . " accessed the system.");

		$_SESSION['user_id'] = $this->email;
    $_SESSION['user_name'] = $this->name;
    $_SESSION['role'] = $this->userRole();
    
    // 2. Set Admin-specific session data
    $_SESSION['is_admin'] = true;
    
    return "Admin logged in successfully and activity logged.";
	}
 
	 
	public function logout() { // fra AuthInterface
			$_SESSION = [];
    	$this->logActivity("Admin $this->name logged out.");
    	return "Admin logged out.";
	}
}
?>
