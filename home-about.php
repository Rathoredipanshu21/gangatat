<?php
// DYNAMIC COLOR INCLUDE REMOVED as requested.
// include_once 'config.php'; 

// NOTE: This file uses Tailwind CSS and custom styles to create a highly responsive
// and aesthetically pleasing two-section "About" page focused on regional products.
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <!-- CRUCIAL: Ensures responsiveness on all devices -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>About Ganga Tat - Connecting You to Home</title>

    <!-- Load Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Load AOS for scroll animations -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <!-- Load Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Load Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Playfair+Display:wght@700;900&family=Merriweather:wght@300;400;700&display=swap" rel="stylesheet">

    <style>
        /* --- CORE STYLING & OVERFLOW FIX --- */
        
        /* Hiding horizontal overflow globally to meet the requirement */
        html, body {
            overflow-x: hidden; 
        }

        /* --- STATIC COLOR DEFINITIONS (Deep Teal Theme) --- */
        :root {
            /* Primary Color: Deep Teal/Green (115e59) */
            --primary-color: #115E59; 
            /* Secondary Accent Color (Earthy/Copper Complementary) */
            --secondary-color: #A0522D; 
            /* Tertiary Background (Soft contrast to white) */
            --tertiary-bg: #F5F5F5; 
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #ffffff; 
        }
        
        .playfair {
            font-family: 'Playfair Display', serif;
        }
        
        .merriweather {
            font-family: 'Merriweather', serif;
            font-weight: 300;
        }
        
        /* Utility class for icon background */
        .icon-bg-warm {
            background-color: #E6F0EE; 
        }
        
        /* Custom robust shadow for elements */
        .custom-shadow {
            box-shadow: 0 15px 40px -15px rgba(17, 94, 89, 0.2);
        }

        /* Ensure all text handles long words gracefully */
        p, h1, h2, h3, h4 {
            word-wrap: break-word;
            overflow-wrap: break-word;
        }

        /* Fluid Typography Improvement: Scale headline size more aggressively on mobile */
        @media (max-width: 640px) {
            .playfair-mobile-scale {
                font-size: 2rem !important; /* Base size */
            }
        }
        @media (max-width: 480px) {
            .playfair-mobile-scale {
                font-size: 1.75rem !important; /* Smaller size for tiny screens */
            }
        }
    </style>
</head>
<body>

