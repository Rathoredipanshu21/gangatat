<?php
// DYNAMIC COLOR INCLUDE REMOVED as requested.
// include_once 'config.php';
// We define the static color variables here for use in inline styles.
$primary_color = '#115E59'; 
$text_on_primary = '#ffffff'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Footer Component</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />

    <!-- AOS (Animate on Scroll) Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <!-- Google Fonts: Poppins & Righteous -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Righteous&display=swap" rel="stylesheet">

    <style>
        /* --- STATIC COLOR DEFINITIONS --- */
        :root {
            --primary-color-static: #115E59;
            --text-on-primary-static: #ffffff;
        }
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #ffffff; /* Explicitly white background */
        }
        .font-brand {
            font-family: 'Righteous', sans-serif;
        }
        
        /* Background image for the footer (changed to a regional/food theme) */
        .footer-bg {
            background-image: url('https://images.unsplash.com/photo-1549465220-1a92b23a54b3?q=80&w=1934&auto=format&fit=crop');
            background-blend-mode: multiply; /* Helps the overlay stand out */
        }

        /* Applying Static Primary Color to Overlay */
        .footer-overlay::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background-color: var(--primary-color-static);
            opacity: 0.95;
            z-index: 1;
        }
    </style>
</head>
<body>

<!-- FOOTER SECTION -->
<footer class="footer-bg relative bg-cover bg-center text-white pt-20">
    <!-- Overlay for readability -->
    <div class="footer-overlay absolute inset-0"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12">
            
            <!-- About Us Section (Ganga Tat) -->
            <div class="space-y-4" data-aos="fade-up" data-aos-delay="100">
                <h3 class="text-xl font-bold border-b-2 border-white/30 pb-2 flex items-center">
                    <i class="fas fa-hand-holding-water mr-3"></i>About Ganga Tat
                </h3>
                <p class="text-gray-300">
                    We are the bridge connecting you to the authentic desi favorites of your home state, ensuring every product is fresh, regional, and delivered with love to Maharashtra.
                </p>
                <!-- Social Media Icons -->
                <div class="flex space-x-4 pt-2">
                    <a href="#" class="text-2xl text-gray-300 hover:text-white transition-transform duration-300 hover:scale-110" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#" class="text-2xl text-gray-300 hover:text-white transition-transform duration-300 hover:scale-110" aria-label="Twitter"><i class="fa-brands fa-twitter"></i></a>
                    <a href="#" class="text-2xl text-gray-300 hover:text-white transition-transform duration-300 hover:scale-110" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#" class="text-2xl text-gray-300 hover:text-white transition-transform duration-300 hover:scale-110" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
                </div>
            </div>

            <!-- Quick Links Section -->
            <div class="space-y-4" data-aos="fade-up" data-aos-delay="200">
                <h3 class="text-xl font-bold border-b-2 border-white/30 pb-2 flex items-center">
                    <i class="fa-solid fa-link mr-3"></i>Quick Links
                </h3>
                <ul class="space-y-2 text-gray-300">
                    <li><a href="index.php" class="hover:text-white flex items-center"><i class="fa-solid fa-chevron-right mr-3 text-xs"></i>Home</a></li>
                    <li><a href="about.php" class="hover:text-white flex items-center"><i class="fa-solid fa-chevron-right mr-3 text-xs"></i>About Us</a></li>
                    <li><a href="product.php" class="hover:text-white flex items-center"><i class="fa-solid fa-chevron-right mr-3 text-xs"></i>Products</a></li>
                    <li><a href="contact.php" class="hover:text-white flex items-center"><i class="fa-solid fa-chevron-right mr-3 text-xs"></i>Contact Us</a></li>
                </ul>
            </div>

            <!-- Contact Information Section (Using Pune Address) -->
            <div class="space-y-4" data-aos="fade-up" data-aos-delay="300">
                <h3 class="text-xl font-bold border-b-2 border-white/30 pb-2 flex items-center">
                    <i class="fa-solid fa-address-book mr-3"></i>Contact Info
                </h3>
                <ul class="space-y-3 text-gray-300">
                    <li class="flex items-start">
                        <i class="fa-solid fa-map-marker-alt mt-1 mr-3 text-lg"></i>
                        <!-- Using the Pune address -->
                        <span>Pankaj Complex, Lohegaon, Lake View City, Pune 411047</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fa-solid fa-phone mt-1 mr-3 text-lg"></i>
                        <a href="tel:+919296308653" class="hover:text-white">+91 9296308653</a>
                    </li>
                    <li class="flex items-start">
                        <i class="fa-solid fa-envelope mt-1 mr-3 text-lg"></i>
                        <a href="mailto:support@gangatat.com" class="hover:text-white">support@gangatat.com</a>
                    </li>
                </ul>
            </div>

            <!-- Newsletter Subscription Section -->
            <div class="space-y-4" data-aos="fade-up" data-aos-delay="400">
                <h3 class="text-xl font-bold border-b-2 border-white/30 pb-2 flex items-center">
                    <i class="fa-solid fa-paper-plane mr-3"></i>Stay Connected
                </h3>
                <p class="text-gray-300">Be the first to know about new regional arrivals and special offers.</p>
                <form class="flex flex-col sm:flex-row gap-2">
                    <input type="email" placeholder="Enter your email" class="w-full px-4 py-2.5 rounded-md text-gray-800 focus:outline-none focus:ring-2 focus:ring-white/80" required>
                    <!-- Applying Static Primary Color to Button Text -->
                    <button type="submit" class="bg-white font-bold px-5 py-2.5 rounded-md hover:bg-gray-200 transition-colors" style="color: var(--primary-color-static);">Subscribe</button>
                </form>
            </div>
        </div>

        <!-- Bottom Bar -->
        <div class="mt-16 py-6 border-t border-white/20 text-center text-gray-300" data-aos="fade-up">
            <p>&copy; <?= date('Y') ?> Ganga Tat. All Rights Reserved.</p>
            <!-- REMOVED: "Powered by Systaio Technologies" as requested. -->
        </div>
    </div>
</footer>

<!-- AOS JS -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 800,
        once: true,
        offset: 50, // Start animation a bit earlier
    });
</script>

</body>
</html>