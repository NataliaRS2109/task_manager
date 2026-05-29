<?php

// Base model class shared across all application models. 
// Provides access to the shared PDO database connection.
abstract class Model {
  protected PDO $db;

  public function __construct() {
    $this->db = Database::getConnection();
  }
}

?>