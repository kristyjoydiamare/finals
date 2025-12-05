<?php
include 'database.php';

// Delete product if 'delete' is set in URL
if (isset($_GET['delete'])) {
    $product_id = intval($_GET['delete']);
    
    try {
        // Delete related order items first
        $stmt1 = $conn->prepare("DELETE FROM order_items WHERE product_id = ?");
        $stmt1->bind_param("i", $product_id);
        $stmt1->execute();
        $stmt1->close();
        
        // Delete the product
        $stmt2 = $conn->prepare("DELETE FROM products WHERE product_id = ?");
        $stmt2->bind_param("i", $product_id);
        $stmt2->execute();
        $stmt2->close();
        
        header("Location: index.php");
        exit;
    } catch (Exception $e) {
        echo "Error deleting product: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>TeAmo</title>
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<div class="container">

  <!-- NAVIGATION -->
  <nav class="nav">
    <div class="nav-logo">
      <img src="uploads/coffee-removebg-preview.png" alt="Coffee Icon" class="nav-logo-icon">
      <h1>TeAMo</h1>
    </div>

    <div class="nav-links">
      <a href="#coffee-section">Coffee</a>
      <a href="orders.php">Orders</a>
      <a href="customers.php">Customers</a>
      <a href="manage_categories.php">Manage Categories</a>
      <a href="#about-section">About</a>
      <a href="#contact-section">Contact</a>
    </div>
  </nav>

  <!-- HERO SECTION -->
  <section class="hero">
    <div class="hero-intro">
      <h1>Taste the Tea You Deserve – Shake it, Sip it, Love it.</h1>
      <button onclick="document.getElementById('coffee-section').scrollIntoView({ behavior: 'smooth' });">
        (^_^)
      </button>
   
  </section>

  <!-- PRODUCTS SECTION -->
  <section class="products" id="coffee-section">

    <div class="products-header-section">
      <h2 class="products-title">Choose a tea</h2>
      <a href="add_product.php" class="add-product-btn">Add Product</a>
    </div>

    <?php
    $sql = "SELECT p.*, c.category_name 
            FROM products p
            LEFT JOIN categories c ON p.category_id = c.category_id
            ORDER BY p.product_id DESC";
    $result = $conn->query($sql);

    if ($result->num_rows > 0):
        while ($row = $result->fetch_assoc()):
    ?>
        <div class="product">
            <!-- Product Image -->
            <?php if (!empty($row['prod_img']) && file_exists('uploads/' . $row['prod_img'])): ?>
                <img src="uploads/<?= htmlspecialchars($row['prod_img']) ?>" alt="Product Image">
            <?php else: ?>
                <div style="width:100%; height:200px; background:#e8d7d0; border-radius:12px 12px 0 0; 
                            display:flex; align-items:center; justify-content:center; color:#999; font-style: italic;">
                    No Image
                </div>
            <?php endif; ?>

            <div class="product-info">
                <h4><?= htmlspecialchars($row['product_name']) ?></h4>
                <div class="product-meta">
                    <span class="product-price">₱<?= htmlspecialchars($row['price']) ?></span>
                    <span class="product-category">
                        <?= !empty($row['category_name']) ? htmlspecialchars($row['category_name']) : 'Uncategorized' ?>
                    </span>
                </div>

                <?php
                $stock = intval($row['stock']);
                if ($stock > 10) {
                    $stock_class = 'stock-in';
                    $stock_text = '✓ In Stock';
                } elseif ($stock > 0) {
                    $stock_class = 'stock-low';
                    $stock_text = '⚠ Low Stock (' . $stock . ')';
                } else {
                    $stock_class = 'stock-out';
                    $stock_text = '✕ Out of Stock';
                }
                ?>
                <span class="stock-badge <?= $stock_class ?>"><?= $stock_text ?></span>
            </div>

            <div class="product-actions">
                <?php $is_out_of_stock = $stock <= 0; ?>
                <form method="POST" action="add_to_order.php" style="display:inline-block; width:100%;">
                    <input type="hidden" name="product_id" value="<?= $row['product_id'] ?>">
                    <input type="hidden" name="price_each" value="<?= $row['price'] ?>">
                    <button type="submit" class="add-cart-btn" 
                        <?= $is_out_of_stock ? "disabled style='opacity:0.6; cursor:not-allowed;'" : "" ?>>
                        Add to Cart
                    </button>
                </form>

                <a href="edit_product.php?product_id=<?= $row['product_id'] ?>" class="edit-btn" title="Edit Product">Edit</a>
                <a href="index.php?delete=<?= $row['product_id'] ?>" 
                   class="delete-btn" 
                   onclick="return confirm('Are you sure you want to delete this product?');" 
                   title="Delete Product">Delete</a>
            </div>
        </div>
    <?php
        endwhile;
    else:
        echo "<p style='grid-column: 1/-1; text-align: center; color: #999; padding: 40px;'>No products found. Create your first product to get started!</p>";
    endif;
    ?>

  </section>

  <!-- CONTACT SECTION -->
  <section class="contact" id="contact-section">
    <h3>Contact Us</h3>
    <div class="contact-info">
      <p><i class="fas fa-envelope"></i>
        <a href="mailto:kristydiamare@gmail.com">kristydiamare@gmail.com</a>
      </p>
    </div>
  </section>

</div>

</body>
</html>
