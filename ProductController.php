<?php
require_once 'models/Product.php';
require_once 'helpers/flash.php';

class ProductController {
    private $product;

    public function __construct() {
        $this->product = new Product();
    }

    /* ===== TOPIC 2: UPLOAD ẢNH AN TOÀN ===== */
    private function uploadImage($file) {
        if ($file['error'] !== 0) return null;

        $allowed = ['jpg','jpeg','png','webp'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed)) return false;
        if ($file['size'] > 2 * 1024 * 1024) return false;

        $mime = mime_content_type($file['tmp_name']);
        if (!str_starts_with($mime, 'image/')) return false;

        $name = uniqid() . '.' . $ext;
        move_uploaded_file($file['tmp_name'], 'public/uploads/' . $name);

        return 'uploads/' . $name;
    }

    /* ===== TOPIC 1: PHÂN TRANG ===== */
    public function index() {
        $limit = 5;
        $page = max(1, (int)($_GET['page'] ?? 1));

        $total = $this->product->countAll();
        $totalPages = ceil($total / $limit);
        if ($page > $totalPages && $totalPages > 0) $page = $totalPages;

        $offset = ($page - 1) * $limit;
        $products = $this->product->getPage($limit, $offset);

        require 'views/products/index.php';
    }

    /* ===== TOPIC 2 + 3: ADD + FLASH + PRG ===== */
    public function add() {
        if ($_POST) {
            // Validate inputs
            if (empty($_POST['name']) || empty($_POST['price'])) {
                set_flash('error', 'Vui lòng điền đầy đủ thông tin');
                header("Location: index.php?action=add");
                exit;
            }

            $image = null;

            if (!empty($_FILES['image']['name'])) {
                $image = $this->uploadImage($_FILES['image']);
                if ($image === false) {
                    set_flash('error', 'Ảnh không hợp lệ (JPG, PNG, WEBP, max 2MB)');
                    header("Location: index.php?action=add");
                    exit;
                }
            } else {
                set_flash('error', 'Vui lòng chọn ảnh');
                header("Location: index.php?action=add");
                exit;
            }

            $this->product->create([
                'name' => trim($_POST['name']),
                'price' => (int)$_POST['price'],
                'image' => $image
            ]);

            set_flash('success', '✅ Thêm sản phẩm thành công!');
            header("Location: index.php");
            exit;
        }

        require 'views/products/add.php';
    }

    /* ===== TOPIC 2 + 3: EDIT + FLASH + PRG ===== */
    public function edit() {
        $id = (int)$_GET['id'];
        $product = $this->product->find($id);
        
        if (!$product) {
            set_flash('error', 'Sản phẩm không tồn tại');
            header("Location: index.php");
            exit;
        }

        if ($_POST) {
            // Validate inputs
            if (empty($_POST['name']) || empty($_POST['price'])) {
                set_flash('error', 'Vui lòng điền đầy đủ thông tin');
                header("Location: index.php?action=edit&id=$id&page=".$_GET['page']);
                exit;
            }

            $image = $_POST['old_image'] ?? null;

            if (!empty($_FILES['image']['name'])) {
                $new = $this->uploadImage($_FILES['image']);
                if ($new === false) {
                    set_flash('error', 'Ảnh không hợp lệ (JPG, PNG, WEBP, max 2MB)');
                    header("Location: index.php?action=edit&id=$id&page=".$_GET['page']);
                    exit;
                }

                // Delete old image
                if ($image && file_exists('public/'.$image)) {
                    unlink('public/'.$image);
                }
                $image = $new;
            }

            $this->product->update($id, [
                'name' => trim($_POST['name']),
                'price' => (int)$_POST['price'],
                'image' => $image
            ]);

            set_flash('success', '✅ Cập nhật sản phẩm thành công!');
            header("Location: index.php?page=".$_GET['page']);
            exit;
        }

        require 'views/products/edit.php';
    }

    /* ===== DELETE + FLASH + PRG ===== */
    public function delete() {
        $id = (int)$_GET['id'];
        $page = (int)$_GET['page'] ?? 1;
        
        $product = $this->product->find($id);
        
        if (!$product) {
            set_flash('error', 'Sản phẩm không tồn tại');
            header("Location: index.php");
            exit;
        }

        // Delete image if exists
        if ($product['image'] && file_exists('public/'.$product['image'])) {
            unlink('public/'.$product['image']);
        }

        $this->product->delete($id);

        set_flash('success', '✅ Xóa sản phẩm thành công!');
        header("Location: index.php?page=$page");
        exit;
    }
}
