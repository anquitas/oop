<?php
namespace App\Core;


// CLASS DEF ---
abstract class AbstractUser {

	// PROPERTIES ---
	protected $name;
	protected $email;
	protected $password;
 
	// CONSTRUCTORS ---
	public function __construct($name, $email, $password) {
    	$this->name = $name;
    	$this->email = $email;
    	// $this->password = password_hash($password, PASSWORD_DEFAULT); // Hashing password
    	$this->password = $password;// Hashing password
	}
 
	// GETTERS ---
	public function getName() {
    	return $this->name;
	}
 
	public function getEmail() {
    	return $this->email;
	}
 
	// ABSTRACT METHODS ---
	abstract public function userRole();
}
?>
