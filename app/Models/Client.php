<?php
namespace App\Models;
use App\Core\Database;

class Client {
  public static function all(): array {
    $db = Database::getConnection();
    return $db->query('SELECT * FROM clients ORDER BY id DESC')->fetchAll();
  }
  public static function find($id) {
    $db = Database::getConnection();
    $stmt = $db->prepare('SELECT * FROM clients WHERE id = ?');
    $stmt->execute([$id]);
    return $stmt->fetch();
  }
  public static function save($data) {
    $db = Database::getConnection();
    $stmt = $db->prepare('INSERT INTO clients (name,email,type) VALUES (?, ?, ?)');
    return $stmt->execute([$data['name'],$data['email'],$data['type']]);
  }
  public static function update($id, $data) {
    $db = Database::getConnection();
    $stmt = $db->prepare('UPDATE clients SET name=?, email=?, type=? WHERE id=?');
    return $stmt->execute([$data['name'],$data['email'],$data['type'],$id]);
  }
  public static function delete($id) {
    $db = Database::getConnection();
    $stmt = $db->prepare('DELETE FROM clients WHERE id = ?');
    return $stmt->execute([$id]);
  }
}
