<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['order_id'])) {
    header("Location: login.php");
    exit();
}

$order_id = intval($_GET['order_id']);
$user_id = $_SESSION['user_id'];

// Перевіряємо чи замовлення належить користувачу
$stmt = $conn->prepare("SELECT id, total_amount FROM orders WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $order_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    header("Location: profile.php");
    exit();
}

$order = $result->fetch_assoc();
$stmt->close();

// Підключення LiqPay SDK
require_once 'liqpay/liqpay.inc.php';

$liqpay = new LiqPay('your_public_key', 'your_private_key');
$html = $liqpay->cnb_form(array(
    'action'         => 'pay',
    'amount'         => $order['total_amount'],
    'currency'       => 'UAH',
    'description'    => 'Оплата замовлення №' . $order['id'],
    'order_id'       => $order['id'],
    'version'        => '3',
    'result_url'     => 'https://вашсайт.com/payment_result.php',
    'server_url'     => 'https://вашсайт.com/payment_callback.php'
));

// Оновлюємо статус замовлення
$stmt = $conn->prepare("UPDATE orders SET status = 'processing' WHERE id = ?");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Оплата замовлення</title>
    <?php include 'header.php'; ?>
</head>
<body>
    <main class="container">
        <h1>Оплата замовлення №<?php echo $order_id; ?></h1>
        <p>Сума до оплати: <?php echo number_format($order['total_amount'], 2); ?> грн</p>
        
        <div class="payment-container">
            <?php echo $html; ?>
            <p>Після успішної оплати ви будете перенаправлені на сторінку з підтвердженням.</p>
        </div>
    </main>
    
    <?php include 'footer.php'; ?>
</body>
</html>