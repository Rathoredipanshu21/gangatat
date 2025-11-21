<?php
session_start();
// Include database connection. The '../' goes up one directory level.
include '../config/db.php';

// Define the target upload directory
$uploadDir = '../uploads/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}


// --- HANDLE FORM SUBMISSIONS (ADD/DELETE/EDIT) ---
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // --- Handle Headline UPDATE ---
    if (isset($_POST['update_headline'])) {
        $id_to_update = $_POST['edit_image_id'];
        $headline = !empty($_POST['headline']) ? trim($_POST['headline']) : null;

        $stmt = $conn->prepare("UPDATE hero_images SET headline = ? WHERE id = ?");
        $stmt->bind_param("si", $headline, $id_to_update);

        if ($stmt->execute()) {
            $_SESSION['message'] = "Headline updated successfully!";
            $_SESSION['message_type'] = "success";
        } else {
            $_SESSION['message'] = "Error updating headline: " . $conn->error;
            $_SESSION['message_type'] = "error";
        }
        $stmt->close();
        header("Location: hero_banner.php");
        exit();
    }

    // --- Handle Image DELETION ---
    if (isset($_POST['delete_image'])) {
        $id_to_delete = $_POST['image_id'];
        $path_to_delete = $_POST['image_path'];

        // 1. Delete from database
        $stmt = $conn->prepare("DELETE FROM hero_images WHERE id = ?");
        $stmt->bind_param("i", $id_to_delete);
        if ($stmt->execute()) {
            // 2. Delete file from server
            if (file_exists($path_to_delete)) {
                unlink($path_to_delete);
            }
            $_SESSION['message'] = "Image deleted successfully!";
            $_SESSION['message_type'] = "success";
        } else {
            $_SESSION['message'] = "Error deleting record: " . $conn->error;
            $_SESSION['message_type'] = "error";
        }
        $stmt->close();
        header("Location: hero_banner.php");
        exit();
    }

    // --- Handle Image UPLOAD ---
    if (isset($_FILES['banner_image']) && $_FILES['banner_image']['error'] == 0) {
        $imageFile = $_FILES['banner_image'];
        $imageName = uniqid() . '_' . basename($imageFile['name']);
        $targetPath = $uploadDir . $imageName;
        $dbPath = 'uploads/' . $imageName; // Path to store in DB (relative to root)

        // Get optional text field
        $headline = !empty($_POST['headline']) ? trim($_POST['headline']) : null;

        // Move the uploaded file
        if (move_uploaded_file($imageFile['tmp_name'], $targetPath)) {
            // Insert image path and text into the database
            $stmt = $conn->prepare("INSERT INTO hero_images (image_path, headline) VALUES (?, ?)");
            $stmt->bind_param("ss", $dbPath, $headline);
            if ($stmt->execute()) {
                 $_SESSION['message'] = "New image uploaded successfully!";
                 $_SESSION['message_type'] = "success";
            } else {
                 $_SESSION['message'] = "Error saving to database: " . $conn->error;
                 $_SESSION['message_type'] = "error";
            }
            $stmt->close();
        } else {
            $_SESSION['message'] = "Error uploading file.";
            $_SESSION['message_type'] = "error";
        }
        header("Location: hero_banner.php");
        exit();
    }
}

