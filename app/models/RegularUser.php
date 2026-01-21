<?php
namespace App\Models;

// IMPORTS ---
use App\Core\AbstractUser;
use App\Core\AuthInterface;
 

// CLASS DEF --- RegularUser, AbstractUser, AuthInterface
class RegularUser extends AbstractUser implements AuthInterface {
	

	// METHOD OVERRIDES ---
	public function userRole() { // fra AbstractUser
    	return "Regular User";
	}

 
	public function login($email, $password) { // fra AuthInterface
    	// We no longer need the 'if' check here because AuthService did it.
    // Instead, we perform "Success" actions:
    $_SESSION['user_id'] = $this->email; // Example of starting a session
    $_SESSION['role'] = $this->userRole();

		$_SESSION['user_name'] = $this->name;
    
    return "User " . $this->name . " logged in successfully.";
	}

 
	public function logout() { // fra AuthInterface
			$_SESSION = [];
    	return "User logged out.";
	}


}
?>


