<?php
include 'config.php';
include 'header.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    if (empty($email)) $errors[] = "Введіть email";
    if (empty($password)) $errors[] = "Введіть пароль";
    
    if (empty($errors)) {
        $stmt = $conn->prepare("SELECT id, name, email, password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();
            
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];
                
                $_SESSION['success'] = "Ви успішно увійшли!";
                header("Location: profile.php");
                exit();
            } else {
                $errors[] = "Невірний пароль";
            }
        } else {
            $errors[] = "Користувача з таким email не знайдено";
        }
        $stmt->close();
    }
}
?>

<main class="container">
    <h1>Вхід</h1>
    
    <?php if (!empty($errors)): ?>
        <div class="alert error">
            <?php foreach ($errors as $error): ?>
                <p><?php echo $error; ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    
    <form action="login.php" method="post" class="auth-form">
        <div class="form-group">
            <label for="email">Email*</label>
            <input type="email" id="email" name="email" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
        </div>
        
        <div class="form-group">
            <label for="password">Пароль*</label>
            <input type="password" id="password" name="password" required>
        </div>
        
        <div class="form-group">
            <button type="submit" class="btn">Увійти</button>
        </div>
        
        <p>Ще не зареєстровані? <a href="register.php">Створити акаунт</a></p>
    </form>
</main>

<?php include 'footer.php'; ?>