// --- FETCH EXISTING IMAGES ---
$result = $conn->query("SELECT * FROM hero_images ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Manage Hero Banners</title>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #007bff;
            --primary-hover: #0056b3;
            --danger-color: #dc3545;
            --danger-hover: #c82333;
            --success-color: #28a745;
            --success-hover: #218838;
            --warning-bg: #fff3cd;
            --warning-border: #ffeeba;
            --warning-text: #856404;
            --light-gray: #f8f9fa;
            --gray: #6c757d;
            --dark: #343a40;
            --shadow: 0 10px 30px rgba(0,0,0,0.1);
            --border-radius: 12px;
        }
        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--light-gray);
            color: var(--dark);
            margin: 0;
            padding: 2rem;
            line-height: 1.6;
        }
        .container { max-width: 1200px; margin: 0 auto; }
        .header { display: flex; justify-content: space-between; align-items: center; padding-bottom: 1rem; margin-bottom: 1rem; }
        h1 { color: var(--dark); font-weight: 600; display: flex; align-items: center; gap: 10px; }
        h1 i { color: var(--primary-color); }
        .btn-add { background-color: var(--primary-color); color: white; border: none; padding: 12px 24px; border-radius: 8px; cursor: pointer; font-size: 16px; font-weight: 500; transition: all 0.3s ease; display: flex; align-items: center; gap: 8px; box-shadow: 0 4px 15px rgba(0, 123, 255, 0.2); }
        .btn-add:hover { background-color: var(--primary-hover); transform: translateY(-2px); box-shadow: 0 6px 20px rgba(0, 123, 255, 0.3); }
        .image-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 2rem; }
        .image-card { background-color: #fff; border-radius: var(--border-radius); overflow: hidden; position: relative; box-shadow: var(--shadow); transition: transform 0.3s ease, box-shadow 0.3s ease; }
        .image-card:hover { transform: translateY(-5px); box-shadow: 0 15px 35px rgba(0,0,0,0.15); }
        .image-card img { width: 100%; height: 220px; object-fit: cover; display: block; }

        .card-info {
            padding: 1rem;
            background: #fff;
        }
        .card-info h4 {
            margin: 0;
            font-weight: 600;
            color: var(--dark);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .icon-btn {
            position: absolute;
            top: 15px;
            background-color: rgba(0,0,0,0.5);
            color: white;
            border: none;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            cursor: pointer;
            font-size: 16px;
            display: flex;
            justify-content: center;
            align-items: center;
            opacity: 0;
            transform: scale(0.8);
            transition: all 0.3s ease;
        }
        .image-card:hover .icon-btn { opacity: 1; transform: scale(1); }
        .delete-btn { right: 15px; background-color: var(--danger-color); }
        .delete-btn:hover { background-color: var(--danger-hover); transform: scale(1.1) rotate(10deg); }
        .edit-btn { right: 65px; background-color: var(--primary-color); }
        .edit-btn:hover { background-color: var(--primary-hover); transform: scale(1.1) rotate(-10deg); }
        .delete-form { display: inline; } /* To keep form from breaking layout */

        .modal { display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0, 0, 0, 0.5); justify-content: center; align-items: center; }
        .modal-content { background-color: #fff; padding: 2.5rem; border-radius: var(--border-radius); width: 90%; max-width: 500px; position: relative; box-shadow: var(--shadow); }
        .modal-close { position: absolute; top: 15px; right: 20px; color: var(--gray); font-size: 28px; font-weight: bold; cursor: pointer; transition: color 0.3s; }
        .modal-close:hover { color: var(--dark); }
        .modal-form h2 {  margin-top: 0;  margin-bottom: 1.5rem; text-align: center; font-weight: 600; }
        .modal-form .form-group { margin-bottom: 1rem; }
        .modal-form .form-group label { display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--dark); }
        .modal-form .form-group input[type="text"] { width: 100%; padding: 12px; background-color: var(--light-gray); border: 1px solid #ddd; border-radius: 8px; transition: border-color 0.3s, box-shadow 0.3s; }
        .modal-form .form-group input[type="text"]:focus { outline: none; border-color: var(--primary-color); box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.15); }
        .modal-form input[type="file"] { width: 100%; padding: 12px; background-color: var(--light-gray); border: 2px dashed #ddd; border-radius: 8px; color: var(--dark); cursor: pointer; transition: border-color 0.3s; }
        .modal-form input[type="file"]:hover { border-color: var(--primary-color); }
        .modal-form .upload-note { font-size: 0.85rem; color: var(--gray); text-align: center; margin-top: 0.5rem; }
        .btn-submit { width: 100%; margin-top: 1rem; padding: 14px; background-color: var(--success-color); color: white; border: none; border-radius: 8px; cursor: pointer; font-size: 18px; font-weight: 500; display: flex; justify-content: center; align-items: center; gap: 10px; transition: all 0.3s; }
        .btn-submit:hover { background-color: var(--success-hover); box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3); }
        
        .message { padding: 1rem 1.5rem; margin-bottom: 2rem; border-radius: 8px; color: white; text-align: center; font-weight: 500; animation: fadeIn 0.5s ease; }
        .message.success { background-color: var(--success-color); }
        .message.error { background-color: var(--danger-color); }
        .warning-box { background-color: var(--warning-bg); border: 1px solid var(--warning-border); color: var(--warning-text); padding: 1rem 1.5rem; margin-bottom: 2rem; border-radius: 8px; display: flex; align-items: center; gap: 15px; }
        .warning-box i { font-size: 1.5rem; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body>

    <div class="container">
        <div class="header" data-aos="fade-down">
            <h1><i class="fas fa-images"></i> Manage Hero Banners</h1>
            <button class="btn-add" id="addBannerBtn"><i class="fas fa-plus"></i> Add New Banner</button>
        </div>
        
        <div class="warning-box" data-aos="fade-in" data-aos-delay="100">
            <i class="fas fa-exclamation-triangle"></i>
            <div>
                <strong>Optimal Image Size:</strong> For the best results, please upload images with a <strong>16:9</strong> aspect ratio (e.g., <strong>1920x1080</strong> pixels).
            </div>
        </div>

        <?php
        if (isset($_SESSION['message'])) {
            $message_type = isset($_SESSION['message_type']) ? $_SESSION['message_type'] : 'success';
            echo '<div class="message ' . $message_type . '" data-aos="fade-in">' . $_SESSION['message'] . '</div>';
            unset($_SESSION['message']);
            unset($_SESSION['message_type']);
        }
        ?>

        <div class="image-grid">
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="image-card" data-aos="fade-up" data-aos-delay="100">
                    <img src="../<?php echo htmlspecialchars($row['image_path']); ?>" alt="Banner">
                    <div class="card-info">
                        <h4><?php echo htmlspecialchars($row['headline'] ? $row['headline'] : 'No Headline'); ?></h4>
                    </div>
                    
                    <button class="icon-btn edit-btn" title="Edit Headline" data-id="<?php echo $row['id']; ?>" data-headline="<?php echo htmlspecialchars($row['headline']); ?>">
                        <i class="fas fa-pencil-alt"></i>
                    </button>

                    <form method="POST" action="hero_banner.php" onsubmit="return confirm('Are you sure you want to delete this image?');" class="delete-form">
                        <input type="hidden" name="image_id" value="<?php echo $row['id']; ?>">
                        <input type="hidden" name="image_path" value="../<?php echo htmlspecialchars($row['image_path']); ?>">
                        <button type="submit" name="delete_image" class="icon-btn delete-btn" title="Delete Image">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </form>
                </div>
            <?php endwhile; ?>
        </div>
    </div>

    <div id="addBannerModal" class="modal">
        <div class="modal-content" data-aos="zoom-in">
            <span class="modal-close add-modal-close">&times;</span>
            <form action="hero_banner.php" method="POST" enctype="multipart/form-data" class="modal-form">
                <h2>Upload New Banner Image</h2>
                <div class="form-group">
                    <label for="banner_image">Banner Image</label>
                    <input type="file" id="banner_image" name="banner_image" accept="image/*" required>
                    <p class="upload-note">Recommended: 1920x1080 pixels</p>
                </div>
                <div class="form-group">
                    <label for="headline">Headline (Optional)</label>
                    <input type="text" id="headline" name="headline" placeholder="e.g., Moments in Time">
                </div>
                <button type="submit" class="btn-submit">
                    <i class="fas fa-cloud-upload-alt"></i> Upload Image
                </button>
            </form>
        </div>
    </div>
    
    <div id="editBannerModal" class="modal">
        <div class="modal-content" data-aos="zoom-in">
            <span class="modal-close edit-modal-close">&times;</span>
            <form action="hero_banner.php" method="POST" class="modal-form">
                <h2>Edit Headline</h2>
                <input type="hidden" id="edit_image_id" name="edit_image_id">
                <div class="form-group">
                    <label for="edit_headline">Headline</label>
                    <input type="text" id="edit_headline" name="headline" placeholder="e.g., Moments in Time">
                </div>
                <button type="submit" name="update_headline" class="btn-submit">
                    <i class="fas fa-save"></i> Save Changes
                </button>
            </form>
        </div>
    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 800, once: true, easing: 'ease-in-out' });

        // --- Modal Handling ---
        const addModal = document.getElementById('addBannerModal');
        const editModal = document.getElementById('editBannerModal');
        
        const addBtn = document.getElementById('addBannerBtn');
        const editBtns = document.querySelectorAll('.edit-btn');
        
        const addModalClose = document.querySelector('.add-modal-close');
        const editModalClose = document.querySelector('.edit-modal-close');

        // Open Add Modal
        addBtn.onclick = () => { addModal.style.display = 'flex'; AOS.refresh(); }
        
        // Open Edit Modal
        editBtns.forEach(btn => {
            btn.onclick = () => {
                const id = btn.getAttribute('data-id');
                const headline = btn.getAttribute('data-headline');
                
                document.getElementById('edit_image_id').value = id;
                document.getElementById('edit_headline').value = headline;
                
                editModal.style.display = 'flex';
                AOS.refresh();
            }
        });
        
        // Close Modals
        addModalClose.onclick = () => addModal.style.display = 'none';
        editModalClose.onclick = () => editModal.style.display = 'none';
        
        window.onclick = (event) => { 
            if (event.target == addModal) { addModal.style.display = 'none'; }
            if (event.target == editModal) { editModal.style.display = 'none'; }
        };
    </script>

</body>
</html>
<?php $conn->close(); ?>