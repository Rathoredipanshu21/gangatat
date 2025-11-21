<?php
session_start();
// --- STATIC COLOR DEFINITION ---
// Primary Color: Deep Teal/Green
$primary_color = '#115E59';
// Text on Primary: White
$text_on_primary = '#ffffff';

// --- DATABASE CONNECTION ---
// Assuming config/db.php defines $conn
include 'config/db.php';

// --- DATA FETCHING ---
$categories = [];
$products = [];
$max_price = 5000;

if ($conn) {
    // 1. Fetch all categories for the filter sidebar
    $category_result = $conn->query("SELECT id, name, icon_class FROM categories ORDER BY name ASC");
    if ($category_result) {
        while ($row = $category_result->fetch_assoc()) {
            $categories[] = $row;
        }
    }

    // 2. Fetch all products to be displayed and filtered
    $product_result = $conn->query("SELECT id, name, description, price, image1, category_id FROM products ORDER BY name ASC");
    $max_price_db = 0;
    if ($product_result) {
        while ($row = $product_result->fetch_assoc()) {
            $products[] = $row;
            if ($row['price'] > $max_price_db) {
                $max_price_db = $row['price'];
            }
        }
    }
    // Round up the max price
    $max_price = (ceil($max_price_db / 100) * 100);
    if ($max_price == 0) $max_price = 5000;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Products - E-commerce Store</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-color: <?= $primary_color ?>;
            --text-on-primary: <?= $text_on_primary ?>;
        }
        body { font-family: 'Poppins', sans-serif; background-color: #f8fafc; }

        input[type="range"]::-webkit-slider-thumb {
            -webkit-appearance: none;
            appearance: none;
            width: 20px;
            height: 20px;
            background: var(--primary-color);
            cursor: pointer;
            border-radius: 50%;
            margin-top: -6px;
            transition: all 0.2s;
        }
        input[type="range"]::-moz-range-thumb {
            width: 20px;
            height: 20px;
            background: var(--primary-color);
            cursor: pointer;
            border-radius: 50%;
        }
        .custom-checkbox-color {
             accent-color: var(--primary-color);
        }
        .card-button {
             transition: all 0.3s ease;
        }
        .card-button:hover {
            transform: scale(1.02);
            box-shadow: 0 10px 15px -3px rgba(17, 94, 89, 0.2);
        }
        .view-details-btn {
            border: 1px solid var(--primary-color);
            color: var(--primary-color);
            background-color: transparent;
        }
        .view-details-btn:hover {
            background-color: var(--primary-color);
            color: var(--text-on-primary);
        }
    </style>
</head>

<body class="bg-gray-50">
    <?php include 'navbar.php'; ?>
    <div class="pt-28 lg:pt-32"></div>

    <div class="container mx-auto px-4 py-8 lg:py-12">
        <header class="text-center mb-10" data-aos="fade-down">
            <h1 class="text-4xl lg:text-5xl font-extrabold text-[var(--primary-color)] tracking-tight">
                <i class="fa-solid fa-store mr-3"></i>Our Product Catalog
            </h1>
            <p class="mt-2 text-lg text-gray-600">
                High-quality equipment for your needs.
            </p>
        </header>

        <div class="flex flex-col lg:flex-row gap-8">
            <aside class="w-full lg:w-1/4" data-aos="fade-right">
                <div class="sticky top-28 bg-white p-6 rounded-2xl shadow-xl border border-gray-100">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6 border-b pb-4 flex items-center">
                        <i class="fa-solid fa-filter text-[var(--primary-color)] mr-3"></i> Product Filters
                    </h2>

                    <div class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-800 mb-3 flex items-center">
                            <i class="fa-solid fa-tags text-gray-500 mr-2"></i> Category
                        </h3>
                        <div id="category-filter" class="space-y-2">
                            <?php if (empty($categories)): ?>
                                <p class="text-gray-500 text-sm">Categories unavailable.</p>
                            <?php else: ?>
                                <?php foreach ($categories as $category): ?>
                                    <label class="flex items-center space-x-3 cursor-pointer">
                                        <input type="checkbox" value="<?= $category['id'] ?>" class="h-5 w-5 rounded border-gray-300 custom-checkbox-color focus:ring-[var(--primary-color)]">
                                        <span class="text-gray-700 text-sm"><?= htmlspecialchars($category['name']) ?></span>
                                    </label>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div>
                        <h3 class="text-lg font-semibold text-gray-800 mb-3 flex items-center">
                            <i class="fa-solid fa-indian-rupee-sign text-gray-500 mr-2"></i> Price Range
                        </h3>
                        <input type="range" id="price-range" min="0" max="<?= $max_price ?>" value="<?= $max_price ?>" class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer">
                        <div class="text-center text-gray-600 mt-2 font-medium">
                            Up to: <span id="price-value" class="text-[var(--primary-color)] font-bold">₹<?= number_format($max_price) ?></span>
                        </div>
                    </div>
                </div>
            </aside>

            <main class="w-full lg:w-3/4">
                <div id="product-grid" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                    <?php if (empty($products)): ?>
                        <div class="col-span-full text-center py-20 bg-white rounded-lg shadow-md" data-aos="zoom-in">
                            <i class="fa-solid fa-box-open fa-4x text-gray-400 mb-4"></i>
                            <h3 class="text-2xl font-semibold text-gray-700">No Products Found</h3>
                            <p class="text-gray-500 mt-1">Check back later for new arrivals!</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($products as $index => $product): ?>
                            <div
                               class="product-card flex flex-col bg-white rounded-xl shadow-lg overflow-hidden transition-transform duration-300 hover:shadow-2xl hover:-translate-y-1 transform group"
                               data-category-id="<?= $product['category_id'] ?>"
                               data-price="<?= $product['price'] ?>"
                               data-product-id="<?= $product['id'] ?>"
                               data-product-name="<?= htmlspecialchars($product['name']) ?>"
                               data-aos="fade-up" data-aos-delay="<?= ($index % 3) * 100 ?>">

                                <a href="product-details.php?id=<?= $product['id'] ?>" class="h-56 overflow-hidden relative block">
                                     <img class="w-full h-full object-cover transition duration-500 group-hover:scale-105" src="uploads/products/<?= htmlspecialchars($product['image1']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" onerror="this.onerror=null;this.src='https://placehold.co/600x400/115E59/ffffff?text=Product+Image'">
                                     <div class="absolute inset-0 bg-black/10 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                         <span class="text-white text-lg font-bold p-3 bg-[var(--primary-color)]/80 rounded-full"><i class="fa-solid fa-search"></i></span>
                                     </div>
                                </a>

                                <div class="p-5 flex-grow flex flex-col">
                                    <h3 class="text-xl font-bold text-gray-900 mb-2"><?= htmlspecialchars($product['name']) ?></h3>
                                    <p class="text-gray-600 text-sm flex-grow mb-4"><?= htmlspecialchars(substr($product['description'], 0, 80)) . '...' ?></p>

                                    <div class="flex justify-between items-center mb-4">
                                        <p class="text-2xl font-extrabold text-[var(--primary-color)]">₹<?= number_format($product['price'], 2) ?></p>
                                    </div>

                                    <div class="flex space-x-3 pt-3 border-t border-gray-100">
                                        <button data-product-id="<?= $product['id'] ?>" class="add-to-cart-btn w-full bg-[var(--primary-color)] text-[var(--text-on-primary)] font-bold py-2.5 px-4 rounded-xl card-button shadow-md shadow-[var(--primary-color)]/20">
                                            <i class="fa-solid fa-cart-plus mr-2"></i> Add to Cart
                                        </button>

                                        <a href="product-details.php?id=<?= $product['id'] ?>" class="w-full view-details-btn font-bold py-2.5 px-4 rounded-xl card-button text-center">
                                            <i class="fa-solid fa-eye mr-2"></i> View Details
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                        <div id="no-results" class="hidden col-span-full text-center py-20 bg-white rounded-lg shadow-md" data-aos="zoom-in">
                           <i class="fa-solid fa-magnifying-glass fa-4x text-gray-400 mb-4"></i>
                            <h3 class="text-2xl font-semibold text-gray-700">No Products Match Your Filters</h3>
                            <p class="text-gray-500 mt-1">Try adjusting your category or price range.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </main>
        </div>
    </div>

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
        AOS.init({ duration: 600, once: true, easing: 'ease-in-out-cubic' });

        // --- Global Cart Utility (Mirrors Navbar functionality) ---
        // This relies on functions defined in navbar.php being available in the global scope.
        // We'll define them here again for robustness if navbar.php is malformed, but assume
        // the core cart management functions are in navbar.php's script block.

        function addToCart(id) {
            const cart = window.getCartItems();
            cart.push(id);
            localStorage.setItem('cart', JSON.stringify(cart));
            
            if (window.updateCartCount && window.animateCartBadge) {
                window.updateCartCount();
                window.animateCartBadge();
            }
        }
        
        // --- Modal Logic ---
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
        document.querySelectorAll('.add-to-cart-btn').forEach(button => {
            button.addEventListener('click', (e) => {
                const productId = e.currentTarget.dataset.productId;
                const productName = e.currentTarget.closest('.product-card').dataset.productName;

                addToCart(productId);
                showMessage('Added to Cart!', `"${productName}" has been successfully added to your cart.`);
            });
        });


        // --- Filtering Logic (Retained from original file) ---
        const categoryCheckboxes = document.querySelectorAll('#category-filter input[type="checkbox"]');
        const priceRange = document.getElementById('price-range');
        const priceValue = document.getElementById('price-value');
        const allProducts = document.querySelectorAll('.product-card');
        const noResultsMessage = document.getElementById('no-results');

        function filterProducts() {
            const selectedCategories = Array.from(categoryCheckboxes)
                .filter(cb => cb.checked)
                .map(cb => cb.value);
            const maxPrice = parseFloat(priceRange.value);

            priceValue.textContent = `₹${parseInt(maxPrice).toLocaleString()}`;

            let visibleProductCount = 0;

            allProducts.forEach(product => {
                const productCategory = product.dataset.categoryId;
                const productPrice = parseFloat(product.dataset.price);

                const categoryMatch = selectedCategories.length === 0 || selectedCategories.includes(productCategory);
                const priceMatch = productPrice <= maxPrice;

                if (categoryMatch && priceMatch) {
                    product.style.display = 'flex';
                    visibleProductCount++;
                } else {
                    product.style.display = 'none';
                }
            });

            if(noResultsMessage) {
                noResultsMessage.style.display = visibleProductCount === 0 ? 'block' : 'none';
            }
        }

        categoryCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', filterProducts);
        });

        priceRange.addEventListener('input', filterProducts);

        filterProducts(); // Initial filter
    </script>
</body>
</html>