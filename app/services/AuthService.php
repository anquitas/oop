<?php
namespace App\Services;

// IMPORTS ---

// interface to use as composition
use App\Core\AuthInterface;

// database connection
use PDO;

// model imports
use App\Models\Admin; // for login
use App\Models\RegularUser; // for login

use App\Core\AbstractUser; // for registration


// CLASS DEF ---
class AuthService {

	// METHODS ---
	public function authenticate(AuthInterface $user, $email, $password) {
    	return $user->login($email, $password);
	}
}
?>


