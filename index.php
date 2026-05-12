<?php
require_once 'includes/config.php';

// دریافت محصولات ویژه
$stmt = $pdo->query("SELECT * FROM products ORDER BY RAND() LIMIT 6");
$featured_products = $stmt->fetchAll();

// دریافت محصولات جدید
$stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC LIMIT 6");
$new_products = $stmt->fetchAll();

// تعداد آیتم‌های سبد خرید
$cart_count = 0;
if(isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM cart WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $cart_count = $stmt->fetch()['count'];
}
?>

<?php include 'includes/header.php'; ?>

<!-- بنر اصلی -->
<section class="main-banner">
    <h2>جواهراتی به زیبایی شما</h2>
    <p>در فروشگاه Avineh، زیورآلاتی بی‌نظیر با بالاترین کیفیت و مناسب‌ترین قیمت را تجربه کنید.</p>
    <a href="categories/jewelry.php" class="banner-btn">مشاهده محصولات</a>
</section>

<!-- محصولات ویژه -->
<section class="products-section">
    <h2 class="section-title">محصولات ویژه</h2>
    <div class="products-grid">
        <?php foreach($featured_products as $product): ?>
        <div class="product-card">
            <div class="product-image">
                <img src="images/products/<?php echo $product['image_path']; ?>" 
                     alt="<?php echo $product['name']; ?>">
            </div>
            <div class="product-info">
                <h3 class="product-title"><?php echo $product['name']; ?></h3>
                <p class="product-description"><?php echo substr($product['description'], 0, 60); ?>...</p>
                <div class="product-price"><?php echo number_format($product['price']); ?> تومان</div>
                <div class="product-actions">
                    <button class="btn-add-to-cart" data-product-id="<?php echo $product['id']; ?>">
                        <i class="fas fa-cart-plus"></i> افزودن به سبد
                    </button>
                    <button class="btn-view-details" 
                            onclick="window.location.href='product_details.php?id=<?php echo $product['id']; ?>'">
                        <i class="fas fa-eye"></i> مشاهده
                    </button>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- محصولات جدید -->
<section class="products-section">
    <h2 class="section-title">جدیدترین محصولات</h2>
    <div class="products-grid">
        <?php foreach($new_products as $product): ?>
        <div class="product-card">
            <div class="product-image">
                <img src="images/products/<?php echo $product['image_path']; ?>" 
                     alt="<?php echo $product['name']; ?>">
            </div>
            <div class="product-info">
                <h3 class="product-title"><?php echo $product['name']; ?></h3>
                <p class="product-description"><?php echo substr($product['description'], 0, 60); ?>...</p>
                <div class="product-price"><?php echo number_format($product['price']); ?> تومان</div>
                <div class="product-actions">
                    <button class="btn-add-to-cart" data-product-id="<?php echo $product['id']; ?>">
                        <i class="fas fa-cart-plus"></i> افزودن به سبد
                    </button>
                    <button class="btn-view-details" 
                            onclick="window.location.href='product_details.php?id=<?php echo $product['id']; ?>'">
                        <i class="fas fa-eye"></i> مشاهده
                    </button>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- بخش دسته‌بندی‌ها -->
<section class="categories-section">
    <h2 class="section-title">دسته‌بندی‌ها</h2>
    <div class="categories-grid">
        <div class="category-card" onclick="window.location.href='categories/jewelry.php'">
            <h3>بدلیجات</h3>
        </div>
        
        <div class="category-card" onclick="window.location.href='categories/gold.php'">
            <h3>طلا</h3>
        </div>
        
        <div class="category-card" onclick="window.location.href='categories/silver.php'">
            <h3>نقره</h3>
        </div>
    </div>
</section>

<script>
// تنظیم متغیر global برای وضعیت لاگین
window.isUserLoggedIn = <?php echo isset($_SESSION['user_id']) ? 'true' : 'false'; ?>;
window.cartCount = <?php echo $cart_count; ?>;
</script>

<?php include 'includes/footer.php'; ?>