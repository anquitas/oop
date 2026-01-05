<?php
namespace App\Core;


// TRAIT DEF ---
trait LoggerTrait {

	// METHODS ---
	public function logActivity($message) {
    	echo "[LOG]: " . $message . "<br>";
	}
}
?>
