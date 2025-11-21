<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ganga tat - Your own store</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
    
    

    <div class="main-content">
        <?php include 'navbar.php'; ?>
        <?php include 'hero.php'; ?>
        <?php include 'home-about.php'; ?>
        <?php include 'products_page.php'; ?>
        <?php include 'farmer_showcase.php'; ?>
        <?php include 'footer.php'; ?>
       
    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // We initialize AOS after the page loads to ensure animations trigger correctly
        window.addEventListener('load', () => {
            AOS.init({
                duration: 800,
                once: true, // Animation happens only once
                offset: 100, // Trigger animation when element is 100px into view
            });
        });
    </script>

</body>
</html>