<!-- ============== HERO / ABOUT SECTION (The Ganga Tat Story) ============== -->
<section class="py-20 sm:py-28 bg-[var(--tertiary-bg)]">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">

            <!-- Left: Image and Callout -->
            <div class="relative max-w-lg mx-auto lg:max-w-none" data-aos="fade-right" data-aos-duration="1000">
                <img src="https://images.unsplash.com/photo-1716816211590-c15a328a5ff0?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8N3x8QXV0aGVudGljJTIwcmVnaW9uYWwlMjBJbmRpYW4lMjBpbmdyZWRpZW50cyUyMGFuZCUyMHNwaWNlc3xlbnwwfHwwfHx8MA%3D%3D&auto=format&fit=crop&q=80&w=800" 
                     alt="Authentic regional Indian ingredients and spices" 
                     class="rounded-2xl custom-shadow w-full h-auto object-cover aspect-square lg:aspect-[4/3] border-4 border-white transform hover:scale-[1.01] transition duration-500 ease-in-out">
                
                <!-- Stylish Floating Callout -->
                <div class="absolute -bottom-6 -right-6 bg-white p-4 rounded-xl custom-shadow w-48 text-center hidden sm:block border-b-4" 
                     style="border-color: var(--secondary-color);" 
                     data-aos="fade-up" data-aos-delay="400">
                    <p class="font-bold text-lg text-gray-800 playfair">Taste the Distance</p>
                    <p class="text-xs text-slate-600">Connecting India, one bite at a time.</p>
                </div>
            </div>

            <!-- Right: Text Content and Features -->
            <div data-aos="fade-left" data-aos-duration="1000" data-aos-delay="200">
                
                <!-- Primary Heading -->
                <h2 class="text-base font-semibold tracking-widest uppercase" style="color: var(--primary-color);">
                    Our Mission
                </h2>
                <h3 class="mt-2 text-3xl md:text-5xl font-extrabold text-gray-900 tracking-tight playfair leading-tight playfair-mobile-scale">
                    Bringing Your Home State's Love to Maharashtra
                </h3>
                
                <!-- Main Description Paragraphs -->
                <p class="mt-6 text-lg merriweather text-slate-700">
                    **Ganga Tat (गंगा तट)**, meaning '**Bank of the River**,' symbolizes a lifeline. Just as the Ganga nourishes the soil and connects vast stretches of land, we aim to nourish your soul and connect you to the authentic desi favorite food items from your native region across India.
                </p>
                
                <p class="mt-4 text-lg merriweather text-slate-700">
                    We specialize in those cherished regional products that are simply **not available** in your current state. If your favourite food item is selling in Bihar, UP, or any other state, and you're in Maharashtra, Ganga Tat makes it purchasable.
                </p>

                <!-- Feature List -->
                <div class="mt-8 space-y-6">
                    <!-- Feature 1 -->
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <!-- Icon using Secondary Color -->
                            <i class="fa-solid fa-hand-holding-heart text-2xl p-3 rounded-full icon-bg-warm" style="color: var(--secondary-color);"></i>
                        </div>
                        <div class="ml-4">
                            <h4 class="text-xl font-bold text-gray-900">A Taste of Authentic Comfort</h4>
                            <p class="mt-1 text-slate-600 text-base">We deliver an essential piece of your culinary heritage, helping those who are too far away from their home access the comfort they crave.</p>
                        </div>
                    </div>
                    <!-- Feature 2 -->
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <!-- Icon using Secondary Color -->
                            <i class="fa-solid fa-user-check text-2xl p-3 rounded-full icon-bg-warm" style="color: var(--secondary-color);"></i>
                        </div>
                        <div class="ml-4">
                            <h4 class="text-xl font-bold text-gray-900">Fair Trade & Guaranteed Freshness</h4>
                            <p class="mt-1 text-slate-600 text-base">By partnering directly with local producers, we guarantee a fresh item sourced at its best, while ensuring the local man or woman receives a fair regional price.</p>
                        </div>
                    </div>
                </div>
                
                <!-- Call to Action Button -->
                <div class="mt-10">
                    <!-- Button using Primary Color -->
                    <a href="product-list.php" 
                       class="inline-flex items-center font-bold py-3 px-8 rounded-full transition-all duration-300 transform hover:scale-105 shadow-xl"
                       style="background-color: var(--primary-color); color: white;">
                        View Regional Favorites <i class="fas fa-arrow-right ml-3"></i>
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>

        <?php include 'products.php'; ?>


