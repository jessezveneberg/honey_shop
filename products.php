<?php
include 'config.php';
include 'header.php';

// Пошуковий запит
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
// Фільтр за ціною
$min_price = isset($_GET['min_price']) ? floatval($_GET['min_price']) : 0;
$max_price = isset($_GET['max_price']) ? floatval($_GET['max_price']) : 10000;
// Сортування
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'name_asc';
?>

<main class="container">
    <h1>Наші продукти</h1>
    
    <div class="product-filters">
        <form method="get" action="products.php" class="filter-form">
            <div class="filter-group">
                <input type="text" name="search" placeholder="Пошук товарів..." value="<?php echo htmlspecialchars($search); ?>">
            </div>
            
            <div class="filter-group price-filter">
                <label>Ціна:</label>
                <input type="number" name="min_price" placeholder="від" min="0" step="10" value="<?php echo $min_price; ?>">
                <span>-</span>
                <input type="number" name="max_price" placeholder="до" min="0" step="10" value="<?php echo $max_price; ?>">
            </div>
            
            <div class="filter-group">
                <select name="sort">
                    <option value="name_asc" <?php echo $sort == 'name_asc' ? 'selected' : ''; ?>>За назвою (А-Я)</option>
                    <option value="name_desc" <?php echo $sort == 'name_desc' ? 'selected' : ''; ?>>За назвою (Я-А)</option>
                    <option value="price_asc" <?php echo $sort == 'price_asc' ? 'selected' : ''; ?>>За зростанням ціни</option>
                    <option value="price_desc" <?php echo $sort == 'price_desc' ? 'selected' : ''; ?>>За спаданням ціни</option>
                </select>
            </div>
            
            <button type="submit" class="btn">Застосувати</button>
            <a href="products.php" class="btn btn-secondary">Скинути</a>
        </form>
    </div>
    
    <div class="product-grid">
        <?php
        // Підготовка SQL запиту
        $sql = "SELECT * FROM products WHERE quantity > 0";
        $params = [];
        
        if (!empty($search)) {
            $sql .= " AND (name LIKE ? OR description LIKE ?)";
            $search_term = "%$search%";
            $params[] = $search_term;
            $params[] = $search_term;
        }
        
        if ($min_price > 0 || $max_price < 10000) {
            $sql .= " AND price BETWEEN ? AND ?";
            $params[] = $min_price;
            $params[] = $max_price;
        }
        
        // Сортування
        switch ($sort) {
            case 'price_asc': $sql .= " ORDER BY price ASC"; break;
            case 'price_desc': $sql .= " ORDER BY price DESC"; break;
            case 'name_asc': $sql .= " ORDER BY name ASC"; break;
            case 'name_desc': $sql .= " ORDER BY name DESC"; break;
            default: $sql .= " ORDER BY name ASC";
        }
        
        // Виконання запиту
        $stmt = $conn->prepare($sql);
        
        if (!empty($params)) {
            $types = str_repeat('s', count($params));
            $stmt->bind_param($types, ...$params);
        }
        
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo '<div class="product-card">';
                echo '<img src="images/' . htmlspecialchars($row['image']) . '" alt="' . htmlspecialchars($row['name']) . '">';
                echo '<h3>' . htmlspecialchars($row['name']) . '</h3>';
                echo '<p>' . htmlspecialchars($row['description']) . '</p>';
                echo '<div class="price">' . number_format($row['price'], 2) . ' грн</div>';
                
                echo '<form action="add_to_cart.php" method="post" class="add-to-cart-form">';
                echo '<input type="hidden" name="product_id" value="' . $row['id'] . '">';
                echo '<div class="quantity-selector">';
                echo '<label for="quantity_' . $row['id'] . '">Кількість:</label>';
                echo '<input type="number" id="quantity_' . $row['id'] . '" name="quantity" value="1" min="1" max="' . $row['quantity'] . '">';
                echo '</div>';
                echo '<button type="submit" class="btn">Додати до кошика</button>';
                echo '</form>';
                
                echo '<a href="product.php?id=' . $row['id'] . '" class="btn btn-secondary">Детальніше</a>';
                echo '</div>';
            }
        } else {
            echo '<p class="no-products">Товарів за вашими критеріями не знайдено.</p>';
        }
        
        $stmt->close();
        ?>
    </div>
</main>

<?php include 'footer.php'; ?>