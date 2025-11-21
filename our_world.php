<?php
// --- Dynamic Color Configuration ---
// These are the default colors if the database connection fails.
$primary_color = '#0D47A1'; // A deep, professional blue
$text_on_primary = '#FFFFFF'; // White text for high contrast

// --- Database Connection Simulation ---
// In your real application, replace these with your actual database credentials.
$servername = "localhost"; // or your db host
$username = "root";        // your db username
$password = "";            // your db password
$dbname = "bandhan";  // your db name

// We suppress errors with '@' because in this sandboxed environment,
// the connection will fail. In production, you'd have proper error handling.
@$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn && !$conn->connect_error) {
    // SQL query from your request
    $sql = "SELECT `id`, `primary_color`, `text_on_primary` FROM `site_settings` WHERE 1 LIMIT 1";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        // Fetch the colors
        $row = $result->fetch_assoc();
        $primary_color = $row['primary_color'];
        $text_on_primary = $row['text_on_primary'];
    }
    // Close the connection
    $conn->close();
}
// If the connection fails, the script continues using the default colors.
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-R">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Krishna Chemical - Patna Branch Operations</title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome (for icons) CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    
    <!-- AOS (Animate on Scroll) CSS CDN -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <!-- Google Fonts (Inter) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Dynamic CSS Block -->
    <style>
        :root {
            --color-primary: <?php echo htmlspecialchars($primary_color); ?>;
            --color-text-on-primary: <?php echo htmlspecialchars($text_on_primary); ?>;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            scroll-behavior: smooth;
        }
        
        /* Custom classes to use the dynamic colors */
        .dynamic-bg { background-color: var(--color-primary); }
        .dynamic-text { color: var(--color-primary); }
        .dynamic-text-on-primary { color: var(--color-text-on-primary); }
        .dynamic-border { border-color: var(--color-primary); }
        .dynamic-border-bottom { border-bottom-color: var(--color-primary); }

        /* Section Title Styling */
        .section-title {
            font-size: 2.25rem; /* text-4xl */
            font-weight: 800; /* font-extrabold */
            color: var(--color-primary);
            margin-bottom: 1.5rem; /* mb-6 */
            border-bottom: 3px solid var(--color-primary);
            padding-bottom: 0.5rem; /* pb-2 */
            display: inline-block;
        }

        .hero-section {
            background: linear-gradient(135deg, var(--color-primary) 0%, <?php echo htmlspecialchars($primary_color) . 'CC'; ?> 100%);
            overflow: hidden; /* for GSAP */
        }

        .hero-title {
            transform: translateY(50px);
            opacity: 0;
        }
        .hero-subtitle {
            transform: translateY(50px);
            opacity: 0;
        }
    </style>