<!-- ============== PRODUCTS OVERVIEW SECTION (The Desi Favourites) ============== -->
<section class="py-20 sm:py-28 bg-white">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Section Header -->
        <div class="text-center mb-16" data-aos="fade-up">
            <!-- Primary Heading -->
            <h2 class="text-base font-semibold tracking-widest uppercase" style="color: var(--primary-color);">
                The Essentials
            </h2>
            <h3 class="mt-2 text-3xl md:text-4xl font-extrabold text-gray-900 tracking-tight playfair playfair-mobile-scale">
                Our Core Desi Favorites Collection
            </h3>
            <p class="mt-4 max-w-2xl mx-auto text-lg merriweather text-slate-600">
                A selection of high-quality, authentic regional staples—sourced for their purity, not their brand name.
            </p>
        </div>

        <!-- Product Cards Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

            <!-- Card Template: Uses Tertiary BG, Secondary Border, and Primary Icon Color -->
            
            <!-- 1. Sattu -->
            <div class="bg-[var(--tertiary-bg)] p-8 rounded-2xl custom-shadow transform transition-all duration-300 hover:shadow-2xl hover:-translate-y-1 border-b-4" 
                 style="border-color: var(--secondary-color);" 
                 data-aos="fade-up" data-aos-delay="100">
                <div class="flex-shrink-0">
                    <i class="fa-solid fa-bag-shopping text-4xl p-3 rounded-full icon-bg-warm" style="color: var(--primary-color);"></i>
                </div>
                <h4 class="mt-6 text-xl font-bold text-gray-900">Sattu (Roasted Gram Flour)</h4>
                <p class="mt-2 text-slate-600 text-base">The high-protein, energy-packed nutritional staple, perfect for quick drinks and traditional stuffed breads.</p>
            </div>

            <!-- 2. Poha Varieties -->
            <div class="bg-[var(--tertiary-bg)] p-8 rounded-2xl custom-shadow transform transition-all duration-300 hover:shadow-2xl hover:-translate-y-1 border-b-4" 
                 style="border-color: var(--secondary-color);" 
                 data-aos="fade-up" data-aos-delay="200">
                <div class="flex-shrink-0">
                    <i class="fa-solid fa-seed-of-life text-4xl p-3 rounded-full icon-bg-warm" style="color: var(--primary-color);"></i>
                </div>
                <h4 class="mt-6 text-xl font-bold text-gray-900">Katarni, Mota & Maal Bhog Poha</h4>
                <p class="mt-2 text-slate-600 text-base">A spectrum of flattened rice—from the fragrant Katarni to the filling Mota and premium Maal Bhog varieties.</p>
            </div>

            <!-- 3. Katarni Chawal -->
            <div class="bg-[var(--tertiary-bg)] p-8 rounded-2xl custom-shadow transform transition-all duration-300 hover:shadow-2xl hover:-translate-y-1 border-b-4" 
                 style="border-color: var(--secondary-color);" 
                 data-aos="fade-up" data-aos-delay="300">
                <div class="flex-shrink-0">
                    <i class="fa-solid fa-bowl-rice text-4xl p-3 rounded-full icon-bg-warm" style="color: var(--primary-color);"></i>
                </div>
                <h4 class="mt-6 text-xl font-bold text-gray-900">Katarni Chawal (Aromatic Rice)</h4>
                <p class="mt-2 text-slate-600 text-base">The distinctively fragrant, fine-grain rice used to elevate any special or everyday meal with its unique aroma.</p>
            </div>

            <!-- 4. Bhagalpuri Chadar -->
            <div class="bg-[var(--tertiary-bg)] p-8 rounded-2xl custom-shadow transform transition-all duration-300 hover:shadow-2xl hover:-translate-y-1 border-b-4" 
                 style="border-color: var(--secondary-color);" 
                 data-aos="fade-up" data-aos-delay="100">
                <div class="flex-shrink-0">
                    <i class="fa-solid fa-blanket text-4xl p-3 rounded-full icon-bg-warm" style="color: var(--primary-color);"></i>
                </div>
                <h4 class="mt-6 text-xl font-bold text-gray-900">Bhagalpuri Chadar</h4>
                <p class="mt-2 text-slate-600 text-base">The soft, breathable, traditional handloom cotton stole, perfect for comfort and utility.</p>
            </div>

            <!-- 5. Makhana -->
            <div class="bg-[var(--tertiary-bg)] p-8 rounded-2xl custom-shadow transform transition-all duration-300 hover:shadow-2xl hover:-translate-y-1 border-b-4" 
                 style="border-color: var(--secondary-color);" 
                 data-aos="fade-up" data-aos-delay="200">
                <div class="flex-shrink-0">
                    <i class="fa-solid fa-cube text-4xl p-3 rounded-full icon-bg-warm" style="color: var(--primary-color);"></i>
                </div>
                <h4 class="mt-6 text-xl font-bold text-gray-900">Makhana (Fox Nuts)</h4>
                <p class="mt-2 text-slate-600 text-base">High-quality, light, and nutritious fox nuts—a versatile, guilt-free snack from the aquatic fields.</p>
            </div>

            <!-- 6. Placeholder for future expansion -->
            <div class="bg-[var(--tertiary-bg)] p-8 rounded-2xl custom-shadow transform transition-all duration-300 hover:shadow-2xl hover:-translate-y-1 border-b-4" 
                 style="border-color: var(--secondary-color);" 
                 data-aos="fade-up" data-aos-delay="300">
                <div class="flex-shrink-0">
                    <i class="fa-solid fa-utensils text-4xl p-3 rounded-full icon-bg-warm" style="color: var(--primary-color);"></i>
                </div>
                <h4 class="mt-6 text-xl font-bold text-gray-900">More Regional Specialties</h4>
                <p class="mt-2 text-slate-600 text-base">We are continuously expanding our collection to include more favorites from various states across India.</p>
            </div>

        </div>
    </div>
</section>

<!-- --- -->

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    // Initialize AOS for smooth scroll animations
    AOS.init({
        duration: 800,
        once: true,
        offset: 120,
    });
</script>

</body>
</html>