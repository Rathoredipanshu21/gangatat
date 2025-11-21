<?php
// --- DATABASE CONNECTION ---
// Ensure the path to your database configuration file is correct.
require_once 'config/db.php';

// --- DATABASE FETCHING ---
// This single query fetches all products and joins the categories table 
// to get the category name for each product.
$all_products = [];
$product_sql = "SELECT p.id, p.name, p.price, p.image1 AS image, c.name AS category_name 
                FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                ORDER BY p.created_at DESC";

$product_result = mysqli_query($conn, $product_sql);
if ($product_result) {
    while ($row = mysqli_fetch_assoc($product_result)) {
        $all_products[] = $row;
    }
}

mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Products Showcase</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- AOS (Animate on Scroll) -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Google Fonts: Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-color: #115E59;
            --primary-hover: #0d4a44;
            --bg-light: #f8fafc;
        }
        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-light);
        }
        /* Using a unique class name to prevent CSS conflicts */
        .our-products-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .our-products-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);
        }
        .our-products-card img {
            transition: transform 0.4s ease;
        }
        .our-products-card:hover img {
            transform: scale(1.08);
        }
    </style>
</head>
<body class="text-slate-700">

    <div class="our-products-container container mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <header class="our-products-header text-center mb-12" data-aos="fade-down">
            <h1 class="text-4xl lg:text-5xl font-extrabold tracking-tight" style="color: var(--primary-color);">
                Our Full Product Catalog
            </h1>
            <p class="mt-4 max-w-2xl mx-auto text-lg text-slate-500">
                Discover our extensive range of high-quality medical equipment.
            </p>
        </header>

        <!-- Products Grid Container -->
        <main class="our-products-main max-w-7xl mx-auto">
            <div class="our-products-grid grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                <?php if (!empty($all_products)): ?>
                    <?php foreach ($all_products as $index => $product): ?>
                    <!-- Updated class from product-card to our-products-card -->
                    <div class="our-products-card bg-white rounded-2xl shadow-lg overflow-hidden flex flex-col group" data-aos="fade-up" data-aos-delay="<?= ($index % 4) * 100 ?>">
                        <a href="product_details.php?id=<?= $product['id'] ?>" class="block h-full flex flex-col">
                            <div class="h-60 overflow-hidden">
                                <img class="w-full h-full object-cover" src="uploads/products/<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                            </div>
                            <div class="p-5 flex flex-col flex-grow">
                                <?php if (!empty($product['category_name'])): ?>
                                    <p class="text-xs font-bold uppercase tracking-wider mb-2" style="color: var(--primary-color);"><?= htmlspecialchars($product['category_name']) ?></p>
                                <?php endif; ?>
                                <h3 class="text-lg font-bold text-gray-800 flex-grow"><?= htmlspecialchars($product['name']) ?></h3>
                                <div class="flex justify-between items-center mt-4 pt-4 border-t border-slate-100">
                                    <p class="text-xl font-extrabold" style="color: var(--primary-color);">₹<?= number_format($product['price']) ?></p>
                                    <span class="text-white font-semibold py-2 px-4 rounded-lg flex items-center gap-2 transition-colors" style="background-color: var(--primary-color);">
                                        <i class="fa-solid fa-eye"></i> View
                                    </span>
                                </div>
                            </div>
                        </a>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="col-span-full text-slate-500 text-center py-20 text-xl">No products found in the catalog yet.</p>
                <?php endif; ?>
            </div>
        </main>
    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            AOS.init({ 
                duration: 700, 
                once: true, 
                offset: 50 
            });
        });
    </script>
</body>
</html>

