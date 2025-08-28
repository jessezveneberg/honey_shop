<?php
session_start();
include 'config.php';
include 'header.php';
?>

<main class="container">
    <h1>Ваш кошик</h1>
    
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert success">
            <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
        </div>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert error">
            <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>
    
    <?php if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])): ?>
        <p>Ваш кошик порожній</p>
        <a href="products.php" class="btn">Продовжити покупки</a>
    <?php else: ?>
        <div class="cart-items">
            <table>
                <thead>
                    <tr>
                        <th>Товар</th>
                        <th>Ціна</th>
                        <th>Кількість</th>
                        <th>Сума</th>
                        <th>Дії</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $total = 0;
                    foreach ($_SESSION['cart'] as $id => $item):
                        $sum = $item['price'] * $item['quantity'];
                        $total += $sum;
                    ?>
                    <tr>
                        <td><?php echo htmlspecialchars($item['name']); ?></td>
                        <td><?php echo number_format($item['price'], 2); ?> грн</td>
                        <td>
                            <form action="update_cart.php" method="post" class="quantity-form">
                                <input type="hidden" name="product_id" value="<?php echo $id; ?>">
                                <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" min="1">
                                <button type="submit" class="btn-small">Оновити</button>
                            </form>
                        </td>
                        <td><?php echo number_format($sum, 2); ?> грн</td>
                        <td>
                            <a href="remove_from_cart.php?id=<?php echo $id; ?>" class="btn-small btn-danger">Видалити</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="3">Загальна сума:</th>
                        <th colspan="2"><?php echo number_format($total, 2); ?> грн</th>
                    </tr>
                </tfoot>
            </table>
            
            <div class="cart-actions">
                <a href="products.php" class="btn">Продовжити покупки</a>
                <a href="checkout.php" class="btn">Оформити замовлення</a>
            </div>
        </div>
    <?php endif; ?>
</main>

<?php include 'footer.php'; ?>