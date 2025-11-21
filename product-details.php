<?php
session_start();

// NOTE: PHPMailer requirements (autoload.php, .env config) are assumed to be present
// For this update, the checkout form submission logic is simplified/removed, 
// as the primary checkout flow now goes via the cart page (cart.php).

// Include the database configuration
require_once 'config/db.php';

$success_message = $_SESSION['success_message'] ?? '';
$error_message = $_SESSION['error_message'] ?? '';
unset($_SESSION['success_message'], $_SESSION['error_message']);

// --- DATA FETCHING ---
$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($product_id === 0) {
    header("Location: products.php");
    exit();
}

$stmt = $conn->prepare("SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON p.category_id = c.id WHERE p.id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();
$stmt->close();

// --- GET DYNAMIC COLORS (Assuming config.php defines these) ---
// If config.php is not present, define defaults for safety
$primary_color = '#115E59';
$text_on_primary = '#ffffff';
// Include if external config is guaranteed
// include_once 'config.php';

$images = [];
if ($product) {
    // Collect non-empty images
    for ($i = 1; $i <= 4; $i++) {
        if (!empty($product['image' . $i])) {
            $images[] = $product['image' . $i];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $product ? htmlspecialchars($product['name']) : 'Product Not Found' ?> - E-commerce Store</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: <?= htmlspecialchars($primary_color); ?>;
            --text-on-primary: <?= htmlspecialchars($text_on_primary); ?>;
        }
        body { font-family: 'Poppins', sans-serif; background-color: #f8fafc; }
        .main-image { transition: opacity 0.3s ease-in-out; }
        .thumbnail { transition: all 0.2s ease-in-out; border: 2px solid transparent; }
        .thumbnail.active, .thumbnail:hover { border-color: var(--primary-color); transform: scale(1.05); }

        /* Custom Quantity Input Style */
        .quantity-control {
            border: 2px solid #e5e7eb;
            border-radius: 0.75rem;
            overflow: hidden;
            box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);
        }
    </style>
</head>
<body class="bg-gray-50">

    <?php include 'navbar.php'; ?>
    <div class="pt-28 lg:pt-32"></div>

    <div class="container mx-auto px-4 py-8 lg:py-12">

        <!-- Messages -->
        <?php if ($success_message): ?>
            <div id="alert-box" data-aos="fade-down" class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg shadow-md mb-6 flex justify-between items-center">
                <div>
                    <i class="fa-solid fa-check-circle mr-3"></i>
                    <span><?= htmlspecialchars($success_message) ?></span>
                </div>
                <button onclick="document.getElementById('alert-box').style.display='none'"><i class="fa-solid fa-times"></i></button>
            </div>
        <?php endif; ?>
        <?php if ($error_message): ?>
             <div id="alert-box-error" data-aos="fade-down" class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg shadow-md mb-6 flex justify-between items-center">
                <div>
                    <i class="fa-solid fa-exclamation-circle mr-3"></i>
                    <span><?= htmlspecialchars($error_message) ?></span>
                </div>
                <button onclick="document.getElementById('alert-box-error').style.display='none'"><i class="fa-solid fa-times"></i></button>
            </div>
        <?php endif; ?>

        <!-- Product Detail Content -->
        <?php if (!$product): ?>
            <div class="text-center py-20 bg-white rounded-2xl shadow-xl" data-aos="zoom-in">
                <i class="fa-solid fa-circle-exclamation fa-4x text-red-400 mb-4"></i>
                <h1 class="text-4xl font-bold text-gray-800">Product Not Found</h1>
                <a href="products.php" class="mt-6 inline-block bg-[var(--primary-color)] text-[var(--text-on-primary)] font-bold py-3 px-6 rounded-xl hover:brightness-90 transition duration-300">
                    <i class="fa-solid fa-arrow-left mr-2"></i> Back to Products
                </a>
            </div>
        <?php else: ?>
            <div class="bg-white p-6 lg:p-10 rounded-2xl shadow-xl">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12">

                    <!-- Image Gallery -->
                    <div data-aos="fade-right" data-aos-duration="800">
                        <div class="mb-4 rounded-xl overflow-hidden border border-gray-100 shadow-lg">
                            <img id="main-image" src="uploads/products/<?= htmlspecialchars($images[0] ?? 'placeholder.jpg') ?>" alt="Main product image" class="w-full h-auto object-cover main-image aspect-square">
                        </div>
                        <div class="grid grid-cols-4 gap-3">
                            <?php foreach ($images as $index => $image): ?>
                                <img src="uploads/products/<?= htmlspecialchars($image) ?>" alt="Product thumbnail <?= $index + 1 ?>"
                                     class="thumbnail w-full h-24 object-cover rounded-lg cursor-pointer <?= $index === 0 ? 'active' : '' ?>"
                                     onclick="changeImage('uploads/products/<?= htmlspecialchars($image) ?>', this)"
                                     data-aos="fade-up" data-aos-delay="<?= 100 + ($index * 50) ?>">
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Details and Action Buttons -->
                    <div data-aos="fade-left" data-aos-duration="800" data-aos-delay="200">
                        <a href="products.php" class="text-sm text-[var(--primary-color)] hover:underline mb-4 inline-block font-medium"><i class="fa-solid fa-arrow-left mr-1"></i> Back to products</a>

                        <span class="inline-block bg-[var(--primary-color)]/10 text-[var(--primary-color)] text-sm font-bold px-4 py-1.5 rounded-full mb-3 tracking-wider">
                            <i class="fa-solid fa-layer-group mr-1"></i> <?= htmlspecialchars($product['category_name']) ?>
                        </span>

                        <h1 class="text-3xl lg:text-4xl font-extrabold text-gray-900 tracking-tight mb-4"><?= htmlspecialchars($product['name']) ?></h1>

                        <div class="flex items-end justify-between border-b pb-4 mb-6">
                             <p class="text-4xl font-extrabold text-red-600 animate-pulse">
                                <i class="fa-solid fa-indian-rupee-sign text-3xl mr-1"></i><?= number_format($product['price'], 2) ?>
                            </p>
                            <p class="text-lg text-gray-500 font-medium">In Stock: <span class="text-green-600 font-bold">100+</span></p>
                        </div>

                        <!-- Quantity and Add to Cart -->
                        <div class="mt-8 flex items-center space-x-4" data-product-id="<?= $product_id ?>" data-product-name="<?= htmlspecialchars($product['name']) ?>" id="product-actions">

                            <!-- Quantity Input -->
                            <div class="quantity-control flex items-center">
                                <button id="qty-minus" class="px-4 py-3 text-gray-600 hover:bg-gray-100 transition"><i class="fa-solid fa-minus"></i></button>
                                <input type="number" id="quantity-input" value="1" min="1" max="99" class="w-16 text-center text-xl font-bold text-gray-800 focus:outline-none bg-white">
                                <button id="qty-plus" class="px-4 py-3 text-gray-600 hover:bg-gray-100 transition"><i class="fa-solid fa-plus"></i></button>
                            </div>

                            <!-- BIG Add to Cart Button -->
                            <button id="addToCartBtn" class="flex-grow bg-[var(--primary-color)] text-[var(--text-on-primary)] hover:brightness-90 font-bold py-4 px-6 rounded-xl text-lg transition duration-300 transform hover:scale-[1.01] flex items-center justify-center shadow-xl shadow-[var(--primary-color)]/30"
                                data-aos="zoom-in-up" data-aos-delay="300">
                                <i class="fa-solid fa-cart-plus mr-3 fa-lg"></i>
                                <span>Add to Cart</span>
                            </button>
                        </div>
                        
                         <!-- Quick Buy Button -->
                         <button id="buyNowBtn" class="w-full mt-4 btn-secondary font-bold py-3 px-6 rounded-xl text-lg transition duration-300 transform hover:scale-[1.01] flex items-center justify-center border-2 border-red-500 text-red-500 hover:bg-red-500 hover:text-white"
                                data-aos="zoom-in-up" data-aos-delay="400">
                                <i class="fa-solid fa-bolt mr-3 fa-lg"></i>
                                <span>Buy Now (Go to Cart)</span>
                            </button>

                        <!-- Description -->
                        <div class="mt-10 pt-6 border-t border-gray-100">
                            <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center"><i class="fa-solid fa-circle-info text-[var(--primary-color)] mr-2"></i>Product Description</h2>
                            <div class="text-gray-600 leading-relaxed space-y-4 prose max-w-none"><?= nl2br(htmlspecialchars($product['description'])) ?></div>
                        </div>

                        <!-- Features/Highlights -->
                        <div class="mt-8 p-6 bg-gray-50 rounded-xl" data-aos="fade-up" data-aos-delay="500">
                            <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center"><i class="fa-solid fa-star-of-life text-yellow-500 mr-2"></i>Key Features</h3>
                            <ul class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-gray-700">
                                <li class="flex items-center"><i class="fa-solid fa-shield-halved text-green-500 mr-3"></i>Guaranteed Quality</li>
                                <li class="flex items-center"><i class="fa-solid fa-truck-fast text-blue-500 mr-3"></i>Fast Shipping Available</li>
                                <li class="flex items-center"><i class="fa-solid fa-thumbs-up text-orange-500 mr-3"></i>Highly Recommended</li>
                                <li class="flex items-center"><i class="fa-solid fa-clock-rotate-left text-gray-500 mr-3"></i>Easy Returns</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Confirmation/Alert Modal (replaces alert()) -->
    <div id="messageModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 hidden">
        <div class="fixed inset-0 bg-gray-900/50"></div>
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-sm mx-auto p-6 text-center z-10" data-aos="zoom-in">
            <i id="message-icon" class="fa-solid fa-check-circle fa-3x text-[var(--primary-color)] mb-4 animate-bounce"></i>
            <h3 id="message-title" class="text-xl font-bold text-gray-800 mb-2">Item Added!</h3>
            <p id="message-content" class="text-gray-600 mb-6">The product has been successfully added to your cart.</p>
            <button id="closeMessageModalBtn" class="bg-[var(--primary-color)] text-white font-semibold py-2 px-6 rounded-lg hover:brightness-90 transition">
                 <i class="fa-solid fa-check mr-2"></i>Continue Shopping
            </button>
        </div>
    </div>


    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 700, once: true, easing: 'ease-in-out-quad' });

        // --- Core Data ---
        const productId = document.getElementById('product-actions').getAttribute('data-product-id');
        const productName = document.getElementById('product-actions').getAttribute('data-product-name');
        const quantityInput = document.getElementById('quantity-input');

        // --- Cart Utility (Assuming functions exist in navbar.php's global scope) ---
        function addToCart(id, qty = 1) {
            const cart = window.getCartItems();
            for (let i = 0; i < qty; i++) {
                cart.push(id);
            }
            localStorage.setItem('cart', JSON.stringify(cart));

            if (window.updateCartCount && window.animateCartBadge) {
                window.updateCartCount();
                window.animateCartBadge();
            }
        }

        // --- Modal & Message Logic (Replaces alerts) ---
        const messageModal = document.getElementById('messageModal');
        const closeMessageModalBtn = document.getElementById('closeMessageModalBtn');
        const messageTitle = document.getElementById('message-title');
        const messageContent = document.getElementById('message-content');

        function showMessage(title, content) {
            messageTitle.textContent = title;
            messageContent.textContent = content;
            messageModal.classList.remove('hidden');
        }

        if (closeMessageModalBtn) {
             closeMessageModalBtn.addEventListener('click', () => messageModal.classList.add('hidden'));
        }

        // --- Event Listeners ---
        const addToCartBtn = document.getElementById('addToCartBtn');
        const buyNowBtn = document.getElementById('buyNowBtn');
        const qtyMinus = document.getElementById('qty-minus');
        const qtyPlus = document.getElementById('qty-plus');

        // Add to Cart Logic
        if (addToCartBtn) {
            addToCartBtn.addEventListener('click', () => {
                const qty = parseInt(quantityInput.value) || 1;
                addToCart(productId, qty);
                showMessage('Added to Cart!', `${qty} x "${productName}" added to your shopping cart.`);
            });
        }
        
        // Buy Now Logic: Adds to cart and redirects to cart.php
        if (buyNowBtn) {
            buyNowBtn.addEventListener('click', () => {
                const qty = parseInt(quantityInput.value) || 1;
                addToCart(productId, qty);
                window.location.href = 'cart.php';
            });
        }

        // Quantity Control
        if (qtyMinus) {
            qtyMinus.addEventListener('click', () => {
                let currentQty = parseInt(quantityInput.value);
                if (currentQty > 1) {
                    quantityInput.value = currentQty - 1;
                }
            });
        }

        if (qtyPlus) {
            qtyPlus.addEventListener('click', () => {
                let currentQty = parseInt(quantityInput.value);
                quantityInput.value = currentQty + 1;
            });
        }

        // Image Gallery
        const mainImage = document.getElementById('main-image');
        const thumbnails = document.querySelectorAll('.thumbnail');
        function changeImage(newSrc, clickedThumbnail) {
            if (!mainImage) return;
            mainImage.style.opacity = 0;
            setTimeout(() => {
                mainImage.src = newSrc;
                mainImage.style.opacity = 1;
            }, 300);
            thumbnails.forEach(thumb => thumb.classList.remove('active'));
            clickedThumbnail.classList.add('active');
        }

    </script>
</body>
</html>