<?php
include 'config.php';
include 'header.php';

$errors = array();
$success = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $message = trim($_POST['message']);
    
    // Валідація даних
    if (empty($name)) {
        $errors['name'] = "Будь ласка, введіть ваше ім'я";
    }
    
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Будь ласка, введіть коректний email";
    }
    
    if (empty($message)) {
        $errors['message'] = "Будь ласка, введіть ваше повідомлення";
    }
    
    if (empty($errors)) {
        // Відправлення email (заглушка)
        $to = "info@honey-shop.com.ua";
        $subject = "Повідомлення з сайту Honey Shop від $name";
        $headers = "From: $email\r\n";
        $headers .= "Reply-To: $email\r\n";
        $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
        
        $email_body = "Ім'я: $name\n";
        $email_body .= "Email: $email\n\n";
        $email_body .= "Повідомлення:\n$message";
        
        // У реальному додатку використовуйте mail() або бібліотеку для відправки email
        // mail($to, $subject, $email_body, $headers);
        
        $success = true;
    }
}
?>

<main class="container">
    <h1>Контакти</h1>
    
    <?php if ($success): ?>
        <div class="alert success">
            Дякуємо за ваше повідомлення! Ми зв'яжемося з вами найближчим часом.
        </div>
    <?php else: ?>
        <?php if (!empty($errors)): ?>
            <div class="alert error">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo $error; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        
        <div class="contact-container">
            <div class="contact-form">
                <h2>Напишіть нам</h2>
                <form action="contact.php" method="post">
                    <div class="form-group">
                        <label for="name">Ім'я*</label>
                        <input type="text" id="name" name="name" value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email*</label>
                        <input type="email" id="email" name="email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="message">Повідомлення*</label>
                        <textarea id="message" name="message" required><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <button type="submit" class="btn">Надіслати</button>
                    </div>
                </form>
            </div>
            
            <div class="contact-info">
                <h2>Наші контакти</h2>
                <p><strong>Адреса:</strong> м. Київ, вул. Медова, 15</p>
                <p><strong>Телефон:</strong> +380 (67) 123-45-67</p>
                <p><strong>Email:</strong> info@honey-shop.com.ua</p>
                <p><strong>Години роботи:</strong></p>
                <p>Пн-Пт: 9:00 - 18:00</p>
                <p>Сб: 10:00 - 15:00</p>
                <p>Нд: вихідний</p>
                
                <h3>Ми в соціальних мережах</h3>
                <div class="social-links">
                    <a href="#" class="social-link">Facebook</a>
                    <a href="#" class="social-link">Instagram</a>
                    <a href="#" class="social-link">Telegram</a>
                </div>
            </div>
        </div>
    <?php endif; ?>
    
<!-- Змінюємо блок з картою у файлі contact.php -->
<div class="map">
    <h2>Ми на карті</h2>
    <div id="google-map" style="height: 400px; width: 100%; border-radius: 10px;"></div>
    
    <script>
        function initMap() {
            // Координати магазину "Бджолиний Рай" на вулиці Богдана Хмельницького, 42
            var location = {lat: 50.450823, lng: 30.461910};
            var map = new google.maps.Map(document.getElementById('google-map'), {
                zoom: 17,
                center: location,
                styles: [
                    {
                        "featureType": "poi",
                        "stylers": [
                            {"visibility": "off"}
                        ]
                    }
                ]
            });
            
            var marker = new google.maps.Marker({
                position: location,
                map: map,
                title: 'Бджолиний Рай - магазин меду',
                icon: {
                    url: "https://maps.google.com/mapfiles/ms/icons/yellow-dot.png"
                }
            });
            
            var infoWindow = new google.maps.InfoWindow({
                content: '<div style="padding: 10px;">' +
                         '<h3 style="color: #d4a017; margin-bottom: 5px;">Бджолиний Рай</h3>' +
                         '<p style="margin-bottom: 5px;">м. Київ, вул. Богдана Хмельницького, 42</p>' +
                         '<p style="margin-bottom: 0;">⏰ 9:00 - 19:00 щодня</p>' +
                         '</div>'
            });
            
            marker.addListener('click', function() {
                infoWindow.open(map, marker);
            });
            
            // Відкриваємо інфовікно автоматично
            infoWindow.open(map, marker);
        }
    </script>
    <script async defer
        src="https://maps.googleapis.com/maps/api/js?key=ВАШ_API_КЛЮЧ&callback=initMap&language=uk&region=UA">
    </script>
</div>
</main>

<?php include 'footer.php'; ?>