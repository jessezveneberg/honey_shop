<?php
include 'config.php';
include 'header.php';
?>

<main class="container">
    <section class="hero">
        <h1>Ласкаво просимо до нашого магазину меду!</h1>
        <p>Найкращий натуральний мед з екологічно чистих регіонів України</p>
    </section>

    <section class="products">
        <h2>Наші продукти</h2>
        <div class="product-grid">
            <?php
            $sql = "SELECT * FROM products WHERE quantity > 0";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo '<div class="product-card">';
                    echo '<img src="images/' . htmlspecialchars($row['image']) . '" alt="' . htmlspecialchars($row['name']) . '">';
                    echo '<h3>' . htmlspecialchars($row['name']) . '</h3>';
                    echo '<p>' . htmlspecialchars($row['description']) . '</p>';
                    echo '<div class="price">' . number_format($row['price'], 2) . ' грн</div>';
                    echo '<a href="product.php?id=' . $row['id'] . '" class="btn">Детальніше</a>';
                    echo '</div>';
                }
            } else {
                echo '<p>Наразі товарів немає в наявності.</p>';
            }
            ?>
        </div>
    </section>

    <section class="about">
        <h2>Про наш мед</h2>
        <p>Ми - сімейна пасіка, яка вже понад 20 років виробляє натуральний якісний мед. Наші бджоли збирають нектар у екологічно чистих районах України, що гарантує високу якість продукту.</p>
        <p>Усі види меду проходять лабораторний контроль якості та мають всі необхідні сертифікати.</p>
    </section>
</main>

<?php include 'footer.php'; ?>