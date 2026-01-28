<?php
require_once 'core/Database.php';

class Product {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function countAll() {
        return $this->db->query("SELECT COUNT(*) FROM products")->fetchColumn();
    }

    public function getPage($limit, $offset) {
        $sql = "SELECT * FROM products
                ORDER BY id DESC
                LIMIT :limit OFFSET :offset";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function create($data) {
        $sql = "INSERT INTO products(name, price, image)
                VALUES(:name, :price, :image)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($data);
    }

    public function find($id) {
        $stmt = $this->db->prepare("SELECT * FROM products WHERE id=?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function update($id, $data) {
        $data['id'] = $id;
        $sql = "UPDATE products
                SET name=:name, price=:price, image=:image
                WHERE id=:id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($data);
    }

    public function delete($id) {
        $sql = "DELETE FROM products WHERE id=?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }
}
