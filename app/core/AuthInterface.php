<?php
namespace App\Core;

// INTERFACE DEF ---
interface AuthInterface {

	// METHODS ---
	public function login($email, $password);
	// TODO: public function register(); define this
	public function logout();
}
?>
