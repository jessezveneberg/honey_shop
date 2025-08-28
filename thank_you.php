<?php
session_start();
include 'config.php';
include 'header.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$order_id = intval($_GET['id']);
$sql = "SELECT * FROM orders WHERE id = $order_id";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    header("Location: index.php");
    exit();
}

$order = $result->fetch_assoc();
?>

<main class="container">
    <div class="thank-you">
        <h1>Дякуємо за ваше замовлення!</h1>
        <p>Ваше замовлення №<?php echo $order['id']; ?> успішно оформлено.</p>
        <p>Ми зв'яжемося з вами найближчим часом для підтвердження замовлення.</p>
        
        <div class="order-details">
            <h2>Деталі замовлення</h2>
            <p><strong>Ім'я:</strong> <?php echo htmlspecialchars($order['customer_name']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($order['customer_email']); ?></p>
            <p><strong>Телефон:</strong> <?php echo htmlspecialchars($order['customer_phone']); ?></p>
            <p><strong>Адреса:</strong> <?php echo htmlspecialchars($order['customer_address']); ?></p>
            <p><strong>Дата замовлення:</strong> <?php echo date('d.m.Y H:i', strtotime($order['order_date'])); ?></p>
            <p><strong>Статус:</strong> <?php 
                switch ($order['status']) {
                    case 'new': echo 'Нове'; break;
                    case 'processing': echo 'В обробці'; break;
                    case 'completed': echo 'Виконане'; break;
                }
            ?></p>
        </div>
        
        <div class="order-items">
            <h2>Товари</h2>
            <table>
                <thead>
                    <tr>
                        <th>Товар</th>
                        <th>Кількість</th>
                        <th>Ціна</th>
                        <th>Сума</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT p.name, oi.quantity, oi.price 
                            FROM order_items oi 
                            JOIN products p ON oi.product_id = p.id 
                            WHERE oi.order_id = $order_id";
                    $result = $conn->query($sql);
                    $total = 0;
                    
                    while ($row = $result->fetch_assoc()):
                        $sum = $row['price'] * $row['quantity'];
                        $total += $sum;
                    ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo $row['quantity']; ?></td>
                        <td><?php echo number_format($row['price'], 2); ?> грн</td>
                        <td><?php echo number_format($sum, 2); ?> грн</td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="3">Загальна сума:</th>
                        <th><?php echo number_format($total, 2); ?> грн</th>
                    </tr>
                </tfoot>
            </table>
        </div>
        
        <a href="products.php" class="btn">Повернутися до магазину</a>
    </div>
</main>

<?php include 'footer.php'; ?>