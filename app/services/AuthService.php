<?php
namespace App\Services;

// IMPORTS ---

// interface to use as composition
use App\Core\AuthInterface;

// database connection
use PDO;


// CLASS DEF ---
class AuthService {

	// METHODS ---
	public function authenticate(AuthInterface $user, $email, $password) {
    	return $user->login($email, $password);
	}
}
?>


