<?php
// --- Enhanced Error Reporting ---
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require_once '../config/db.php';

// --- FORM HANDLING LOGIC ---

// 1. Handle Add Category
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_category'])) {
    $category_name = $conn->real_escape_string($_POST['category_name']);
    $icon_class = $conn->real_escape_string($_POST['icon_class']);
    if (!empty($category_name)) {
        $stmt = $conn->prepare("INSERT INTO categories (name, icon_class) VALUES (?, ?)");
        $stmt->bind_param("ss", $category_name, $icon_class);
        $stmt->execute();
        $stmt->close();
        $_SESSION['message'] = "Category '{$category_name}' added successfully!";
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    }
}

// 2. Handle Add Product
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product'])) {
    $product_name = $conn->real_escape_string($_POST['product_name']);
    $description = $conn->real_escape_string($_POST['product_description']);
    $price = $_POST['product_price'];
    $category_id = $_POST['category_id'];
    
    $image_paths = [null, null, null, null];
    $upload_errors = []; 

    // Multi-Image Upload Handling
    if (isset($_FILES['product_images'])) {
        $target_dir = "../uploads/products/";
        
        if (!is_dir($target_dir)) {
            $upload_errors[] = "Error: The upload directory does not exist.";
        } elseif (!is_writable($target_dir)) {
            $upload_errors[] = "Error: The upload directory is not writable. Check folder permissions (set to 775).";
        } else {
            $file_count = count($_FILES['product_images']['name']);
            for ($i = 0; $i < $file_count && $i < 4; $i++) {
                $error_code = $_FILES['product_images']['error'][$i];
                if ($error_code === UPLOAD_ERR_OK) {
                    $image_name = time() . '_' . uniqid() . '_' . basename($_FILES["product_images"]["name"][$i]);
                    $target_file = $target_dir . $image_name;
                    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

                    if (in_array($imageFileType, ['jpg', 'png', 'jpeg', 'gif', 'webp'])) {
                        if (move_uploaded_file($_FILES["product_images"]["tmp_name"][$i], $target_file)) {
                            $image_paths[$i] = $image_name;
                        } else {
                           $upload_errors[] = "Image ".($i+1)." Error: Failed to move the uploaded file.";
                        }
                    } else {
                        $upload_errors[] = "Image ".($i+1)." Error: Invalid file type.";
                    }
                } elseif ($error_code !== UPLOAD_ERR_NO_FILE) {
                    $error_messages = [
                        UPLOAD_ERR_INI_SIZE   => 'File is too large (check php.ini).',
                        UPLOAD_ERR_FORM_SIZE  => 'File is too large (form setting).',
                        UPLOAD_ERR_PARTIAL    => 'File was only partially uploaded.',
                        UPLOAD_ERR_CANT_WRITE => 'Cannot write file to disk. Check folder permissions!',
                        UPLOAD_ERR_EXTENSION  => 'A PHP extension stopped the upload.',
                    ];
                    $upload_errors[] = "Image ".($i+1)." Error: " . ($error_messages[$error_code] ?? 'Unknown upload error.');
                }
            }
        }
    }

    // Final Validation
    if (!empty($product_name) && !empty($price) && !empty($category_id) && $image_paths[0] !== null && empty($upload_errors)) {
        $stmt = $conn->prepare("INSERT INTO products (name, description, price, category_id, image1, image2, image3, image4) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssdissss", $product_name, $description, $price, $category_id, $image_paths[0], $image_paths[1], $image_paths[2], $image_paths[3]);
        
        if ($stmt->execute()) {
            $_SESSION['message'] = "Product '{$product_name}' added successfully!";
        } else {
            $_SESSION['error'] = "Database error: " . $stmt->error;
        }
        $stmt->close();
    } else {
        if (!empty($upload_errors)) {
            $_SESSION['error'] = implode(" | ", $upload_errors);
        } else {
            $_SESSION['error'] = "Failed to add product. Please fill all required fields and upload the main image.";
        }
    }
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// 3. Handle Edit Product (NEW LOGIC)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_product'])) {
    $product_id = (int)$_POST['product_id'];
    $product_name = $conn->real_escape_string($_POST['product_name']);
    $description = $conn->real_escape_string($_POST['product_description']);
    $price = $_POST['product_price'];
    $category_id = $_POST['category_id'];
    
    // 1. Get existing image paths from DB
    $existing_images = [];
    $stmt_select = $conn->prepare("SELECT image1, image2, image3, image4 FROM products WHERE id = ?");
    $stmt_select->bind_param("i", $product_id);
    $stmt_select->execute();
    $result = $stmt_select->get_result();
    $existing_images = $result->fetch_assoc();
    $stmt_select->close();

    if (!$existing_images) {
        $_SESSION['error'] = "Product ID {$product_id} not found for updating.";
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    }
    
    $image_paths = $existing_images; // Start with existing paths
    $upload_errors = [];
    $target_dir = "../uploads/products/";

    // 2. Handle file replacements
    if (isset($_FILES['product_images'])) {
        for ($i = 0; $i < 4; $i++) {
            if (isset($_FILES['product_images']['name'][$i]) && $_FILES['product_images']['error'][$i] === UPLOAD_ERR_OK) {
                
                $old_image_key = 'image' . ($i + 1);
                $old_image_name = $existing_images[$old_image_key];
                
                // Delete old file
                if (!empty($old_image_name)) {
                    $file_path = $target_dir . $old_image_name;
                    if (file_exists($file_path)) {
                        unlink($file_path); // Attempt deletion (ignore failure for now)
                    }
                }

                // Upload new file
                $image_name = time() . '_' . uniqid() . '_' . basename($_FILES["product_images"]["name"][$i]);
                $target_file = $target_dir . $image_name;
                $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

                if (in_array($imageFileType, ['jpg', 'png', 'jpeg', 'gif', 'webp'])) {
                    if (move_uploaded_file($_FILES["product_images"]["tmp_name"][$i], $target_file)) {
                        $image_paths[$old_image_key] = $image_name; // Update path
                    } else {
                       $upload_errors[] = "Image ".($i+1)." Error: Failed to move the new uploaded file.";
                    }
                } else {
                    $upload_errors[] = "Image ".($i+1)." Error: Invalid file type for replacement.";
                }
            } elseif (isset($_FILES['product_images']['error'][$i]) && $_FILES['product_images']['error'][$i] !== UPLOAD_ERR_NO_FILE) {
                // Handle non-empty upload errors
                 $error_messages = [
                    UPLOAD_ERR_INI_SIZE   => 'File is too large (check php.ini).',
                    UPLOAD_ERR_FORM_SIZE  => 'File is too large (form setting).',
                    UPLOAD_ERR_PARTIAL    => 'File was only partially uploaded.',
                    UPLOAD_ERR_CANT_WRITE => 'Cannot write file to disk. Check folder permissions!',
                    UPLOAD_ERR_EXTENSION  => 'A PHP extension stopped the upload.',
                ];
                $upload_errors[] = "Image ".($i+1)." Error: " . ($error_messages[$_FILES['product_images']['error'][$i]] ?? 'Unknown upload error.');
            }
        }
    }

    // 3. Final Validation and DB Update
    if ($product_id > 0 && !empty($product_name) && !empty($price) && !empty($category_id) && empty($upload_errors)) {
        $stmt = $conn->prepare("UPDATE products SET name=?, description=?, price=?, category_id=?, image1=?, image2=?, image3=?, image4=? WHERE id=?");
        
        $stmt->bind_param("ssdissssi", 
            $product_name, 
            $description, 
            $price, 
            $category_id, 
            $image_paths['image1'], 
            $image_paths['image2'], 
            $image_paths['image3'], 
            $image_paths['image4'], 
            $product_id
        );
        
        if ($stmt->execute()) {
            $_SESSION['message'] = "Product '{$product_name}' updated successfully!";
        } else {
            $_SESSION['error'] = "Database error: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $error_msg = !empty($upload_errors) ? implode(" | ", $upload_errors) : "Failed to update product. Please ensure all required fields are filled.";
        $_SESSION['error'] = $error_msg;
    }
    
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}


