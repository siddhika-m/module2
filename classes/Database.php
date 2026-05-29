<?php

/**
 * @file
 * Contains the Database class.
 */

require 'vendor/autoload.php';

use Dotenv\Dotenv;

/**
 * This class Manages the database connection and environment initialization.
 */
class Database {

  /**
   * The PDO database connection object.
   *
   * @var \PDO
   */
  public PDO $pdo;

  /**
   * The status string of the database connection attempt.
   *
   * @var string
   */
  public string $status;

  /**
   * Constructs a new Database object and initializes the connection.
   */
  public function __construct() {
    // Initialize and load the .env file.
    $dotenv = Dotenv::createImmutable(dirname(__DIR__,1));
    $dotenv->load();

    // Access variables via $_ENV or getenv().
    $db_host = $_ENV['DB_HOST'];
    $db_user = $_ENV['DB_USER'];
    $db_password = $_ENV['DB_PASSWORD'];
    $db_name = $_ENV['DB_NAME'];

    try {
      $dsn ="mysql:host=$db_host;dbname=$db_name;charset=utf8mb4";

      $this->pdo = new PDO(
        $dsn,
        $db_user,
        $db_password
      );

      $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
      $this->status = "Success";
    }
    catch (PDOException $e) {
      $this->status = "Database connection failed. ";
    }
  }

}
