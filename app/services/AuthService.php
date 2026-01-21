<?php
namespace App\Services;

// IMPORTS ---

// interface to use as composition
use App\Core\AuthInterface;

// database connection
use PDO;
use PDOException;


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
		$statement = $this->db->prepare("SELECT * FROM users WHERE email = ?");
    $statement->execute([$email]);
    $userData = $statement->fetch(PDO::FETCH_ASSOC);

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

  public function register($name, $email, $password, $role = 'User') {

    // 1. Check if user exists
    $checkstatement = $this->db->prepare("SELECT id FROM users WHERE email = ?");
    $checkstatement->execute([$email]);
        
    if ($checkstatement->fetch()) { 
			// negative response
      return "Registration failed: email already registered.";
    }

    // 2. Hash the password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // 3. Insert the new user into db
    try {

      $sql = "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)";
      $statement = $this->db->prepare($sql);
      $statement->execute([$name, $email, $hashedPassword, $role]);

			// positive result
      return "Registration successful!";

      } catch (PDOException $e) {
      	// negative result
        return "Registration error: " . $e->getMessage();
      }
    }
	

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



    public function updateUserName($email, $newName) {
    try {
        $sql = "UPDATE users SET name = ? WHERE email = ?";
        $statement = $this->db->prepare($sql);
        $statement->execute([$newName, $email]);

        // Important: Update the session so the UI reflects the change immediately
        $_SESSION['user_name'] = $newName;

        return "Profile updated successfully!";
    } catch (PDOException $e) {
        return "Update error: " . $e->getMessage();
    }
}

}






?>


