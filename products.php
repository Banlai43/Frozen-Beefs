<?php include 'header.php'; ?>

    <main>
        <section class="products-header">
            <div class="container">
                <h2><?php echo $lang['our_meats']; ?></h2>
                <div class="filter-sort-controls">
                    <div class="search-box">
                        <input type="text" id="searchProduct" placeholder="<?php echo $lang['search_products_placeholder']; ?>" onkeyup="filterProducts()">
                    </div>
                    <div class="filter-group">
                        <label for="meatType"><?php echo $lang['meat_type_label']; ?>:</label>
                        <select id="meatType" onchange="filterProducts()">
                            <option value="all"><?php echo $lang['all_option']; ?></option>
                            <?php
                            // ดึงประเภทสินค้าจากฐานข้อมูล
                            $type_query = "SELECT DISTINCT product_type FROM products WHERE product_type IS NOT NULL AND product_type != '' ORDER BY product_type";
                            $type_result = $connect->query($type_query);
                            while($type_row = $type_result->fetch_assoc()){
                                $original_db_value = $type_row['product_type'];
                                $product_type_key = str_replace(' ', '_', strtolower($original_db_value));
                                $display_text = $lang['product_type_' . $product_type_key] ?? htmlspecialchars($original_db_value);
                                echo '<option value="' . htmlspecialchars($original_db_value) . '">' . $display_text . '</option>';
                            }
                            ?>
                        </select>
                    </div>
                </div>
            </div>
        </section>

        <section class="products-grid-section">
            <div class="container">
                <div class="products-grid" id="productsGrid">
                    <?php
                    $sql = "SELECT * FROM products ORDER BY id ASC";
                    $result = $connect->query($sql);
                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                    ?>
                            <div class="product-card" data-type="<?php echo htmlspecialchars(strtolower($row['product_type'])); ?>" data-name="<?php echo htmlspecialchars(strtolower($row['name'])); ?>">
                                <img src="<?php echo htmlspecialchars($row['image_url']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
                                <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                                <p class="product-id"><?php echo $lang['product_code_label']; ?>: <?php echo htmlspecialchars($row['product_code']); ?></p>
                                <p class="product-price"><?php echo $lang['price_label']; ?>: ฿<?php echo number_format($row['price'], 2); ?>/KG.</p>
                                <div class="product-actions">
                                    <?php if (isset($_SESSION['user_id'])): ?>
                                    <form action="cart_actions.php" method="POST" class="add-to-cart-form">
                                        <input type="hidden" name="cart_action" value="add">
                                        <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                                        <input type="number" name="quantity" value="1" min="1" class="quantity-input">
                                        <button type="submit" class="btn btn-add-cart">
                                        <i class="fas fa-cart-plus"></i> <?php echo $lang['add_to_cart_button']; ?></button>
                                    </form>
                                    <?php else: ?>
                                        <a href="login.php" class="btn btn-primary" style="width: 100%;"><i class="fas fa-sign-in-alt"></i> <?php echo $lang['login_to_add_cart']; ?></a>
                                    <?php endif; ?>
                                </div>
                            </div>
                    <?php
                        }
                    } else {
                        echo "<p>" . $lang['no_products_found'] . "</p>";
                    }
                    ?>
                </div>
            </div>
        </section>
    </main>

    <?php include 'footer.php'; ?>

</body>
</html>