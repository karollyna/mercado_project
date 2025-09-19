<?php
namespace App\Models;
use App\Core\Database;
use PDO;
class Sale {
  public static function all(): array {
    $db = Database::getConnection();
    $stmt = $db->query('SELECT s.*, c.name as client_name FROM sales s JOIN clients c ON s.client_id = c.id ORDER BY s.id DESC');
    return $stmt->fetchAll();
  }
  public static function find($id) {
    $db = Database::getConnection();
    $stmt = $db->prepare('SELECT * FROM sales WHERE id = ?');
    $stmt->execute([$id]);
    return $stmt->fetch();
  }
  public static function create($client_id, $items) {
    $db = Database::getConnection();
    try {
      $db->beginTransaction();
      $total = 0;
      foreach ($items as $it) {
        $total += $it['price'] * $it['quantity'];
      }
      $stmt = $db->prepare('INSERT INTO sales (client_id, total) VALUES (?, ?)');
      $stmt->execute([$client_id, $total]);
      $sale_id = $db->lastInsertId();
      $stmtItem = $db->prepare('INSERT INTO sale_items (sale_id, product_id, quantity, subtotal) VALUES (?, ?, ?, ?)');
      $stmtUpdate = $db->prepare('UPDATE products SET stock = stock - ? WHERE id = ?');
      foreach ($items as $it) {
        $subtotal = $it['price'] * $it['quantity'];
        $stmtItem->execute([$sale_id, $it['product_id'], $it['quantity'], $subtotal]);
        $stmtUpdate->execute([$it['quantity'], $it['product_id']]);
      }
      $db->commit();
      return true;
    } catch (\Exception $e) {
      $db->rollBack();
      error_log($e->getMessage());
      return false;
    }
  }
  public static function items($sale_id) {
    $db = Database::getConnection();
    $stmt = $db->prepare('SELECT si.*, p.name as product_name FROM sale_items si JOIN products p ON si.product_id = p.id WHERE si.sale_id = ?');
    $stmt->execute([$sale_id]);
    return $stmt->fetchAll();
  }
}
