<?php
namespace App\Services;

// IMPORTS ---
use PDO;


// CLASS DEF ---
class TestService {

    // PROPERTIES ---

    private $db; // db connection to use inside service



    // CONSTRUCTORS ---

    
    public function __construct(PDO $db) {
        // dependency injection inside constructor
        $this->db = $db;
    }

    // METHODS ---

    // to test selection and records
    public function findUserByName($name) {

        // query string
        $sql = "SELECT id, name, email, role FROM users WHERE name = ?";

        // query statement via Parameterization
        $statement = $this->db->prepare($sql);

        // execute query
        $statement->execute([$name]);
        
        // get the objects from the statement
        $user = $statement->fetch();

        // if user exists print info
        if ($user) {
            return "[TEST LOG]: Success! Found User: " 
                . $user['name'] 
                . " | Email: " . $user['email'] 
                . " | Role: " . $user['role'] 
                . "<br>";
        }

        return "[TEST LOG]: Failure. No user found with name: " . $name . "<br>";
    }


    public function listAllUsers() {

        // get all rows wp any conditions
        $statement = $this->db->query("SELECT name, email, role FROM users");

        // get objects from the statement
        $users = $statement->fetchAll();
        
        // echo the result
        echo "<h3>Current Users in Database:</h3>";
        foreach ($users as $user) {
            echo "+ [TEST LOG] " 
            . $user['name'] 
            . " - " 
            .$user['email']
            ." - "
            . $user['role'] 
            . "<br>";
        }
        echo "<br>";
    }



    public function testInsertUser($name, $email, $password, $role) {

        // password hashing
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        // sql query string
        $sql = "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)";

        // creating sql statement
        $statement = $this->db->prepare($sql);
        
        // try to execute
        try {
            // execute the insert statement
            $statement->execute([$name, $email, $hashedPassword, $role]);
            // return positive log
            return "[TEST LOG]: Success! User '$name' inserted into database.<br>";

        } catch (\PDOException $e) {

            // Check for duplicate email error
            if ($e->getCode() == 23000) {
                return "[TEST LOG]: Failure. Email '$email' already exists.<br>";
            }

            // log general error
            return "[TEST LOG]: Insert failed: " . $e->getMessage() . "<br>";
        }
    }
}