// 4. Handle Delete Product
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_product_confirm'])) {
    $product_id = (int)$_POST['product_id'];

    if ($product_id > 0) {
        // 1. Get image filenames BEFORE deleting the DB record
        $stmt_select = $conn->prepare("SELECT image1, image2, image3, image4 FROM products WHERE id = ?");
        $stmt_select->bind_param("i", $product_id);
        $stmt_select->execute();
        $result = $stmt_select->get_result();
        $product_images = $result->fetch_assoc();
        $stmt_select->close();

        if ($product_images) {
            // 2. Delete the product from the database
            $stmt_delete = $conn->prepare("DELETE FROM products WHERE id = ?");
            $stmt_delete->bind_param("i", $product_id);

            if ($stmt_delete->execute()) {
                 if ($stmt_delete->affected_rows > 0) {
                    // 3. If DB delete was successful, delete the files
                    $target_dir = "../uploads/products/";
                    
                    foreach ($product_images as $image_name) {
                        if (!empty($image_name)) {
                            $file_path = $target_dir . $image_name;
                            if (file_exists($file_path)) {
                                unlink($file_path);
                            }
                        }
                    }

                    $_SESSION['message'] = "Product deleted successfully!";
                } else {
                    $_SESSION['error'] = "Delete failed: Product not found or was already deleted.";
                }

            } else {
                $_SESSION['error'] = "Database error: " . $stmt_delete->error;
            }
            $stmt_delete->close();

        } else {
            $_SESSION['error'] = "Error: Product not found or already deleted.";
        }
    } else {
        $_SESSION['error'] = "Invalid Product ID.";
    }

    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}


