<?php
// Hardcoding the color palette for maximum design control
$primary_color = '#115e59'; // Deep Teal/Earth Tone
$river_color = '#38bdf8';   // Vibrant River Blue
$light_bg = '#f7fdfc';      // Crisp Light Background
$text_on_primary = '#ffffff';

// Helper function to calculate RGBA values (still useful for shadows/overlays)
function hexToRgb($hex) {
    $hex = ltrim($hex, '#');
    if (strlen($hex) == 3) {
        $r = hexdec(substr($hex, 0, 1) . substr($hex, 0, 1));
        $g = hexdec(substr($hex, 1, 1) . substr($hex, 1, 1));
        $b = hexdec(substr($hex, 2, 1) . substr($hex, 2, 1));
    } else {
        $r = hexdec(substr($hex, 0, 2));
        $g = hexdec(substr($hex, 2, 2));
        $b = hexdec(substr($hex, 4, 2));
    }
    return ['r' => $r, 'g' => $g, 'b' => $b];
}

$rgb = hexToRgb($primary_color);
$primary_color_rgba_90 = "rgba({$rgb['r']}, {$rgb['g']}, {$rgb['b']}, 0.9)";
$primary_color_rgba_60 = "rgba({$rgb['r']}, {$rgb['g']}, {$rgb['b']}, 0.6)";
$primary_color_rgba_85 = "rgba({$rgb['r']}, {$rgb['g']}, {$rgb['b']}, 0.85)";
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ganga Tat: The Ultimate Journey Home</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        /* --- Hardcoded CSS Variables --- */
        :root {
            --primary-color: <?php echo $primary_color; ?>; 
            --river-color: <?php echo $river_color; ?>;
            --light-bg: <?php echo $light_bg; ?>;
        }
        body {
            font-family: 'Poppins', sans-serif;
            background-color: white;
            color: #334155; /* slate-700 */
        }
        
        /* --- Hero Section UPDATE: Farmer Image Background --- */
        .about-hero-section {
            /* NEW: Image of a farmer working, soil, or field. */
            background-image: url('https://images.unsplash.com/photo-1596765798031-294c6538965a?q=80&w=2000&auto=format&fit=crop'); /* Placeholder: Farmer/field image */
            background-position: center 40%; /* Adjust to keep the farmer visible */
            background-size: cover;
            background-attachment: fixed;
        }
        .hero-overlay {
             /* Overly needs to be strong to ensure text readability over the farmer's image. */
            background: linear-gradient(to bottom, <?php echo $primary_color_rgba_90; ?> 5%, <?php echo $primary_color_rgba_60; ?> 100%);
        }
        
        /* --- Unique Styling & Animations (Remaining unchanged) --- */
        .river-flow-separator {
            height: 12px;
            background: linear-gradient(90deg, var(--river-color) 0%, var(--primary-color) 50%, var(--river-color) 100%);
            background-size: 200% 100%;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        /* --- COLLAGE ALBUM DESIGN 1: SCATTERED PHOTOS --- */
        .collage-scattered-container {
            perspective: 1500px;
            height: 550px;
        }
        .collage-photo-scatter {
            transition: transform 0.8s ease;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.4);
            border: 6px solid white;
            position: absolute;
            width: 300px;
            height: 220px;
            object-fit: cover;
            transform: rotate(calc(var(--i) * 1deg));
        }
        .collage-photo-scatter:hover {
            transform: rotate(0deg) scale(1.1) translateZ(50px);
            z-index: 10;
        }

        /* --- COLLAGE ALBUM DESIGN 2: LAYERED PHOTO WALL --- */
        .collage-layered-item {
            position: relative;
            overflow: hidden;
            border-radius: 1rem;
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
        }
        .collage-layered-item img {
            transition: transform 0.5s ease-in-out;
        }
        .collage-layered-item:hover img {
            transform: scale(1.05);
        }
        
        /* --- STYLISH TIMELINE (River Journey) --- */
        .river-journey-item::before {
            content: '';
            position: absolute;
            top: 1rem;
            left: -1rem; 
            width: 2rem;
            height: 2rem;
            background-color: var(--river-color);
            border-radius: 9999px;
            border: 5px solid var(--light-bg);
            z-index: 10;
        }
        /* Stylish Background for love section */
        .love-section-bg {
             background-image: url('https://images.unsplash.com/photo-1520052203542-d3095f1b6cf0?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8OHx8aW5kaWFuJTIwZmFybWVyfGVufDB8fDB8fHww&auto=format&fit=crop&q=60&w=600');
        }
    </style>
