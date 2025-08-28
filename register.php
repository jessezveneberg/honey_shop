<?php
include 'config.php';
include 'header.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);

    // Валідація
    if (empty($name)) $errors[] = "Введіть ім'я";
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Введіть коректний email";
    if (empty($password)) $errors[] = "Введіть пароль";
    if ($password !== $confirm_password) $errors[] = "Паролі не співпадають";
    if (strlen($password) < 6) $errors[] = "Пароль повинен містити щонайменше 6 символів";

    // Перевірка чи email вже існує
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) $errors[] = "Цей email вже зареєстрований";
    $stmt->close();

    if (empty($errors)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (name, email, password, phone, address) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $name, $email, $hashed_password, $phone, $address);
        
        if ($stmt->execute()) {
            $_SESSION['success'] = "Реєстрація успішна! Тепер ви можете увійти.";
            header("Location: login.php");
            exit();
        } else {
            $errors[] = "Помилка реєстрації: " . $conn->error;
        }
        $stmt->close();
    }
}
?>

<main class="container">
    <h1>Реєстрація</h1>
    
    <?php if (!empty($errors)): ?>
        <div class="alert error">
            <?php foreach ($errors as $error): ?>
                <p><?php echo $error; ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    
    <form action="register.php" method="post" class="auth-form">
        <div class="form-group">
            <label for="name">Ім'я*</label>
            <input type="text" id="name" name="name" required value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
        </div>
        
        <div class="form-group">
            <label for="email">Email*</label>
            <input type="email" id="email" name="email" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
        </div>
        
        <div class="form-group">
            <label for="password">Пароль* (мінімум 6 символів)</label>
            <input type="password" id="password" name="password" required>
        </div>
        
        <div class="form-group">
            <label for="confirm_password">Підтвердіть пароль*</label>
            <input type="password" id="confirm_password" name="confirm_password" required>
        </div>
        
        <div class="form-group">
            <label for="phone">Телефон</label>
            <input type="tel" id="phone" name="phone" value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
        </div>
        
        <div class="form-group">
            <label for="address">Адреса</label>
            <textarea id="address" name="address"><?php echo isset($_POST['address']) ? htmlspecialchars($_POST['address']) : ''; ?></textarea>
        </div>
        
        <div class="form-group">
            <button type="submit" class="btn">Зареєструватися</button>
        </div>
        
        <p>Вже маєте акаунт? <a href="login.php">Увійти</a></p>
    </form>
</main>

<?php include 'footer.php'; ?>