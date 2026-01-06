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

	// PROPERTIES ---

	private $db; // composition


	// CONSTRUCTOR ---
    public function __construct(PDO $db) {
        $this->db = $db; // dependency injection
    }


	// METHODS ---

	public function authenticate($email, $password) {

			// find user via email
			$stmt = $this->db->prepare("SELECT * FROM users WHERE email = ?");
      $stmt->execute([$email]);
      $userData = $stmt->fetch(PDO::FETCH_ASSOC);

			// check the user
			if (!$userData) {
            return "no user found";
      }

			
			// verify password
			if (password_verify($password, $userData['password'])) {
            
            // 4. Create the correct object based on the role in the DB
            $user = $this->createUserFromData($userData);

            // 5. Trigger the specific login behavior

						// 5a. positive behavior
            return $user->login($email, $password);
      }

			// 5b. negative begavior
			return "Invalid credentials !!!";
	}

	// TODO: function for register
	

	// QUESTION: should we carry the logout method here

	// UTIL FUNCTIONS ---

	private function createUserFromData(array $data) {

		// variables
    $name = $data['name'];
    $email = $data['email'];
    $password = $data['password']; // comes hashed fra DB
    $role = $data['role'];

		// creating based on role condition
    if ($role === 'Admin') {
        return new Admin($name, $email, $password);
    }
        
      return new RegularUser($name, $email, $password);
    }


}
?>