</head>
<body class="antialiased bg-light">

    <?php include 'navbar.php'; ?>

    <div class="about-page-wrapper">

        <section class="about-hero-section relative h-screen flex items-center text-white bg-cover bg-center bg-fixed">
            <div class="hero-overlay absolute inset-0 z-10"></div>
            <div class="relative z-20 container mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <div class="max-w-4xl mx-auto">
                    <h1 class="text-6xl md:text-7xl lg:text-8xl font-black tracking-tight drop-shadow-2xl" data-aos="fade-up" data-aos-duration="1500">
                        GANGA TAT
                    </h1>
                    <h2 class="mt-4 text-3xl md:text-4xl text-slate-200 font-light drop-shadow-lg" data-aos="fade-up" data-aos-delay="300">
                        The Bank of Home: Fresh Flavors, Fading Distance.
                    </h2>
                    <a href="#journey" class="mt-10 inline-block px-10 py-4 text-lg font-semibold rounded-full shadow-2xl transition duration-500 hover:scale-105" 
                       style="background-color: var(--river-color); color: <?php echo $primary_color; ?>;" 
                       data-aos="zoom-in" data-aos-delay="600">
                        Explore Our Roots <i class="fas fa-chevron-down ml-3"></i>
                    </a>
                </div>
            </div>
        </section>
        
        <div id="river-flow" class="river-flow-separator sticky top-0 z-40"></div>

        <section id="journey" class="py-24 sm:py-32 bg-light">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid lg:grid-cols-2 gap-16 items-center">
                    <div class="about-intro-content order-2 lg:order-1" data-aos="fade-right">
                        <h3 class="text-xl font-semibold tracking-wider uppercase" style="color: var(--river-color);">The Flowing Memory</h3>
                        <p class="mt-2 text-4xl font-extrabold text-gray-900 tracking-tight sm:text-5xl">Why Ganga Tat?</p>
                        <p class="mt-6 text-lg text-slate-600">The river is a metaphor for migration, connection, and life. For those who left their hometowns, the food is the most vital tether to memory. Ganga Tat recreates that link, carrying the authentic taste of regions like Bihar to distant states like Maharashtra, ensuring that homesickness is one less thing to worry about.</p>
                        <ul class="mt-6 space-y-3 text-lg font-medium">
                            <li class="flex items-center"><i class="fas fa-check-circle mr-3" style="color: var(--river-color);"></i>   Regional Pricing:   You pay the local price.</li>
                            <li class="flex items-center"><i class="fas fa-check-circle mr-3" style="color: var(--river-color);"></i>   Authentic Source:   Direct from local vendors.</li>
                            <li class="flex items-center"><i class="fas fa-check-circle mr-3" style="color: var(--river-color);"></i>   Love & Freshness:   Every order is a piece of home.</li>
                        </ul>
                    </div>

                    <div class="collage-scattered-container order-1 lg:order-2 relative h-[500px]" data-aos="fade-left">
                        <img src="https://images.unsplash.com/photo-1681451206658-e09c11c302f1?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTl8fGhvbWVzaWNrJTIwcGVyc29uJTIwaW5kaWF8ZW58MHx8MHx8fDA%3D&auto=format&fit=crop&q=60&w=600" alt="Homesick person" class="collage-photo-scatter collage-1 top-1/4 left-1/4" style="--i: -10;"> <img src="https://media.istockphoto.com/id/1451702220/photo/portrait-of-indian-woman-enjoying-while-cooking-meal-in-the-kitchen-stock-photo.webp?a=1&b=1&s=612x612&w=0&k=20&c=jShKmufrE0Kx1m9R6WQTUNZp1UMDSd8DJZG3Bd1NrW4=" alt="Food from home" class="collage-photo-scatter collage-2 bottom-1/4 right-1/4" style="--i: 5;"> <img src="https://media.istockphoto.com/id/2172627472/photo/happy-multi-generation-family-enjoying-sweet-on-sofa-during-diwali.webp?a=1&b=1&s=612x612&w=0&k=20&c=sk0WTDEZtJTEZKnCDzXpHb68QnoxsfTmJKgJEfNM82Q=" alt="Family eating" class="collage-photo-scatter collage-3 top-1/3 right-1/2" style="--i: 20;"> <div class="absolute inset-0 bg-transparent pointer-events-none"></div>
                    </div>
                </div>
            </div>
        </section>

        <section class="love-section-bg relative py-20 sm:py-28 bg-cover bg-center bg-fixed">
            <div class="absolute inset-0 z-10" style="background-color: <?php echo $primary_color_rgba_85; ?>;"></div>
            <div class="relative z-20 container mx-auto px-4 sm:px-6 lg:px-8 text-white text-center">
                 <div class="max-w-4xl mx-auto mb-16" data-aos="fade-up">
                    <p class="text-xl font-semibold tracking-wider uppercase" style="color: var(--river-color);">Our Commitment</p>
                    <p class="mt-2 text-4xl font-extrabold tracking-tight sm:text-5xl">What is Love for Our Own People?</p>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                    <div class="about-stat-item" data-aos="zoom-in" data-aos-delay="0"><p class="text-5xl lg:text-6xl font-black text-river-color" style="color: var(--river-color);"><i class="fas fa-sack-dollar"></i></p><p class="mt-2 text-xl font-bold">Regional Pricing</p><p class="text-slate-200">Fair cost for both buyer and vendor.</p></div>
                    <div class="about-stat-item" data-aos="zoom-in" data-aos-delay="100"><p class="text-5xl lg:text-6xl font-black text-river-color" style="color: var(--river-color);"><i class="fas fa-handshake-angle"></i></p><p class="mt-2 text-xl font-bold">Vendor Empowerment</p><p class="text-slate-200">Direct partnership with local sellers.</p></div>
                    <div class="about-stat-item" data-aos="zoom-in" data-aos-delay="200"><p class="text-5xl lg:text-6xl font-black text-river-color" style="color: var(--river-color);"><i class="fas fa-route"></i></p><p class="mt-2 text-xl font-bold">Fading Distance</p><p class="text-slate-200">Connecting states with seamless logistics.</p></div>
                    <div class="about-stat-item" data-aos="zoom-in" data-aos-delay="300"><p class="text-5xl lg:text-6xl font-black text-river-color" style="color: var(--river-color);"><i class="fas fa-utensils"></i></p><p class="mt-2 text-xl font-bold">Taste of Home</p><p class="text-slate-200">Delivering culture and comfort.</p></div>
                </div>
            </div>
        </section>

        <section class="py-24 sm:py-32 bg-light">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-4xl mx-auto mb-16" data-aos="fade-up">
                    <h3 class="text-xl font-semibold tracking-wider uppercase" style="color: var(--primary-color);">Our Home Product</h3>
                    <p class="mt-2 text-4xl font-extrabold text-gray-900 tracking-tight sm:text-5xl">The Flavors We Carry</p>
                    <p class="mt-4 text-lg text-slate-600">Explore the authentic delicacies that define regional Indian cuisine, packaged fresh just for you.</p>
                </div>

                <div class="grid md:grid-cols-3 lg:grid-cols-5 gap-6">
                    <div class="collage-layered-item md:col-span-2 lg:col-span-2 h-96" data-aos="zoom-in-up" data-aos-delay="0">
                        <img src="https://images.unsplash.com/photo-1646578515903-67873a5398f9?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTV8fHJlZ2lvbmFsJTIwc3dlZXQlMjBpbmRpYW58ZW58MHx8MHx8fDA%3D&auto=format&fit=crop&q=60&w=600" alt="Regional Sweets" class="w-full h-full object-cover"> <div class="absolute inset-0 bg-black/30 flex items-end p-6"><p class="text-white text-2xl font-bold">Iconic Regional Sweets</p></div>
                    </div>
                    <div class="collage-layered-item lg:col-span-1 h-96" data-aos="zoom-in-up" data-aos-delay="100">
                        <img src="https://media.istockphoto.com/id/2197425381/photo/vibrant-display-of-spices-and-grains-in-a-bustling-indian-market.webp?a=1&b=1&s=612x612&w=0&k=20&c=ks2wfTTahi0rrg5Ul07sjPHcWdxO5AhMcMQ0h5xGgPg=" alt="Dried Snacks" class="w-full h-full object-cover"> <div class="absolute inset-0 bg-black/30 flex items-end p-6"><p class="text-white font-bold">Dry Snacks</p></div>
                    </div>
                    <div class="collage-layered-item md:col-span-3 lg:col-span-2 h-96" data-aos="zoom-in-up" data-aos-delay="200">
                        <img src="https://images.unsplash.com/photo-1589304435976-aff525eff6c5?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NHx8c3BpY2VzJTIwaW5kaWFufGVufDB8fDB8fHww&auto=format&fit=crop&q=60&w=600" alt="Spices" class="w-full h-full object-cover"> <div class="absolute inset-0 bg-black/30 flex items-end p-6"><p class="text-white text-2xl font-bold">Spice Blends & Masalas</p></div>
                    </div>
                    
                    <div class="collage-layered-item h-64 lg:col-span-1" data-aos="zoom-in-up" data-aos-delay="300">
                        <img src="https://media.istockphoto.com/id/1338316873/photo/image-ceramic-pickle-lidded-pots-hessian-covered-glass-jar-of-green-mango-chutney-recipe.webp?a=1&b=1&s=612x612&w=0&k=20&c=G97sQaQfDKanSMvzp0wRjFegs5GXEv1is_OL1h_9_SI=" alt="Pickle jars" class="w-full h-full object-cover"> <div class="absolute inset-0 bg-black/30 flex items-end p-4"><p class="text-white font-bold">Homemade Pickles</p></div>
                    </div>
                    <div class="collage-layered-item h-64 lg:col-span-2" data-aos="zoom-in-up" data-aos-delay="400">
                        <img src="https://images.unsplash.com/photo-1589556165541-4254aa9cfb39?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTZ8fEZsb3VyJTIwYW5kJTIwaW5ncmVkaWVudHMlMjBpbmRpYW58ZW58MHx8MHx8fDA%3D&auto=format&fit=crop&q=60&w=600" alt="Flour and ingredients" class="w-full h-full object-cover"> <div class="absolute inset-0 bg-black/30 flex items-end p-4"><p class="text-white font-bold">Freshly Ground Flours</p></div>
                    </div>
                    <div class="collage-layered-item h-64 lg:col-span-2" data-aos="zoom-in-up" data-aos-delay="500">
                        <img src="https://media.istockphoto.com/id/1360421543/photo/indian-snacks-for-guests.webp?a=1&b=1&s=612x612&w=0&k=20&c=WJ8N2qwWAY3QwsUdSVnWifZefsdiTFuBeyF6Hq84qmg=" alt="Tea/Snacks" class="w-full h-full object-cover"> <div class="absolute inset-0 bg-black/30 flex items-end p-4"><p class="text-white font-bold">Evening Tea Specials</p></div>
                    </div>
                </div>
            </div>
        </section>
        
        <section class="py-24 sm:py-32" style="background-color: var(--primary-color);">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-3xl mx-auto mb-20 text-white" data-aos="fade-up">
                    <h3 class="text-xl font-semibold tracking-wider uppercase" style="color: var(--river-color);">The Operational Flow</h3>
                    <p class="mt-2 text-4xl font-extrabold tracking-tight sm:text-5xl">Our Seven Steps to Freshness</p>
                </div>

                <div class="relative max-w-3xl mx-auto">
                    <div class="absolute top-0 h-full w-2 bg-white/20 left-0 ml-4" style="z-index: 1;"></div>
                    <div class="space-y-16">
                        
                        <div class="river-journey-item relative pl-16 text-white" data-aos="fade-up">
                            <i class="fas fa-map-location-dot absolute top-2 text-3xl left-0 ml-1 z-20" style="color: var(--primary-color);"></i>
                            <h4 class="text-2xl font-bold">1. Regional Sourcing (Bihar)</h4>
                            <p class="mt-1 text-slate-200">Local vendors sell their freshest goods at regional prices.</p>
                            <img src="https://images.unsplash.com/photo-1607767583339-09f1e34aa3dc?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTB8fGluZGlhbiUyMHZlbmRvcnxlbnwwfHwwfHx8MA%3D%3D&auto=format&fit=crop&q=60&w=600" alt="Vendor image" class="mt-3 w-2/3 rounded-lg shadow-xl" data-aos="zoom-in" data-aos-delay="200"> </div>
                        
                        <div class="river-journey-item relative pl-16 text-white" data-aos="fade-up" data-aos-delay="200">
                            <i class="fas fa-boxes-packing absolute top-2 text-3xl left-0 ml-1 z-20" style="color: var(--primary-color);"></i>
                            <h4 class="text-2xl font-bold">2. Quality Check & Fresh Packing</h4>
                            <p class="mt-1 text-slate-200">Items are rigorously checked, then packed (e.g., packed fresh) immediately upon order confirmation.</p>
                            <img src="https://media.istockphoto.com/id/1054311428/photo/man-unloading-food-packaging-from-truck.webp?a=1&b=1&s=612x612&w=0&k=20&c=bhoBmZQob5ZSIhDIfR-9ffWuGPHiwobuhOoCOPGT-d0=" alt="Packing image" class="mt-3 w-2/3 rounded-lg shadow-xl" data-aos="zoom-in" data-aos-delay="400"> </div>
                        
                        <div class="river-journey-item relative pl-16 text-white" data-aos="fade-up" data-aos-delay="400">
                            <i class="fas fa-truck-fast absolute top-2 text-3xl left-0 ml-1 z-20" style="color: var(--primary-color);"></i>
                            <h4 class="text-2xl font-bold">3. Cross-State Logistics</h4>
                            <p class="mt-1 text-slate-200">Our dedicated network ensures rapid and careful transit from Bihar to states like Maharashtra.</p>
                            <img src="https://images.unsplash.com/photo-1687226675098-82bfca59e5ba?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8OHx8bG9naXN0aWMlMjBpbmRpYXxlbnwwfHwwfHx8MA%3D%3D&auto=format&fit=crop&q=60&w=600" alt="Logistics image" class="mt-3 w-2/3 rounded-lg shadow-xl" data-aos="zoom-in" data-aos-delay="600"> </div>
                        
                        <div class="river-journey-item relative pl-16 text-white" data-aos="fade-up" data-aos-delay="600">
                            <i class="fas fa-hand-holding-heart absolute top-2 text-3xl left-0 ml-1 z-20" style="color: var(--primary-color);"></i>
                            <h4 class="text-2xl font-bold">4. The Love Delivered</h4>
                            <p class="mt-1 text-slate-200">The package arrives, containing not just food, but the comfort and love of home.</p>
                            <img src="https://plus.unsplash.com/premium_photo-1682092302145-a50097042ea0?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTN8fGRlbGl2ZXJ5JTIwaW5kaWFufGVufDB8fDB8fHww&auto=format&fit=crop&q=60&w=600" alt="Delivery image" class="mt-3 w-2/3 rounded-lg shadow-xl" data-aos="zoom-in" data-aos-delay="800"> </div>
                    </div>
                </div>
            </div>
        </section>
        
        <section class="py-24 sm:py-32 bg-light">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid lg:grid-cols-2 gap-16 items-center">
                    
                    <div class="order-2 lg:order-1" data-aos="fade-right">
                        <h3 class="text-xl font-semibold tracking-wider uppercase" style="color: var(--river-color);">More Than Food</h3>
                        <p class="mt-2 text-4xl font-extrabold text-gray-900 tracking-tight sm:text-5xl">The Heart of Ganga Tat</p>
                        <p class="mt-6 text-lg text-slate-600">We are dedicated to those who feel the distance—the students, the workers, the new families. We are here to deliver the one thing technology cannot replace:   the flavor of belonging  .</p>
                        <a href="#" class="mt-8 inline-block px-10 py-4 text-white font-bold text-lg uppercase tracking-wider rounded-lg shadow-lg" 
                           style="background-color: var(--river-color);" 
                           data-aos="zoom-in" data-aos-delay="300">
                            Find Your State's Love <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                    </div>
                    
                    <div class="collage-scattered-container order-1 lg:order-2 relative h-[500px]" data-aos="fade-left">
                        <img src="https://images.unsplash.com/photo-1673538064334-72dcb3cbf181?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Nnx8c21pbGluZyUyMGZhcm1lcnxlbnwwfHwwfHx8MA%3D%3D&auto=format&fit=crop&q=60&w=600" alt="Smiling Vendor" class="collage-photo-scatter collage-1 top-1/4 left-1/4" style="--i: 15;"> <img src="https://images.unsplash.com/photo-1659353741155-e988422cf9ed?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8aGFwcHklMjBjdXN0b21lciUyMHdpdGglMjBwcm9kdWN0fGVufDB8fDB8fHww&auto=format&fit=crop&q=60&w=600" alt="Happy Customer" class="collage-photo-scatter collage-2 bottom-1/4 right-1/4" style="--i: -5;"> <div class="absolute inset-0 bg-transparent pointer-events-none"></div>
                    </div>
                </div>
            </div>
        </section>

    </div> <?php include 'footer.php'; ?>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            AOS.init({ 
                duration: 900, 
                once: true, 
                offset: 150, 
                easing: 'ease-in-out-cubic' 
            });
            
            // GSAP for the smooth, continuous river flow effect on the separator
            gsap.to("#river-flow", {
                backgroundPosition: "0% 0", 
                backgroundPosition: "200% 0", 
                ease: "none", 
                repeat: -1, 
                duration: 12, // Faster flow for visual interest
            });
        });
    </script>
</body>
</html>