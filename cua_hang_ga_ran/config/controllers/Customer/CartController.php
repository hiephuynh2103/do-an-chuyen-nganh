<?php
require_once 'models/Product.php';
require_once 'models/Combo.php';

class CartController
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    private function getCartCount()
    {
        $count = 0;
        foreach (($_SESSION['cart'] ?? []) as $item) {
            $count += (int)($item['qty'] ?? $item['quantity'] ?? 1);
        }
        return $count;
    }

    public function view()
    {
        return 'views/customer/cart.php';
    }

    public function add()
    {
        $id = $_GET['id'] ?? ($_GET['id_san_pham'] ?? 0);
        $type = $_GET['type'] ?? 'product';
        $qty = 1;
        $isAjax = isset($_GET['ajax']) && (int)$_GET['ajax'] === 1;

        if (!$id) {
            if ($isAjax) {
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(['success' => false, 'message' => 'Thiếu ID sản phẩm']);
                exit;
            }

            header('Location: index.php?page=home');
            exit;
        }

        $item = null;

        if ($type === 'combo') {
            $comboModel = new Combo($this->pdo);
            $combo = $comboModel->getById($id);

            if ($combo) {
                $item = [
                    'id' => $combo['id_combo'],
                    'name' => $combo['ten_combo'],
                    'price' => $combo['gia_combo'],
                    'image' => $combo['hinh_anh'],
                    'type' => 'combo'
                ];
            }
        } else {
            $productModel = new Product($this->pdo);
            $product = $productModel->getById($id);

            if ($product) {
                $item = [
                    'id' => $product['id_san_pham'],
                    'name' => $product['ten_san_pham'],
                    'price' => $product['gia_ban'],
                    'image' => $product['hinh_anh_chinh'],
                    'type' => 'product'
                ];
            }
        }

        if ($item) {
            $cartKey = $type . '_' . $id;

            if (!isset($_SESSION['cart'])) {
                $_SESSION['cart'] = [];
            }

            if (isset($_SESSION['cart'][$cartKey])) {
                $_SESSION['cart'][$cartKey]['qty'] += $qty;
            } else {
                $item['qty'] = $qty;
                $_SESSION['cart'][$cartKey] = $item;
            }
        }

        if ($isAjax) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'success' => true,
                'cart_count' => $this->getCartCount()
            ]);
            exit;
        }

        if (isset($_SERVER['HTTP_REFERER'])) {
            header('Location: ' . $_SERVER['HTTP_REFERER']);
        } else {
            header('Location: index.php?page=cart_view');
        }
        exit;
    }

    public function remove()
    {
        $key = $_GET['key'] ?? '';

        if ($key && isset($_SESSION['cart'][$key])) {
            unset($_SESSION['cart'][$key]);
        }

        header('Location: index.php?page=cart_view');
        exit;
    }

    public function update()
    {
        $key = $_GET['key'] ?? '';
        $action = $_GET['action'] ?? '';

        if ($key && isset($_SESSION['cart'][$key])) {
            if ($action === 'up') {
                $_SESSION['cart'][$key]['qty']++;
            } elseif ($action === 'down') {
                $_SESSION['cart'][$key]['qty']--;

                if ($_SESSION['cart'][$key]['qty'] <= 0) {
                    unset($_SESSION['cart'][$key]);
                }
            }
        }

        header('Location: index.php?page=cart_view');
        exit;
    }
}