// --- DATA FETCHING FOR DISPLAY ---
$categories = [];
$result = $conn->query("SELECT * FROM categories ORDER BY name ASC");
if ($result) while ($row = $result->fetch_assoc()) $categories[] = $row;

$products_by_category = [];
$product_list = []; // To store all products for easy JS retrieval
$product_result = $conn->query("SELECT p.*, c.name as category_name FROM products p JOIN categories c ON p.category_id = c.id ORDER BY c.name, p.name");
if ($product_result) {
    while ($row = $product_result->fetch_assoc()) {
        $products_by_category[$row['category_name']][] = $row;
        $product_list[] = $row; // Populate the list
    }
}

// Close connection after all operations are done
if (isset($conn)) $conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Intuitive Product Manager</title>
    <!-- Inter Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        :root { --main-color: #3b82f6; --accent-color: #4f46e5; }
        body { font-family: 'Inter', sans-serif; }
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: var(--main-color); border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #2563eb; }
        .modal { display: none; }
        .modal.is-open { display: flex; }
        .card-shadow { box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05); }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">

    <!-- Store product data for easy JavaScript access -->
    <script>
        const productData = <?= json_encode($product_list); ?>;
        // Convert to map for quick lookup by ID
        const productMap = productData.reduce((map, product) => {
            map[product.id] = product;
            return map;
        }, {});
    </script>


    <div class="container mx-auto p-4 md:p-10">

        <!-- Header Section -->
        <header class="mb-12 border-b pb-4" data-aos="fade-down">
            <h1 class="text-4xl md:text-5xl font-extrabold text-gray-800 flex items-center">
                <i class="fa-solid fa-boxes-stacked text-blue-500 mr-4"></i>
                Intuitive Inventory Manager
            </h1>
            <p class="text-gray-600 mt-2 text-lg">Effortlessly add, view, and manage your medical products and categories.</p>
        </header>

        <!-- Message Alerts -->
        <?php if(isset($_SESSION['message'])): ?>
            <div class="bg-green-100 border-l-4 border-green-500 text-green-800 p-4 mb-8 rounded-lg shadow-md" role="alert" data-aos="fade-left">
                <p class="font-bold flex items-center"><i class="fa-solid fa-check-circle mr-2"></i> Success!</p>
                <p><?= htmlspecialchars($_SESSION['message']); ?></p>
            </div>
            <?php unset($_SESSION['message']); ?>
        <?php endif; ?>
        <?php if(isset($_SESSION['error'])): ?>
            <div class="bg-red-100 border-l-4 border-red-500 text-red-800 p-4 mb-8 rounded-lg shadow-md" role="alert" data-aos="fade-left">
                <p class="font-bold flex items-center"><i class="fa-solid fa-triangle-exclamation mr-2"></i> Error!</p>
                <p><?= htmlspecialchars($_SESSION['error']); ?></p>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>
        
        <!-- Action Buttons and Category Add -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-12">
            
            <!-- Add Product Button -->
            <div class="lg:col-span-1" data-aos="zoom-in" data-aos-delay="50">
                <button id="openProductModalBtn" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-extrabold py-4 px-6 rounded-xl shadow-lg transition duration-300 ease-in-out transform hover:-translate-y-1 hover:shadow-xl flex items-center justify-center">
                    <i class="fa-solid fa-cart-plus mr-3 text-2xl"></i> Add New Product
                </button>
            </div>

            <!-- Add Category Form -->
            <div class="lg:col-span-2 bg-white p-6 rounded-xl shadow-lg card-shadow" data-aos="fade-up" data-aos-delay="150">
                 <h2 class="text-xl font-bold text-gray-700 mb-4 flex items-center"><i class="fa-solid fa-tags mr-3 text-indigo-500"></i>Quick Add Category</h2>
                 <form action="" method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-center">
                    <input type="text" name="category_name" placeholder="Category Name (e.g., Diagnostics)" class="md:col-span-2 p-3 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" required>
                    <input type="text" name="icon_class" placeholder="FontAwesome Icon (e.g., fa-microscope)" class="md:col-span-1 p-3 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <button type="submit" name="add_category" class="md:col-span-1 bg-indigo-500 hover:bg-indigo-600 text-white font-semibold py-3 px-4 rounded-lg shadow-md transition duration-300">
                        <i class="fa-solid fa-save mr-2"></i> Save
                    </button>
                 </form>
            </div>
        </div>


        <!-- Product Display Sections (Accordion Implemented here) -->
        <div class="space-y-12">
            <?php if (empty($categories)): ?>
                <div class="text-center py-16 bg-white rounded-xl shadow-lg card-shadow" data-aos="zoom-in">
                    <i class="fa-solid fa-box-open text-gray-300 text-6xl mb-4"></i>
                    <p class="text-xl text-gray-500 font-medium">No Categories Found.</p>
                    <p class="text-gray-400 mt-1">Please use the Quick Add Category form above to begin.</p>
                </div>
            <?php else: ?>
                <?php foreach ($categories as $index => $category): ?>
                    <section class="bg-white p-8 rounded-xl shadow-2xl card-shadow" data-aos="fade-up" data-aos-delay="<?= $index * 100 ?>">
                        
                        <!-- Clickable Category Header (Accordion Trigger) -->
                        <div class="category-header cursor-pointer select-none flex justify-between items-center pb-3 border-b-4 border-blue-100 transition duration-300 hover:bg-gray-50 -mx-8 px-8" data-target="category-products-<?= $category['id'] ?>">
                            <h2 class="text-3xl font-extrabold text-gray-800 flex items-center">
                                <i class="<?= htmlspecialchars($category['icon_class'] ?? 'fa-solid fa-box') ?> mr-4 text-blue-500 text-2xl"></i> 
                                <?= htmlspecialchars($category['name']) ?> 
                                <span class="ml-3 text-sm font-medium text-gray-400">(ID: <?= $category['id'] ?>)</span>
                            </h2>
                            <!-- Toggle Icon -->
                            <i class="fa-solid fa-chevron-right text-gray-400 transition-transform duration-300 transform"></i>
                        </div>

                        <!-- Collapsible Product Content (Hidden by default) -->
                        <div id="category-products-<?= $category['id'] ?>" class="product-list-container hidden pt-6">
                            <!-- UPDATED GRID DEFINITION: grid-cols-2 for sm, grid-cols-3 for lg, grid-cols-4 for xl -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                                <?php if (isset($products_by_category[$category['name']])): ?>
                                    <?php foreach ($products_by_category[$category['name']] as $product): ?>
                                        <div class="rounded-xl overflow-hidden shadow-lg bg-white border border-gray-100 flex flex-col transition duration-300 hover:shadow-2xl hover:border-blue-300 transform hover:-translate-y-0.5" data-aos="zoom-in" data-aos-delay="50">
                                            <div class="w-full h-48 bg-gray-200 overflow-hidden">
                                                <img src="../uploads/products/<?= htmlspecialchars($product['image1'] ?? 'placeholder.jpg') ?>" 
                                                     alt="<?= htmlspecialchars($product['name']) ?>" 
                                                     class="w-full h-full object-cover transition duration-500 ease-in-out hover:scale-105"
                                                     onerror="this.onerror=null;this.src='https://placehold.co/600x400/808080/FFFFFF?text=NO+IMAGE';"
                                                >
                                            </div>
                                            <div class="p-4 flex-grow flex flex-col">
                                                <h3 class="font-bold text-xl text-gray-900 mb-1"><?= htmlspecialchars($product['name']) ?></h3>
                                                <p class="text-gray-500 text-sm italic mb-3">#<?= $product['id'] ?></p>
                                                <p class="text-gray-600 text-sm line-clamp-2 flex-grow"><?= nl2br(htmlspecialchars($product['description'])) ?></p>
                                                <p class="text-2xl font-extrabold text-green-600 mt-4">$<?= number_format($product['price'], 2) ?></p>
                                                
                                                <div class="mt-4 pt-4 border-t border-gray-100 flex justify-between space-x-2">
                                                    <!-- Edit Button -->
                                                    <button type="button" 
                                                            class="flex-1 bg-yellow-500 hover:bg-yellow-600 text-white font-semibold py-2 px-3 rounded-lg text-sm transition duration-300 transform hover:scale-105 open-edit-modal-btn"
                                                            data-product-id="<?= $product['id'] ?>">
                                                        <i class="fa-solid fa-edit mr-1"></i> Edit
                                                    </button>

                                                    <!-- Delete Button -->
                                                    <button type="button" 
                                                            class="flex-1 bg-red-500 hover:bg-red-600 text-white font-semibold py-2 px-3 rounded-lg text-sm transition duration-300 transform hover:scale-105 open-delete-modal-btn"
                                                            data-product-id="<?= $product['id'] ?>" 
                                                            data-product-name="<?= htmlspecialchars($product['name']) ?>">
                                                        <i class="fa-solid fa-trash-alt mr-1"></i> Delete
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <div class="col-span-full text-center py-8 text-gray-500 bg-gray-50 rounded-lg"><p><i class="fa-solid fa-circle-info mr-2"></i>No products in this category yet. Add one!</p></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </section>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- 1. ADD Product Modal -->
    <div id="addProductModal" class="modal fixed inset-0 bg-black bg-opacity-70 z-50 items-center justify-center p-4 transition-opacity duration-300">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-2xl max-h-[90vh] flex flex-col transform scale-95 transition-transform duration-300" data-aos="zoom-in-up">
            <div class="flex items-center justify-between p-5 border-b sticky top-0 bg-white rounded-t-xl">
                <h3 class="text-2xl font-bold text-gray-800"><i class="fa-solid fa-kit-medical mr-3 text-blue-500"></i>Add New Product</h3>
                <button id="closeProductModalBtn" class="text-gray-400 hover:text-gray-600 text-3xl transition duration-150">&times;</button>
            </div>
            <form action="" method="POST" enctype="multipart/form-data" class="flex-grow overflow-y-auto">
                <div class="p-6 space-y-6">
                    <div>
                        <label for="add_category_id" class="block mb-2 text-sm font-semibold text-gray-700">Category *</label>
                        <select id="add_category_id" name="category_id" class="bg-gray-50 border border-gray-300 rounded-lg w-full p-3 focus:ring-blue-500 focus:border-blue-500" required>
                            <option value="" disabled selected>-- Select a Category --</option>
                            <?php if (!empty($categories)): ?>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?= $category['id'] ?>"><?= htmlspecialchars($category['name']) ?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div>
                        <label for="add_product_name" class="block mb-2 text-sm font-semibold text-gray-700">Product Name *</label>
                        <input type="text" id="add_product_name" name="product_name" class="bg-gray-50 border border-gray-300 rounded-lg w-full p-3" required>
                    </div>
                     <div>
                        <label for="add_product_price" class="block mb-2 text-sm font-semibold text-gray-700">Price ($) *</label>
                        <input type="number" step="0.01" id="add_product_price" name="product_price" class="bg-gray-50 border border-gray-300 rounded-lg w-full p-3" required>
                    </div>
                    <div>
                        <label for="add_product_description" class="block mb-2 text-sm font-semibold text-gray-700">Description</label>
                        <textarea id="add_product_description" name="product_description" rows="4" class="block p-3 w-full text-sm bg-gray-50 rounded-lg border border-gray-300"></textarea>
                    </div>

                    <div>
                        <label class="block mb-2 text-sm font-semibold text-gray-700">Product Images (Max 4)</label>
                        <div id="image-inputs-container-add" class="space-y-3">
                            <input type="file" name="product_images[]" class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 p-2" required>
                        </div>
                        <p class="mt-1 text-xs text-gray-500">The first image is required. You can add up to 3 more.</p>
                        <button type="button" id="add-image-btn" class="mt-3 text-sm bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold py-2 px-4 rounded-lg transition duration-300">
                            <i class="fa-solid fa-plus-circle mr-2"></i>Add Another Image
                        </button>
                    </div>
                </div>
                <div class="flex items-center p-5 border-t space-x-3 sticky bottom-0 bg-gray-50 rounded-b-xl">
                    <button type="submit" name="add_product" class="flex-1 text-white bg-blue-600 hover:bg-blue-700 font-bold rounded-lg text-lg px-5 py-2.5 text-center transition duration-300 shadow-md">
                        <i class="fa-solid fa-cloud-upload-alt mr-2"></i> Save New Product
                    </button>
                    <button type="button" id="cancelProductModalBtn" class="flex-1 text-gray-700 bg-gray-200 hover:bg-gray-300 rounded-lg border border-gray-300 text-md font-medium px-5 py-2.5 transition duration-300">Cancel</button>
                </div>
            </form>
        </div>
    </div>


    <!-- 2. EDIT Product Modal (NEW) -->
    <div id="editProductModal" class="modal fixed inset-0 bg-black bg-opacity-70 z-50 items-center justify-center p-4 transition-opacity duration-300">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-3xl max-h-[90vh] flex flex-col transform scale-95 transition-transform duration-300" data-aos="zoom-in-up">
            <div class="flex items-center justify-between p-5 border-b sticky top-0 bg-white rounded-t-xl">
                <h3 class="text-2xl font-bold text-gray-800"><i class="fa-solid fa-pen-to-square mr-3 text-yellow-600"></i>Edit Product: <span id="edit_product_name_title" class="text-yellow-700"></span></h3>
                <button id="closeEditModalBtn" class="text-gray-400 hover:text-gray-600 text-3xl transition duration-150">&times;</button>
            </div>
            <form action="" method="POST" enctype="multipart/form-data" class="flex-grow overflow-y-auto">
                <input type="hidden" name="product_id" id="edit_product_id">
                <div class="p-6 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="edit_category_id" class="block mb-2 text-sm font-semibold text-gray-700">Category *</label>
                            <select id="edit_category_id" name="category_id" class="bg-gray-50 border border-gray-300 rounded-lg w-full p-3 focus:ring-yellow-500 focus:border-yellow-500" required>
                                <option value="" disabled>-- Select a Category --</option>
                                <?php if (!empty($categories)): ?>
                                    <?php foreach ($categories as $category): ?>
                                        <option value="<?= $category['id'] ?>"><?= htmlspecialchars($category['name']) ?></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div>
                            <label for="edit_product_name" class="block mb-2 text-sm font-semibold text-gray-700">Product Name *</label>
                            <input type="text" id="edit_product_name" name="product_name" class="bg-gray-50 border border-gray-300 rounded-lg w-full p-3" required>
                        </div>
                        <div>
                            <label for="edit_product_price" class="block mb-2 text-sm font-semibold text-gray-700">Price ($) *</label>
                            <input type="number" step="0.01" id="edit_product_price" name="product_price" class="bg-gray-50 border border-gray-300 rounded-lg w-full p-3" required>
                        </div>
                    </div>
                    <div>
                        <label for="edit_product_description" class="block mb-2 text-sm font-semibold text-gray-700">Description</label>
                        <textarea id="edit_product_description" name="product_description" rows="4" class="block p-3 w-full text-sm bg-gray-50 rounded-lg border border-gray-300"></textarea>
                    </div>

                    <!-- Image Replacement Section -->
                    <div class="pt-4 border-t border-gray-200">
                        <h4 class="text-lg font-semibold mb-3 text-gray-800 flex items-center"><i class="fa-solid fa-image mr-2 text-yellow-500"></i>Replace Images (Optional)</h4>
                        <div id="image-inputs-container-edit" class="space-y-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Image inputs will be populated here by JS -->
                            <p class="col-span-full text-sm text-gray-500 italic">Upload a new file below to replace the existing image in that slot.</p>
                        </div>
                    </div>

                </div>
                <div class="flex items-center p-5 border-t space-x-3 sticky bottom-0 bg-gray-50 rounded-b-xl">
                    <button type="submit" name="update_product" class="flex-1 text-white bg-yellow-600 hover:bg-yellow-700 font-bold rounded-lg text-lg px-5 py-2.5 text-center transition duration-300 shadow-md">
                        <i class="fa-solid fa-wrench mr-2"></i> Update Product Details
                    </button>
                    <button type="button" id="cancelEditModalBtn" class="flex-1 text-gray-700 bg-gray-200 hover:bg-gray-300 rounded-lg border border-gray-300 text-md font-medium px-5 py-2.5 transition duration-300">Cancel</button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- 3. DELETE Confirmation Modal (NEW) -->
    <div id="deleteConfirmModal" class="modal fixed inset-0 bg-black bg-opacity-70 z-50 items-center justify-center p-4 transition-opacity duration-300">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-sm p-6 text-center transform scale-95 transition-transform duration-300" data-aos="zoom-in">
            <i class="fa-solid fa-exclamation-triangle text-red-500 text-5xl mb-4"></i>
            <h3 class="text-xl font-bold text-gray-800 mb-2">Confirm Deletion</h3>
            <p class="text-gray-600 mb-6">Are you absolutely sure you want to delete product: <span id="delete_product_name_text" class="font-semibold text-red-700"></span>? This action is permanent and cannot be undone.</p>
            
            <form action="" method="POST" class="flex space-x-4">
                <input type="hidden" name="product_id" id="delete_product_id_confirm">
                <button type="button" id="cancelDeleteModalBtn" class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 rounded-lg transition duration-300">
                    Cancel
                </button>
                <button type="submit" name="delete_product_confirm" class="flex-1 bg-red-600 hover:bg-red-700 text-white font-bold py-2 rounded-lg transition duration-300">
                    <i class="fa-solid fa-trash-alt mr-1"></i> Yes, Delete it
                </button>
            </form>
        </div>
    </div>


    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // Initialize AOS
        AOS.init({ duration: 600, once: true });

        // --- ACCORDION LOGIC (NEW) ---
        document.querySelectorAll('.category-header').forEach(header => {
            header.addEventListener('click', function() {
                const targetId = this.getAttribute('data-target');
                const targetContent = document.getElementById(targetId);
                const icon = this.querySelector('.fa-chevron-right');

                // Toggle visibility
                if (targetContent.classList.contains('hidden')) {
                    // Open
                    targetContent.classList.remove('hidden');
                    icon.classList.add('rotate-90');
                } else {
                    // Close
                    targetContent.classList.add('hidden');
                    icon.classList.remove('rotate-90');
                }
            });
        });

        // --- MODAL HANDLERS ---
        const addModal = document.getElementById('addProductModal');
        const editModal = document.getElementById('editProductModal');
        const deleteModal = document.getElementById('deleteConfirmModal');

        // General Modal Open/Close Utility
        const openModal = (modal) => modal.classList.add('is-open');
        const closeModal = (modal) => modal.classList.remove('is-open');

        // Add Product Modal setup
        document.getElementById('openProductModalBtn').addEventListener('click', () => openModal(addModal));
        document.getElementById('closeProductModalBtn').addEventListener('click', () => closeModal(addModal));
        document.getElementById('cancelProductModalBtn').addEventListener('click', () => closeModal(addModal));
        
        // Edit Product Modal setup
        document.getElementById('closeEditModalBtn').addEventListener('click', () => closeModal(editModal));
        document.getElementById('cancelEditModalBtn').addEventListener('click', () => closeModal(editModal));
        
        // Delete Confirm Modal setup
        document.getElementById('cancelDeleteModalBtn').addEventListener('click', () => closeModal(deleteModal));


        // --- DYNAMIC INPUTS (ADD PRODUCT) ---
        const addImageBtn = document.getElementById('add-image-btn');
        const imageInputsContainerAdd = document.getElementById('image-inputs-container-add');

        addImageBtn.addEventListener('click', () => {
            const currentInputs = imageInputsContainerAdd.getElementsByTagName('input').length;
            if (currentInputs < 4) {
                const newInput = document.createElement('input');
                newInput.type = 'file';
                newInput.name = 'product_images[]';
                newInput.className = 'block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 p-2 focus:outline-none';
                imageInputsContainerAdd.appendChild(newInput);
            }
            if (imageInputsContainerAdd.getElementsByTagName('input').length >= 4) {
                addImageBtn.disabled = true;
                addImageBtn.classList.add('opacity-50', 'cursor-not-allowed');
            }
        });


        // --- EDIT MODAL LOGIC ---
        const imageInputsContainerEdit = document.getElementById('image-inputs-container-edit');

        // Global Event Listener for Edit Buttons
        document.querySelectorAll('.open-edit-modal-btn').forEach(button => {
            button.addEventListener('click', function() {
                const productId = this.getAttribute('data-product-id');
                const product = productMap[productId];

                if (!product) {
                    // In the real world, this should be handled gracefully, not with alert()
                    console.error('Error: Product data not found for ID:', productId);
                    return; 
                }

                // 1. Populate form fields
                document.getElementById('edit_product_id').value = product.id;
                document.getElementById('edit_product_name_title').textContent = product.name;
                document.getElementById('edit_product_name').value = product.name;
                document.getElementById('edit_product_description').value = product.description || '';
                document.getElementById('edit_product_price').value = parseFloat(product.price).toFixed(2);
                document.getElementById('edit_category_id').value = product.category_id; // Select correct category

                // 2. Clear and populate image replacement fields
                imageInputsContainerEdit.innerHTML = '';
                const imageKeys = ['image1', 'image2', 'image3', 'image4'];
                const imageLabels = ['Main Image (Required)', 'Image 2', 'Image 3', 'Image 4'];

                for (let i = 0; i < 4; i++) {
                    const key = imageKeys[i];
                    const currentImage = product[key];
                    // The 'required' attribute here only applies if the user submits the form 
                    // without selecting a file AND there is no existing image.
                    const required = i === 0 && !currentImage ? 'required' : ''; 

                    const html = `
                        <div class="p-3 border border-gray-200 rounded-lg bg-white">
                            <label class="block mb-2 text-sm font-medium text-gray-900">Slot ${i + 1}: ${imageLabels[i]}</label>
                            ${currentImage 
                                ? `<p class="text-xs text-gray-500 mb-1">Current: <span class="font-mono">${currentImage}</span></p>`
                                : `<p class="text-xs text-gray-500 mb-1">No image currently in this slot.</p>`
                            }
                            <input type="file" name="product_images[${i}]" class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 p-2" ${required}>
                            ${i === 0 && !currentImage ? '<p class="text-xs text-red-500 mt-1">First image is REQUIRED.</p>' : ''}
                        </div>
                    `;
                    imageInputsContainerEdit.insertAdjacentHTML('beforeend', html);
                }

                openModal(editModal);
            });
        });


        // --- DELETE MODAL LOGIC ---
        
        // Global Event Listener for Delete Buttons
        document.querySelectorAll('.open-delete-modal-btn').forEach(button => {
            button.addEventListener('click', function() {
                const productId = this.getAttribute('data-product-id');
                const productName = this.getAttribute('data-product-name');

                // Populate hidden ID field in the delete form
                document.getElementById('delete_product_id_confirm').value = productId;
                // Update the visible name for confirmation
                document.getElementById('delete_product_name_text').textContent = productName;

                openModal(deleteModal);
            });
        });

        // Close modal when clicking outside (backdrop)
        window.addEventListener('click', (event) => {
            if (event.target === addModal) closeModal(addModal);
            if (event.target === editModal) closeModal(editModal);
            if (event.target === deleteModal) closeModal(deleteModal);
        });

    </script>
</body>
</html>