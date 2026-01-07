<?php
namespace App\Core;


// IMPORTS ---
use PDO;
use PDOException;
// use App\Helpers\ConsoleLog;
// use function App\Helpers\ConsoleLog;
require 'app/helpers/ConsoleLog.php'; 


// CLASS DEF ---
class Database {
    // STATIC PROPERTIES ---

    // singleton instance
    private static $instance = null;

    // instance getter
    public static function getConnection() {

        // instance check

        // create if does not exists
        if (self::$instance === null) {

            // config

            // db info variables
            $host = 'localhost';
            $db   = 'user_man';
            $charset = 'utf8mb4';
            
            // db connection string
            $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
            
            // db user info
            $user = 'root';
            $pass = '';

            // db config options
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ];

            // 
            try {
                // create a new database service instance using a PDO object
                self::$instance = new PDO($dsn, $user, $pass, $options);

                // log connection -- for test
                ConsoleLog("[LOG]: Connected to the database successfully.");

                // echo "[LOG]: Connected to the database successfully.<br>";
                
            } catch (PDOException $e) {
                // log connection -- for error
                echo "[LOG]: Database connection failed: " . $e->getMessage() . "<br>";
                exit();
            }
        }

        // return the existing instance
        return self::$instance;
    }
}