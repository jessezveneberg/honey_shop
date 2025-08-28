<?php
session_start();
include 'config.php';
include 'header.php';

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit();
}

// Якщо користувач авторизований, заповнюємо дані з профілю
$user_data = [];
if (isset($_SESSION['user_id'])) {
    $stmt = $conn->prepare("SELECT name, email, phone, address FROM users WHERE id = ?");
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    $user_data = $result->fetch_assoc();
    $stmt->close();
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $payment_method = trim($_POST['payment_method']);
    $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : NULL;
    
    // Валідація
    if (empty($name)) $errors['name'] = "Введіть ім'я";
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = "Введіть коректний email";
    if (empty($phone)) $errors['phone'] = "Введіть телефон";
    if (empty($address)) $errors['address'] = "Введіть адресу";
    if (empty($payment_method)) $errors['payment_method'] = "Виберіть спосіб оплати";
    
    if (empty($errors)) {
        $conn->begin_transaction();
        
        try {
            // Додаємо замовлення
            $stmt = $conn->prepare("INSERT INTO orders (user_id, customer_name, customer_email, customer_phone, customer_address, payment_method) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("isssss", $user_id, $name, $email, $phone, $address, $payment_method);
            $stmt->execute();
            $order_id = $stmt->insert_id;
            $stmt->close();
            
            // Додаємо товари замовлення
            $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            
            foreach ($_SESSION['cart'] as $product_id => $item) {
                $stmt->bind_param("iiid", $order_id, $product_id, $item['quantity'], $item['price']);
                $stmt->execute();
                
                // Оновлюємо кількість товару
                $conn->query("UPDATE products SET quantity = quantity - {$item['quantity']} WHERE id = $product_id");
            }
            
            $stmt->close();
            $conn->commit();
            
            // Відправляємо email (заглушка)
            // send_order_email($email, $order_id, $name);
            
            // Очищаємо кошик
            unset($_SESSION['cart']);
            
            // Перенаправляємо на сторінку подяки
            header("Location: thank_you.php?id=$order_id");
            exit();
        } catch (Exception $e) {
            $conn->rollback();
            $errors[] = "Помилка оформлення замовлення: " . $e->getMessage();
        }
    }
}
?>

<main class="container">
    <h1>Оформлення замовлення</h1>
    
    <?php if (!empty($errors)): ?>
        <div class="alert error">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?php echo $error; ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
    
    <div class="checkout-container">
        <form action="checkout.php" method="post" class="checkout-form">
            <h2>Контактні дані</h2>
            
            <div class="form-group">
                <label for="name">Ім'я та прізвище*</label>
                <input type="text" id="name" name="name" required value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : (isset($user_data['name']) ? htmlspecialchars($user_data['name']) : ''); ?>">
            </div>
            
            <div class="form-group">
                <label for="email">Email*</label>
                <input type="email" id="email" name="email" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : (isset($user_data['email']) ? htmlspecialchars($user_data['email']) : ''); ?>">
            </div>
            
            <div class="form-group">
                <label for="phone">Телефон*</label>
                <input type="tel" id="phone" name="phone" required value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : (isset($user_data['phone']) ? htmlspecialchars($user_data['phone']) : ''); ?>">
            </div>
            
            <div class="form-group">
                <label for="address">Адреса доставки*</label>
                <textarea id="address" name="address" required><?php echo isset($_POST['address']) ? htmlspecialchars($_POST['address']) : (isset($user_data['address']) ? htmlspecialchars($user_data['address']) : ''); ?></textarea>
            </div>
            
            <h2>Спосіб оплати</h2>
            <div class="form-group payment-methods">
                <label>
                    <input type="radio" name="payment_method" value="cash" required <?php echo (isset($_POST['payment_method']) && $_POST['payment_method'] == 'cash') ? 'checked' : 'checked'; ?>>
                    Готівкою при отриманні
                </label>
                <label>
                    <input type="radio" name="payment_method" value="card" <?php echo (isset($_POST['payment_method']) && $_POST['payment_method'] == 'card') ? 'checked' : ''; ?>>
                    Карткою онлайн
                </label>
            </div>
            
            <div class="form-group">
                <button type="submit" class="btn">Підтвердити замовлення</button>
            </div>
        </form>
        
        <div class="order-summary">
            <h2>Ваше замовлення</h2>
            <div class="order-items">
                <?php
                $total = 0;
                foreach ($_SESSION['cart'] as $id => $item):
                    $sum = $item['price'] * $item['quantity'];
                    $total += $sum;
                ?>
                <div class="order-item">
                    <span class="item-name"><?php echo htmlspecialchars($item['name']); ?> × <?php echo $item['quantity']; ?></span>
                    <span class="item-price"><?php echo number_format($sum, 2); ?> грн</span>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="order-total">
                <span>Загальна сума:</span>
                <span><?php echo number_format($total, 2); ?> грн</span>
            </div>
        </div>
    </div>
</main>

<?php include 'footer.php'; ?>