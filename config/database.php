<?php 

class Database {
  // Singleton pattern: 
  // ensures the application uses a single PDO connection instance 
  // during the request lifecycle to avoid unnecessary DB connections.
  private static ?PDO $instance = null; 


  // Private constructor prevents direct class instantiation. 
  // The connection can only be accessed through getConnection().
  private function __construct() {}

  // Returns a shared PDO connection instance using the Singleton pattern.
  // The connection is created only once and reused across the application.
  public static function getConnection(): PDO {
    if(self::$instance === null) {
      $host = getenv("DB_HOST") ?: "localhost";
      $dbname = getenv("DB_NAME") ?: "task_manager";
      $user = getenv("DB_USER") ?: "root";
      $pass = getenv("DB_PASSWORD") ?: "*";

      self::$instance = new PDO (
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $user, $pass,
        [
          // Throw exceptions instead of silent database errors.
          PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,

          // Return query results as associative arrays.
          PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
          
          // Disable emulated prepared statements to use native MySQL prepares, 
          // improving SQL injection protection.
          PDO::ATTR_EMULATE_PREPARES => false,
        ]
      );
    }
    return self::$instance;
  }
}

?>