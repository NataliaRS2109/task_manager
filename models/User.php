<?php

require_once dirname(__DIR__) . "/core/Model.php";

class User extends Model {

  public function findByEmail(string $email) : array|false {
    $stmt = $this->db->prepare(
      "SELECT * FROM users WHERE email = ? LIMIT 1"
    );
    $stmt->execute([$email]);
    return $stmt->fetch();
  }

  public function create(string $name, string $email, string $password) : int {
    // Passwords are stored as hashes instead of plain text to prevent credential exposure
    // if the database is ever compromised.
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $this->db->prepare(
      "INSERT INTO users (name, email, password) VALUES (?, ?, ?)"
    );
    $stmt->execute([$name, $email, $hash]);
    return (int) $this->db->lastInsertId();
  }

  public function emailExists(string $email) : bool {
    $stmt = $this->db->prepare(
      "SELECT id FROM users WHERE email = ? LIMIT 1"
    );
    $stmt->execute([$email]);
    return (bool) $stmt->fetch();
  }
}

?>