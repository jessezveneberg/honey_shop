<?php
session_start();

if (isset($_GET['id'])) {
    $product_id = intval($_GET['id']);
    
    if (isset($_SESSION['cart'][$product_id])) {
        unset($_SESSION['cart'][$product_id]);
        $_SESSION['success'] = "Товар видалено з кошика";
    }
}

header("Location: cart.php");
exit();
?>