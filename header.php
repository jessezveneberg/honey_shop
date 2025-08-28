<?php
session_start();
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Медовий рай - інтернет магазин натурального меду</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <div class="container">
            <div class="logo">
                <h1>Медовий рай</h1>
                <p>Натуральний мед з України</p>
            </div>
            <nav>
                <ul>
                    <li><a href="index.php">Головна</a></li>
                    <li><a href="products.php">Продукти</a></li>
                    <li><a href="about.php">Про нас</a></li>
                    <li><a href="contact.php">Контакти</a></li>
                    <li><a href="cart.php">Кошик (<?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?>)</a></li>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li><a href="profile.php">Профіль</a></li>
                        <li><a href="logout.php">Вийти</a></li>
                    <?php else: ?>
                        <li><a href="login.php">Увійти</a></li>
                        <li><a href="register.php">Реєстрація</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>