</head>
<body class="bg-gray-50 antialiased">

    <!-- Header -->
    <header class="dynamic-bg shadow-lg sticky top-0 z-50" data-aos="fade-down">
        <nav class="container mx-auto px-6 py-4 flex justify-between items-center">
            <div class="dynamic-text-on-primary text-2xl font-bold">
                <i class="fas fa-flask mr-2"></i>
                KRISHNA CHEMICAL
            </div>
            <div class="dynamic-text-on-primary text-lg font-semibold hidden md:block">
                Patna Branch Overview
            </div>
        </nav>
    </header>

    <!-- Hero Section -->
    <section class="hero-section dynamic-text-on-primary py-20 md:py-32 px-6">
        <div class="container mx-auto text-center">
            <h1 class="hero-title text-4xl md:text-6xl font-extrabold mb-4">OVERVIEW OF BRANCH OPERATIONS</h1>
            <p class="hero-subtitle text-xl md:text-2xl font-light">Krishna Chemical - Patna Branch</p>
        </div>
    </section>

    <!-- Main Content -->
    <main class="container mx-auto p-6 md:p-12">

        <!-- Introduction Section -->
        <section id="introduction" class="mb-20">
            <h2 class="section-title" data-aos="fade-right">
                <i class="fas fa-building mr-3"></i>Introduction
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Overview Card -->
                <div class="bg-white p-6 rounded-xl shadow-lg" data-aos="fade-up" data-aos-delay="100">
                    <i class="fas fa-clipboard-list dynamic-text text-4xl mb-4"></i>
                    <h3 class="text-2xl font-bold text-gray-800 mb-2">Branch Overview</h3>
                    <p class="text-gray-600">Patna Branch is one of the key branches of Krishna Colours, serving the Bihar region with a variety of construction chemicals. The tile adhesive manufacturing process involves sourcing, mixing, quality control, and packaging.</p>
                </div>
                <!-- Location Card -->
                <div class="bg-white p-6 rounded-xl shadow-lg" data-aos="fade-up" data-aos-delay="200">
                    <i class="fas fa-map-marker-alt dynamic-text text-4xl mb-4"></i>
                    <h3 class="text-2xl font-bold text-gray-800 mb-2">Location & Significance</h3>
                    <p class="text-gray-600">Located in the industrial area of Patna city, Sabalpur Didarganj, this branch plays a vital role in the distribution and production of our flagship products.</p>
                </div>
                <!-- Establishment Card -->
                <div class="bg-white p-6 rounded-xl shadow-lg" data-aos="fade-up" data-aos-delay="300">
                    <i class="fas fa-calendar-alt dynamic-text text-4xl mb-4"></i>
                    <h3 class="text-2xl font-bold text-gray-800 mb-2">Year of Establishment</h3>
                    <p class="text-gray-600">Established in 2022, the branch has consistently grown in production capacity and market reach.</p>
                </div>
            </div>
        </section>

        <!-- Product Overview Section -->
        <section id="products" class="mb-20">
            <h2 class="section-title" data-aos="fade-right">
                <i class="fas fa-boxes-stacked mr-3"></i>Product Overview
            </h2>
            
            <!-- Product Categories -->
            <div class="mb-12" data-aos="fade-up">
                <h3 class="text-3xl font-bold text-gray-800 mb-6">Product Categories</h3>
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-6">
                    <div class="text-center p-4 bg-white rounded-lg shadow-md"><i class="fas fa-th-large dynamic-text text-3xl mb-2"></i><span class="font-semibold text-gray-700">Tiles Adhesive</span></div>
                    <div class="text-center p-4 bg-white rounded-lg shadow-md"><i class="fas fa-paint-roller dynamic-text text-3xl mb-2"></i><span class="font-semibold text-gray-700">Wall Putty</span></div>
                    <div class="text-center p-4 bg-white rounded-lg shadow-md"><i class="fas fa-hard-hat dynamic-text text-3xl mb-2"></i><span class="font-semibold text-gray-700">Plaster</span></div>
                    <div class="text-center p-4 bg-white rounded-lg shadow-md"><i class="fas fa-cube dynamic-text text-3xl mb-2"></i><span class="font-semibold text-gray-700">Dry Concrete</span></div>
                    <div class="text-center p-4 bg-white rounded-lg shadow-md"><i class="fas fa-bricks dynamic-text text-3xl mb-2"></i><span class="font-semibold text-gray-700">BJM</span></div>
                    <div class="text-center p-4 bg-white rounded-lg shadow-md"><i class="fas fa-flask dynamic-text text-3xl mb-2"></i><span class="font-semibold text-gray-700">Other Powders</span></div>
                </div>
            </div>

            <!-- Product Range -->
            <div data-aos="fade-up">
                <h3 class="text-3xl font-bold text-gray-800 mb-6">Product Range</h3>
                <div id="product-range-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    
                    <!-- Product Card: Tile Bond -->
                    <div class="product-card bg-white rounded-xl shadow-lg overflow-hidden flex flex-col">
                        <div class="p-6">
                            <h4 class="text-2xl font-bold dynamic-text mb-3"><i class="fas fa-th-large mr-2"></i>Tile Bond (Tiles Adhesive)</h4>
                            <p class="text-gray-700 mb-4">High-strength tile adhesive for walls and floors.</p>
                            <div class="space-y-2">
                                <p class="text-gray-800 font-semibold"><i class="fas fa-star text-yellow-500 mr-2"></i><span class="font-bold">USP:</span> Excellent bonding strength, water-resistant, easy to apply.</p>
                                <p class="text-gray-800 font-semibold"><i class="fas fa-check text-green-500 mr-2"></i><span class="font-bold">Features:</span> Flexible, shock-resistant, suitable for high-traffic areas.</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Product Card: Wall Finish -->
                    <div class="product-card bg-white rounded-xl shadow-lg overflow-hidden flex flex-col">
                        <div class="p-6">
                            <h4 class="text-2xl font-bold dynamic-text mb-3"><i class="fas fa-paint-roller mr-2"></i>Wall Finish (Wall Putty)</h4>
                            <p class="text-gray-700 mb-4">High-quality putty for smooth finishes.</p>
                            <div class="space-y-2">
                                <p class="text-gray-800 font-semibold"><i class="fas fa-star text-yellow-500 mr-2"></i><span class="font-bold">USP:</span> Easy to apply, durable, water-resistant.</p>
                                <p class="text-gray-800 font-semibold"><i class="fas fa-check text-green-500 mr-2"></i><span class="font-bold">Features:</span> White, smooth finish, suitable for interior/exterior use.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Product Card: Plaster Pro -->
                    <div class="product-card bg-white rounded-xl shadow-lg overflow-hidden flex flex-col">
                        <div class="p-6">
                            <h4 class="text-2xl font-bold dynamic-text mb-3"><i class="fas fa-hard-hat mr-2"></i>Plaster Pro (Plaster)</h4>
                            <p class="text-gray-700 mb-4">Premium plaster for rendering and finishing.</p>
                            <div class="space-y-2">
                                <p class="text-gray-800 font-semibold"><i class="fas fa-star text-yellow-500 mr-2"></i><span class="font-bold">USP:</span> High strength, water-resistant, easy to work with.</p>
                                <p class="text-gray-800 font-semibold"><i class="fas fa-check text-green-500 mr-2"></i><span class="font-bold">Features:</span> Various grades/finishes, for interior/exterior use.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Product Card: Dry Mix -->
                    <div class="product-card bg-white rounded-xl shadow-lg overflow-hidden flex flex-col">
                        <div class="p-6">
                            <h4 class="text-2xl font-bold dynamic-text mb-3"><i class="fas fa-cube mr-2"></i>Dry Mix (Dry Concrete)</h4>
                            <p class="text-gray-700 mb-4">Dry concrete mix for various construction applications.</p>
                            <div class="space-y-2">
                                <p class="text-gray-800 font-semibold"><i class="fas fa-star text-yellow-500 mr-2"></i><span class="font-bold">USP:</span> Convenient, easy to mix, consistent quality.</p>
                                <p class="text-gray-800 font-semibold"><i class="fas fa-check text-green-500 mr-2"></i><span class="font-bold">Features:</span> Pre-mixed, just add water, for foundations/walls/floors.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Product Card: Block Fix -->
                    <div class="product-card bg-white rounded-xl shadow-lg overflow-hidden flex flex-col">
                        <div class="p-6">
                            <h4 class="text-2xl font-bold dynamic-text mb-3"><i class="fas fa-bricks mr-2"></i>Block Fix (BJM)</h4>
                            <p class="text-gray-700 mb-4">High-strength mortar for joining concrete blocks.</p>
                            <div class="space-y-2">
                                <p class="text-gray-800 font-semibold"><i class="fas fa-star text-yellow-500 mr-2"></i><span class="font-bold">USP:</span> Excellent bonding strength, water-resistant, durable.</p>
                                <p class="text-gray-800 font-semibold"><i class="fas fa-check text-green-500 mr-2"></i><span class="font-bold">Features:</span> For load-bearing applications, weather-resistant.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Product Card: Grout Plus -->
                    <div class="product-card bg-white rounded-xl shadow-lg overflow-hidden flex flex-col">
                        <div class="p-6">
                            <h4 class="text-2xl font-bold dynamic-text mb-3"><i class="fas fa-border-all mr-2"></i>Grout Plus (Grouts)</h4>
                            <p class="text-gray-700 mb-4">High-performance grout for filling gaps and joints.</p>
                            <div class="space-y-2">
                                <p class="text-gray-800 font-semibold"><i class="fas fa-star text-yellow-500 mr-2"></i><span class="font-bold">USP:</span> Stain-resistant, easy to clean, durable.</p>
                                <p class="text-gray-800 font-semibold"><i class="fas fa-check text-green-500 mr-2"></i><span class="font-bold">Features:</span> Available in various colors, for interior/exterior use.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Product Card: Water Shield -->
                    <div class="product-card bg-white rounded-xl shadow-lg overflow-hidden flex flex-col md:col-span-2 lg:col-span-1">
                        <div class="p-6">
                            <h4 class="text-2xl font-bold dynamic-text mb-3"><i class="fas fa-water mr-2"></i>Water Shield (Waterproofing)</h4>
                            <p class="text-gray-700 mb-4">Effective waterproofing powder for preventing water ingress.</p>
                            <div class="space-y-2">
                                <p class="text-gray-800 font-semibold"><i class="fas fa-star text-yellow-500 mr-2"></i><span class="font-bold">USP:</span> Easy to mix and apply, high water-repellent properties.</p>
                                <p class="text-gray-800 font-semibold"><i class="fas fa-check text-green-500 mr-2"></i><span class="font-bold">Features:</span> For interior/exterior use, weather-resistant.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Manufacturing Process Section -->
        <section id="manufacturing" class="mb-20">
            <h2 class="section-title" data-aos="fade-right">
                <i class="fas fa-cogs mr-3"></i>Tile Adhesive Manufacturing Process
            </h2>
            <p class="text-lg text-gray-700 mb-8" data-aos="fade-up">The tile adhesive manufacturing process involves a series of stages that transform raw materials into a high-quality adhesive product. The workflow encompasses sourcing, mixing, quality control, and packaging.</p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                <!-- Key Stages -->
                <div data-aos="fade-up" data-aos-delay="100">
                    <h3 class="text-3xl font-bold text-gray-800 mb-6">Key Stages</h3>
                    <ul class="space-y-6">
                        <li class="flex items-start"><span class="flex-shrink-0 flex items-center justify-center w-12 h-12 rounded-full dynamic-bg dynamic-text-on-primary font-bold text-xl mr-4"><i class="fas fa-truck-loading"></i></span><div><h4 class="text-xl font-semibold text-gray-800">Raw Material Sourcing</h4><p class="text-gray-600">Procurement of cement, sand, polymers, and additives.</p></div></li>
                        <li class="flex items-start"><span class="flex-shrink-0 flex items-center justify-center w-12 h-12 rounded-full dynamic-bg dynamic-text-on-primary font-bold text-xl mr-4"><i class="fas fa-blender"></i></span><div><h4 class="text-xl font-semibold text-gray-800">Weighing and Mixing</h4><p class="text-gray-600">Accurate weighing and mixing of raw materials in a specific order.</p></div></li>
                        <li class="flex items-start"><span class="flex-shrink-0 flex items-center justify-center w-12 h-12 rounded-full dynamic-bg dynamic-text-on-primary font-bold text-xl mr-4"><i class="fas fa-recycle"></i></span><div><h4 class="text-xl font-semibold text-gray-800">Grinding and Blending</h4><p class="text-gray-600">Grinding into a fine powder and blending for consistency.</p></div></li>
                        <li class="flex items-start"><span class="flex-shrink-0 flex items-center justify-center w-12 h-12 rounded-full dynamic-bg dynamic-text-on-primary font-bold text-xl mr-4"><i class="fas fa-clipboard-check"></i></span><div><h4 class="text-xl font-semibold text-gray-800">Quality Control</h4><p class="text-gray-600">Testing the mixed product for quality, consistency, and performance.</p></div></li>
                        <li class="flex items-start"><span class="flex-shrink-0 flex items-center justify-center w-12 h-12 rounded-full dynamic-bg dynamic-text-on-primary font-bold text-xl mr-4"><i class="fas fa-box-open"></i></span><div><h4 class="text-xl font-semibold text-gray-800">Packaging</h4><p class="text-gray-600">Filling and packaging the final product into bags or containers.</p></div></li>
                    </ul>
                </div>

                <!-- Equipment & Technology -->
                <div data-aos="fade-up" data-aos-delay="200">
                    <h3 class="text-3xl font-bold text-gray-800 mb-6">Equipment & Technology</h3>
                    <div class="space-y-4">
                        <div class="bg-white p-4 rounded-lg shadow-md flex items-center"><i class="fas fa-sync-alt dynamic-text text-3xl w-12 text-center"></i><span class="ml-4 text-gray-700 font-semibold">Mixing Equipment: Ribbon blenders, paddle mixers.</span></div>
                        <div class="bg-white p-4 rounded-lg shadow-md flex items-center"><i class="fas fa-cog dynamic-text text-3xl w-12 text-center"></i><span class="ml-4 text-gray-700 font-semibold">Grinding Machinery: Ball mills, hammer mills.</span></div>
                        <div class="bg-white p-4 rounded-lg shadow-md flex items-center"><i class="fas fa-vial dynamic-text text-3xl w-12 text-center"></i><span class="ml-4 text-gray-700 font-semibold">Quality Control Equipment: Compressive strength testers, rheometers.</span></div>
                        <div class="bg-white p-4 rounded-lg shadow-md flex items-center"><i class="fas fa-shipping-fast dynamic-text text-3xl w-12 text-center"></i><span class="ml-4 text-gray-700 font-semibold">Packaging Machinery: Automated filling and sealing machines.</span></div>
                        <div class="bg-white p-4 rounded-lg shadow-md flex items-center"><i class="fas fa-desktop dynamic-text text-3xl w-12 text-center"></i><span class="ml-4 text-gray-700 font-semibold">Process Control Systems: Automated monitoring systems.</span></div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Quality Assurance Section -->
        <section id="qa" class="mb-20">
            <h2 class="section-title" data-aos="fade-right">
                <i class="fas fa-shield-alt mr-3"></i>Quality Assurance
            </h2>
            <p class="text-lg text-gray-700 mb-8" data-aos="fade-up">Quality assurance is a critical component, ensuring products meet industry standards, regulations, and customer expectations.</p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Testing Protocols -->
                <div data-aos="fade-up" data-aos-delay="100">
                    <h3 class="text-3xl font-bold text-gray-800 mb-6">Testing Protocols</h3>
                    <div class="space-y-4">
                        <div class="bg-white p-6 rounded-lg shadow-md">
                            <h4 class="text-xl font-semibold dynamic-text mb-2"><i class="fas fa-flask-vial mr-2"></i>In-house Testing</h4>
                            <p class="text-gray-600">Conducted using specialized equipment like compressive strength testers, rheometers, and thermal analyzers.</p>
                        </div>
                        <div class="bg-white p-6 rounded-lg shadow-md">
                            <h4 class="text-xl font-semibold dynamic-text mb-2"><i class="fas fa-building-flag mr-2"></i>Third-party Testing</h4>
                            <p class="text-gray-600">Independent testing by accredited laboratories to verify product quality and compliance.</p>
                        </div>
                    </div>
                </div>
                <!-- Compliance -->
                <div data-aos="fade-up" data-aos-delay="200">
                    <h3 class="text-3xl font-bold text-gray-800 mb-6">Compliance</h3>
                    <div class="space-y-4">
                        <div class="bg-white p-6 rounded-lg shadow-md">
                            <h4 class="text-xl font-semibold dynamic-text mb-2"><i class="fas fa-scroll mr-2"></i>Industry Standards</h4>
                            <p class="text-gray-600">Adherence to industry standards, such as ISO, ASTM, and EN.</p>
                        </div>
                        <div class="bg-white p-6 rounded-lg shadow-md">
                            <h4 class="text-xl font-semibold dynamic-text mb-2"><i class="fas fa-gavel mr-2"></i>Regulations</h4>
                            <p class="text-gray-600">Compliance with local and international regulations, such as building codes and environmental regulations.</p>
                        </div>
                         <div class="bg-white p-6 rounded-lg shadow-md">
                            <h4 class="text-xl font-semibold dynamic-text mb-2"><i class="fas fa-certificate mr-2"></i>Certificates/Accreditations</h4>
                            <p class="text-gray-600">ISO 9001 (Quality), ISO 14001 (Environmental), BIS (Bureau of Indian Standards), etc.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Quality Control Parameters Section -->
        <section id="qc" class="mb-20">
            <h2 class="section-title" data-aos="fade-right">
                <i class="fas fa-tasks mr-3"></i>Tiles Adhesive Quality Control & Parameters
            </h2>
            <p class="text-lg text-gray-700 mb-8" data-aos="fade-up">Rigorous testing and monitoring of critical parameters to guarantee consistent performance and reliability.</p>

            <div id="qc-params-grid" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6">
                <div class="qc-param-card bg-white p-4 rounded-lg shadow-md text-center"><i class="fas fa-clock dynamic-text text-4xl mb-3"></i><h4 class="font-semibold text-gray-800">Pot Life</h4></div>
                <div class="qc-param-card bg-white p-4 rounded-lg shadow-md text-center"><i class="fas fa-hourglass-half dynamic-text text-4xl mb-3"></i><h4 class="font-semibold text-gray-800">Open Time</h4></div>
                <div class="qc-param-card bg-white p-4 rounded-lg shadow-md text-center"><i class="fas fa-hourglass-end dynamic-text text-4xl mb-3"></i><h4 class="font-semibold text-gray-800">Setting Time</h4></div>
                <div class="qc-param-card bg-white p-4 rounded-lg shadow-md text-center"><i class="fas fa-vial-circle-check dynamic-text text-4xl mb-3"></i><h4 class="font-semibold text-gray-800">Water-Powder Ratio</h4></div>
                <div class="qc-param-card bg-white p-4 rounded-lg shadow-md text-center"><i class="fas fa-weight-scale dynamic-text text-4xl mb-3"></i><h4 class="font-semibold text-gray-800">Wet Density</h4></div>
                <div class="qc-param-card bg-white p-4 rounded-lg shadow-md text-center"><i class="fas fa-feather-alt dynamic-text text-4xl mb-3"></i><h4 class="font-semibold text-gray-800">Dry Density</h4></div>
                <div class="qc-param-card bg-white p-4 rounded-lg shadow-md text-center"><i class="fas fa-arrows-up-down dynamic-text text-4xl mb-3"></i><h4 class="font-semibold text-gray-800">Tensile Strength</h4></div>
                <div class="qc-param-card bg-white p-4 rounded-lg shadow-md text-center"><i class="fas fa-link dynamic-text text-4xl mb-3"></i><h4 class="font-semibold text-gray-800">Bonding Strength</h4></div>
                <div class="qc-param-card bg-white p-4 rounded-lg shadow-md text-center"><i class="fas fa-ruler-horizontal dynamic-text text-4xl mb-3"></i><h4 class="font-semibold text-gray-800">Flexural Strength</h4></div>
                <div class="qc-param-card bg-white p-4 rounded-lg shadow-md text-center"><i class="fas fa-shield-droplet dynamic-text text-4xl mb-3"></i><h4 class="font-semibold text-gray-800">Water Resistance</h4></div>
            </div>
        </section>

        <!-- Packaging & Labelling Section -->
        <section id="packaging" class="mb-20">
            <h2 class="section-title" data-aos="fade-right">
                <i class="fas fa-box-archive mr-3"></i>Packaging and Labelling
            </h2>
            <p class="text-lg text-gray-700 mb-8" data-aos="fade-up">Crucial for protecting products and providing essential information to customers.</p>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                <!-- Packaging Details -->
                <div class_="bg-white p-8 rounded-xl shadow-lg" data-aos="fade-up" data-aos-delay="100">
                    <h3 class="text-3xl font-bold text-gray-800 mb-6"><i class="fas fa-box-open mr-2 dynamic-text"></i>Packaging Details</h3>
                    <div class="space-y-4">
                        <div>
                            <h4 class="text-xl font-semibold text-gray-800">Types of Packaging</h4>
                            <p class="text-gray-600">Bags (paper, polypropylene, or polyethylene), buckets, or containers.</p>
                        </div>
                        <div>
                            <h4 class="text-xl font-semibold text-gray-800">Importance of Packaging</h4>
                            <p class="text-gray-600">Protects from moisture, contamination, and damage, maintaining quality and shelf life.</p>
                        </div>
                    </div>
                </div>
                <!-- Labelling -->
                <div class="bg-white p-8 rounded-xl shadow-lg" data-aos="fade-up" data-aos-delay="200">
                    <h3 class="text-3xl font-bold text-gray-800 mb-6"><i class="fas fa-tags mr-2 dynamic-text"></i>Labelling</h3>
                    <div class="space-y-4">
                         <div>
                            <h4 class="text-xl font-semibold text-gray-800">Information Included</h4>
                            <p class="text-gray-600">Product name, logo, batch number, manufacturing/expiry date, MRP, safety instructions.</p>
                        </div>
                        <div>
                            <h4 class="text-xl font-semibold text-gray-800">Compliance</h4>
                            <p class="text-gray-600">Adherence to labeling standards (ISO, ASTM), consumer protection laws, and environmental regulations.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Distribution Network Section -->
        <section id="distribution" class="mb-12">
            <h2 class="section-title" data-aos="fade-right">
                <i class="fas fa-truck-fast mr-3"></i>Distribution Network
            </h2>
            <p class="text-lg text-gray-700 mb-8" data-aos="fade-up">A system of intermediaries working together to make a product available to the end consumer, ensuring efficient and effective delivery.</p>

            <!-- Distribution Channels -->
            <div class="mb-12" data-aos="fade-up">
                <h3 class="text-3xl font-bold text-gray-800 mb-6">Distribution Channels</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="bg-white p-6 rounded-xl shadow-lg text-center"><i class="fas fa-user-tie dynamic-text text-4xl mb-3"></i><h4 class="text-xl font-bold text-gray-800">Direct Channel</h4><p class="text-gray-600">Manufacturer to Consumer</p></div>
                    <div class="bg-white p-6 rounded-xl shadow-lg text-center"><i class="fas fa-store dynamic-text text-4xl mb-3"></i><h4 class="text-xl font-bold text-gray-800">Indirect Channel</h4><p class="text-gray-600">Manufacturer to Wholesaler to Retailer to Consumer</p></div>
                    <div class="bg-white p-6 rounded-xl shadow-lg text-center"><i class="fas fa-code-branch dynamic-text text-4xl mb-3"></i><h4 class="text-xl font-bold text-gray-800">Hybrid Channel</h4><p class="text-gray-600">Combination of direct and indirect</p></div>
                </div>
            </div>

            <!-- Network Overview -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="bg-white p-8 rounded-xl shadow-lg" data-aos="fade-up" data-aos-delay="100">
                    <h3 class="text-3xl font-bold text-gray-800 mb-6"><i class="fas fa-globe-americas mr-2 dynamic-text"></i>Network Overview</h3>
                    <ul class="list-disc list-inside space-y-2 text-gray-700">
                        <li>Ensure product availability and accessibility</li>
                        <li>Minimize transportation costs and delivery times</li>
                        <li>Provide real-time inventory management</li>
                        <li>Foster strong relationships with partners</li>
                        <li>Regions covered: Local, Regional, National</li>
                    </ul>
                </div>
                <div class="bg-white p-8 rounded-xl shadow-lg" data-aos="fade-up" data-aos-delay="200">
                    <h3 class="text-3xl font-bold text-gray-800 mb-6"><i class="fas fa-handshake mr-2 dynamic-text"></i>Key Partners</h3>
                    <ul class="list-disc list-inside space-y-2 text-gray-700">
                        <li><strong>Wholesalers:</strong> Buy in bulk and sell to retailers.</li>
                        <li><strong>Retailers:</strong> Sell directly to consumers.</li>
                        <li><strong>Logistics Providers:</strong> Manage transportation and warehousing.</li>
                        <li><strong>Franchisees:</strong> Operate independently under the brand.</li>
                    </ul>
                </div>
            </div>
        </section>

    </main>

    <!-- Footer -->
    <footer class="dynamic-bg dynamic-text-on-primary py-8 text-center mt-12">
        <div class="container mx-auto">
            <p>&copy; <?php echo date("Y"); ?> Krishna Chemical. All rights reserved.</p>
        </div>
    </footer>

    <!-- AOS (Animate on Scroll) JS CDN -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <!-- GSAP (GreenSock Animation) Core & ScrollTrigger Plugin CDN -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>

    <script>
        // Initialize AOS
        AOS.init({
            duration: 700, // animation duration
            once: true, // whether animation should happen only once
            offset: 50, // offset (in px) from the original trigger point
        });

        // Initialize GSAP
        document.addEventListener('DOMContentLoaded', () => {
            gsap.registerPlugin(ScrollTrigger);

            // 1. Hero Section Animation
            gsap.to(".hero-title", { 
                duration: 1.2, 
                y: 0, 
                opacity: 1, 
                ease: "power3.out",
                delay: 0.2
            });
            gsap.to(".hero-subtitle", { 
                duration: 1.2, 
                y: 0, 
                opacity: 1, 
                ease: "power3.out",
                delay: 0.5
            });

            // 2. Animate all Section Titles on scroll
            gsap.utils.toArray(".section-title").forEach(title => {
                gsap.from(title, {
                    duration: 0.8,
                    x: -50,
                    opacity: 0,
                    ease: "power2.out",
                    scrollTrigger: {
                        trigger: title,
                        start: "top 90%", // Animate when 90% from top hits the element
                        toggleActions: "play none none none"
                    }
                });
            });

            // 3. Stagger-animate Product Cards
            gsap.from(".product-card", {
                duration: 0.5,
                y: 50,
                opacity: 0,
                stagger: 0.1, // Animate one by one with 0.1s delay
                ease: "power2.out",
                scrollTrigger: {
                    trigger: "#product-range-grid",
                    start: "top 85%",
                }
            });

            // 4. Stagger-animate QC Parameter Cards (pop-in effect)
            gsap.from(".qc-param-card", {
                duration: 0.4,
                scale: 0.7,
                opacity: 0,
                stagger: 0.05,
                ease: "back.out(1.7)", // A nice 'pop' ease
                scrollTrigger: {
                    trigger: "#qc-params-grid",
                    start: "top 85%",
                }
            });
        });
    </script>

</body>
</html>