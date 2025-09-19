<?php
namespace App\Core;
use PDO;
use PDOException;

class Database {
  private static ?PDO $conn = null;

  public static function getConnection(): PDO {
    if (self::$conn === null) {
      if (!file_exists(__DIR__ . '/../../.env')) {
        throw new \Exception('.env not found. Copy .env.example to .env and configure DB.');
      }
      $dotenv = \Dotenv\Dotenv::createImmutable(__DIR__ . '/../../');
      $dotenv->load();
      $host = $_ENV['DB_HOST'] ?? '127.0.0.1';
      $db = $_ENV['DB_NAME'] ?? 'mercado';
      $user = $_ENV['DB_USER'] ?? 'root';
      $pass = $_ENV['DB_PASS'] ?? '';
      $dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";
      try {
        self::$conn = new PDO($dsn, $user, $pass, [
          PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
          PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
      } catch (PDOException $e) {
        error_log($e->getMessage());
        throw new \Exception('Erro ao conectar ao banco de dados.');
      }
    }
    return self::$conn;
  }
}
