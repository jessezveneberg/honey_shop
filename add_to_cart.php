<?php
session_start();
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_id = intval($_POST['product_id']);
    $quantity = intval($_POST['quantity']);
    
    // Перевірка, чи продукт існує і є в наявності
    $sql = "SELECT id, name, price, quantity FROM products WHERE id = $product_id AND quantity > 0";
    $result = $conn->query($sql);
    
    if ($result->num_rows == 0) {
        $_SESSION['error'] = "Товар не знайдено або немає в наявності";
        header("Location: products.php");
        exit();
    }
    
    $product = $result->fetch_assoc();
    
    // Перевірка, чи кількість не перевищує наявну
    if ($quantity > $product['quantity']) {
        $_SESSION['error'] = "Нажаль, у нас немає такої кількості товару";
        header("Location: products.php");
        exit();
    }
    
    // Ініціалізація кошика, якщо він ще не існує
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = array();
    }
    
    // Додавання товару до кошика або оновлення кількості
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]['quantity'] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = array(
            'name' => $product['name'],
            'price' => $product['price'],
            'quantity' => $quantity
        );
    }
    
    $_SESSION['success'] = "Товар '{$product['name']}' успішно додано до кошика";
    header("Location: products.php");
    exit();
} else {
    header("Location: products.php");
    exit();
}
?>