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
    	if ($email === $this->email && password_verify($password, $this->password)) {
        	return "User logged in successfully.";
    	}
    	return "Invalid credentials.";
	}

 
	public function logout() { // fra AuthInterface
    	return "User logged out.";
	}


}
?>


