<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Product {
    private ?int $id;
    private string $name;
    private float $price;
    private int $stock;
    private ?int $category_id;

    public function __construct(string $name, float $price, int $stock, ?int $category_id, ?int $id = null) {
        $this->id = $id;
        $this->name = $name;
        $this->price = $price;
        $this->stock = $stock;
        $this->category_id = $category_id;
    }

    public function save() {
        $conn = Database::getConnection();
        if ($this->id === null) {
            $stmt = $conn->prepare("INSERT INTO products (name, price, stock, category_id) VALUES (:name, :price, :stock, :category_id)");
        } else {
            $stmt = $conn->prepare("UPDATE products SET name = :name, price = :price, stock = :stock, category_id = :category_id WHERE id = :id");
            $stmt->bindValue(':id', $this->id, PDO::PARAM_INT);
        }
        $stmt->bindValue(':name', $this->name);
        $stmt->bindValue(':price', $this->price);
        $stmt->bindValue(':stock', $this->stock, PDO::PARAM_INT);
        $stmt->bindValue(':category_id', $this->category_id, PDO::PARAM_INT);
        $stmt->execute();
    }

    public static function all(): array {
        $conn = Database::getConnection();
        $stmt = $conn->query("SELECT * FROM products");
        $products = [];
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $products[] = new Product(
                $row['name'],
                $row['price'],
                $row['stock'],
                $row['category_id'],
                $row['id']
            );
        }
        return $products;
    }

    public static function find(int $id): ?Product {
        $conn = Database::getConnection();
        $stmt = $conn->prepare("SELECT * FROM products WHERE id = :id");
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            return null;
        }
        return new Product(
            $row['name'],
            $row['price'],
            $row['stock'],
            $row['category_id'],
            $row['id']
        );
    }
    
    public static function update(int $id, array $data): bool {
        $conn = Database::getConnection();
        $stmt = $conn->prepare("UPDATE products SET name = :name, price = :price, stock = :stock, category_id = :category_id WHERE id = :id");
        $stmt->bindValue(':name', $data['name']);
        $stmt->bindValue(':price', $data['price']);
        $stmt->bindValue(':stock', $data['stock'], PDO::PARAM_INT);
        $stmt->bindValue(':category_id', $data['category_id'], PDO::PARAM_INT);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public static function delete(int $id): bool {
        $conn = Database::getConnection();
        $stmt = $conn->prepare("DELETE FROM products WHERE id = :id");
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    // Getters
    public function getId(): ?int { return $this->id; }
    public function getName(): string { return $this->name; }
    public function getPrice(): float { return $this->price; }
    public function getStock(): int { return $this->stock; }
    public function getCategoryId(): ?int { return $this->category_id; }
}