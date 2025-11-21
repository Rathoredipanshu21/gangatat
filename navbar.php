<?php
// Start session if it hasn't been started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Get the name of the current page to set the active link
$currentPage = basename($_SERVER['PHP_SELF']);

// Check if user is logged in
$is_logged_in = isset($_SESSION['user_id']);
// Get user name and sanitize it for display
$full_user_name = $_SESSION['user_name'] ?? '';
$user_first_name = !empty($full_user_name) ? explode(' ', $full_user_name)[0] : '';
?>

<head>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="icon" type="image/png" href="Assets/logo.png">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Righteous&display=swap" rel="stylesheet">


    <style>
        /* --- STATIC COLOR DEFINITION (Ensure these match your global config) --- */
        :root {
            --primary-color: #115E59;
            --text-on-primary: #ffffff;
        }

        body { font-family: 'Poppins', sans-serif; background-color: #ffffff; }
        .font-brand { font-family: 'Righteous', sans-serif; letter-spacing: 0.05em; }

        /* Navigation Link Styles - UPDATED CLASSES */
        .navbar-gangatat-link-base { position: relative; color: #4B5563; transition: color 0.3s ease-in-out; font-weight: 600; }
        .navbar-gangatat-link-base:hover { color: var(--primary-color); }
        .navbar-gangatat-link-base::after { content: ''; position: absolute; bottom: -8px; left: 0; width: 100%; height: 3px; background-color: var(--primary-color); border-radius: 2px; transition: transform 0.3s ease-in-out, background-color 0.3s; }
        .navbar-gangatat-link-base:not(.navbar-gangatat-link-active)::after { transform: scaleX(0); }
        .navbar-gangatat-link-base:not(.navbar-gangatat-link-active):hover::after { transform: scaleX(1); }
        .navbar-gangatat-link-active { color: var(--primary-color); }
        .navbar-gangatat-link-active::after { transform: scaleX(1); }
        .navbar-gangatat-mobile-active-bg { background-color: var(--primary-color); color: var(--text-on-primary); }

        /* Custom Cart Badge Animation */
        .cart-badge-animation { transition: transform 0.2s ease-in-out; }
        .cart-badge-animation.pop { animation: pop 0.3s ease-in-out forwards; }
        @keyframes pop {
            0% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.5); opacity: 1; }
            100% { transform: scale(1); opacity: 1; }
        }

        /* Stylish Profile Button - UPDATED CLASS */
        .navbar-gangatat-profile-btn {
            padding: 6px 14px;
            border-radius: 9999px;
            background-color: #e0f2f1;
            color: var(--primary-color);
            border: 1px solid #2dd4bf;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            font-weight: 600;
            display: flex;
            align-items: center;
        }
        .navbar-gangatat-profile-btn:hover {
            background-color: #ccfbf1;
            box-shadow: 0 8px 10px -3px rgba(17, 94, 89, 0.1);
            transform: translateY(-1px);
        }
        
        /* Mobile Full-Screen Overlay Styling */
        #mobile-menu-overlay {
            /* Full screen, fixed position, hidden by default */
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 60; /* Higher than the main header (50) */
            background: linear-gradient(135deg, #7c3aed, #db2777); /* Gradient from screenshot */
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease, visibility 0.3s;
            overflow-y: auto; /* Allow scrolling if content is long */
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            color: white;
        }
        #mobile-menu-overlay.open {
            opacity: 1;
            visibility: visible;
        }
        
        /* Mobile Menu Links Styling */
        .mobile-nav-link {
            font-size: 2.2rem;
            font-weight: 500;
            color: white;
            transition: color 0.2s ease;
            opacity: 0.9;
            margin: 15px 0;
        }
        .mobile-nav-link:hover {
            opacity: 1;
            color: #fca5a5;
        }
        
    </style>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'primary-static': '#115E59',
                        'text-on-primary-static': '#ffffff',
                    }
                }
            }
        }
    </script>
</head>

<body>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>

    <header id="main-header" class="fixed top-0 z-50 w-full">

        <div id="top-bar" class="bg-[var(--primary-color)] text-[var(--text-on-primary)] py-2 px-4 sm:px-6 lg:px-8">
            <div class="max-w-7xl mx-auto flex justify-between items-center text-sm">
                <div class="flex items-center space-x-4 md:space-x-6 opacity-0" id="contact-info">
                    <div class="hidden md:flex items-center space-x-2 opacity-90">
                        <i class="fa-solid fa-location-dot"></i>
                        <span>Pankaj Complex, Pune 411047</span>
                    </div>
                    <div class="flex items-center space-x-2 opacity-90">
                        <i class="fa-solid fa-phone"></i>
                        <a href="tel:+919296308653" class="hover:text-gray-200 transition-colors">+91 9296308653</a>
                    </div>
                </div>
                <div class="flex items-center space-x-4 opacity-0" id="social-links">
                    <a href="#" aria-label="Facebook" class="hover:scale-110 transition-transform"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#" aria-label="Instagram" class="hover:scale-110 transition-transform"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#" aria-label="Twitter" class="hover:scale-110 transition-transform"><i class="fa-brands fa-twitter"></i></a>
                    <a href="#" aria-label="Google Plus" class="hover:scale-110 transition-transform"><i class="fa-brands fa-google-plus-g"></i></a>
                </div>
            </div>
        </div>

        <nav class="bg-white/95 backdrop-blur-sm shadow-lg border-b border-gray-100">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-20">

                   <div class="flex-shrink-0 opacity-0" id="brand-logo">
                        <a href="index.php" class="flex items-center space-x-3">
                            <img src="Assets/logo.png" alt="GANGA TAT Logo" class="h-10 w-auto" />
                            <span class="font-brand text-3xl" style="color: var(--primary-color);">GANGA TAT</span>
                        </a>
                    </div>

                    <div class="hidden lg:flex lg:items-center lg:space-x-10">
                        <a href="index.php" class="navbar-gangatat-link-base nav-item <?php echo ($currentPage == 'index.php') ? 'navbar-gangatat-link-active' : ''; ?>">HOME</a>
                        <a href="about.php" class="navbar-gangatat-link-base nav-item <?php echo ($currentPage == 'about.php') ? 'navbar-gangatat-link-active' : ''; ?>">ABOUT US</a>
                        <a href="product.php" class="navbar-gangatat-link-base nav-item <?php echo ($currentPage == 'product.php' || $currentPage == 'product-details.php') ? 'navbar-gangatat-link-active' : ''; ?>">PRODUCTS</a>
                        <a href="contact.php" class="navbar-gangatat-link-base nav-item <?php echo ($currentPage == 'contact.php') ? 'navbar-gangatat-link-active' : ''; ?>">CONTACT US</a>
                    </div>

                    <div class="flex items-center space-x-3 sm:space-x-4">

                        <a href="cart.php" id="cart-icon-btn" class="relative p-2 rounded-full text-gray-600 hover:text-[var(--primary-color)] hover:bg-gray-100 transition duration-300 transform hover:scale-110" aria-label="View Shopping Cart">
                            <i class="fa-solid fa-shopping-cart fa-xl"></i>
                            <span id="cart-count" class="cart-badge-animation absolute top-0 right-0 inline-flex items-center justify-center h-5 w-5 rounded-full bg-red-600 text-white text-xs font-bold ring-2 ring-white hidden">
                                0
                            </span>
                        </a>

                        <?php if ($is_logged_in): ?>
                            <div class="hidden sm:flex items-center space-x-3">
                                <span class="navbar-gangatat-profile-btn">
                                    <i class="fa-solid fa-user-circle mr-2"></i>
                                    Welcome, <?= htmlspecialchars($user_first_name) ?>
                                </span>
                                <a href="logout.php" class="text-sm font-semibold text-gray-600 hover:text-red-500 transition duration-300 transform hover:scale-105" title="Logout">
                                    <i class="fa-solid fa-right-from-bracket"></i> LOGOUT
                                </a>
                            </div>
                        <?php else: ?>
                            <a href="login.php" class="hidden sm:block text-sm font-semibold text-gray-600 hover:text-[var(--primary-color)] transition duration-300 transform hover:scale-105">
                                <i class="fa-solid fa-sign-in-alt mr-1"></i> LOGIN
                            </a>
                            <a href="register.php" class="hidden md:block text-sm font-semibold bg-[var(--primary-color)] text-[var(--text-on-primary)] py-2 px-4 rounded-xl hover:brightness-110 transition duration-300 shadow-md">
                                <i class="fa-solid fa-user-plus mr-1"></i> REGISTER
                            </a>
                        <?php endif; ?>

                        <div class="flex lg:hidden">
                            <button id="mobile-menu-toggle-btn" class="inline-flex items-center justify-center p-2 rounded-md text-gray-600 hover:text-[var(--primary-color)] hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-[var(--primary-color)]" aria-expanded="false">
                                <span class="sr-only">Open main menu</span>
                                <i id="mobile-menu-icon" class="fas fa-bars fa-lg"></i>
                            </button>
                        </div>
                    </div>

                </div>
            </div>
        </nav>
    </header>
    
    <div id="mobile-menu-overlay">
        
        <button id="overlay-close-btn" class="absolute top-6 right-6 p-2 text-white hover:text-red-300 transition-colors z-50">
            <i class="fas fa-times fa-2xl"></i>
        </button>
        
        <div class="flex flex-col items-center justify-center text-center space-y-2 mb-10">
            <a href="index.php" class="mobile-nav-link">HOME</a>
            <a href="about.php" class="mobile-nav-link">ABOUT US</a>
            <a href="product.php" class="mobile-nav-link">PRODUCTS</a>
            <a href="contact.php" class="mobile-nav-link">CONTACT US</a>
        </div>
        
        <div class="absolute bottom-10 w-full text-center">
            <div class="text-white text-base font-semibold mb-4">
                <?php if ($is_logged_in): ?>
                    <p class="text-sm mb-2 opacity-75">Welcome, <strong><?= htmlspecialchars($user_first_name) ?></strong></p>
                    <a href="logout.php" class="hover:text-red-300 transition-colors"><i class="fa-solid fa-right-from-bracket mr-1"></i> LOGOUT</a>
                <?php else: ?>
                    <a href="login.php" class="mx-3 hover:text-gray-300 transition-colors"><i class="fa-solid fa-sign-in-alt mr-1"></i> LOGIN</a>
                    <a href="register.php" class="mx-3 hover:text-gray-300 transition-colors"><i class="fa-solid fa-user-plus mr-1"></i> REGISTER</a>
                <?php endif; ?>
            </div>
            
            <div class="flex items-center justify-center space-x-6 text-white text-xl">
                <a href="#" aria-label="Facebook" class="hover:scale-110 transition-transform"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="#" aria-label="Twitter" class="hover:scale-110 transition-transform"><i class="fa-brands fa-twitter"></i></a>
                <a href="#" aria-label="Instagram" class="hover:scale-110 transition-transform"><i class="fa-brands fa-instagram"></i></a>
            </div>
        </div>
        
    </div>

    <script>
        // GSAP Animation Initialization
        document.addEventListener('DOMContentLoaded', () => {
            gsap.registerPlugin();

            const tl = gsap.timeline({ defaults: { duration: 0.8, ease: "power2.out" } });

            // Animate top bar and logo
            tl.to("#contact-info", { opacity: 1, x: 0 }, 0)
              .to("#social-links", { opacity: 1, x: 0 }, 0)
              .fromTo("#brand-logo", { opacity: 0, y: -20 }, { opacity: 1, y: 0, duration: 0.5 }, 0.3)
              .fromTo(".nav-item", { opacity: 0, y: -20 }, { opacity: 1, y: 0, stagger: 0.1, duration: 0.4 }, 0.5);

            // --- Cart Logic and Global Functions ---
            const cartCountElement = document.getElementById('cart-count');

            window.getCartItems = function() {
                try {
                    const cart = JSON.parse(localStorage.getItem('cart') || '[]');
                    return Array.isArray(cart) ? cart.filter(item => typeof item === 'string' || typeof item === 'number') : [];
                } catch (e) {
                    return [];
                }
            }

            window.updateCartCount = function() {
                const cartItems = window.getCartItems();
                const count = cartItems.length;
                cartCountElement.textContent = count;

                if (count > 0) {
                    cartCountElement.classList.remove('hidden');
                } else {
                    cartCountElement.classList.add('hidden');
                }
            }

            window.animateCartBadge = function() {
                cartCountElement.classList.remove('pop');
                void cartCountElement.offsetWidth; // Force reflow
                cartCountElement.classList.add('pop');
            }

            // Initial load of the cart count
            window.updateCartCount();

            // --- Mobile Overlay Logic (Pure JS) ---
            const menuBtn = document.getElementById('mobile-menu-toggle-btn');
            const closeBtn = document.getElementById('overlay-close-btn');
            const overlay = document.getElementById('mobile-menu-overlay');
            const mainIcon = document.getElementById('mobile-menu-icon');
            const mobileLinks = overlay.querySelectorAll('a');

            function openMobileMenu() {
                overlay.classList.add('open');
                mainIcon.classList.remove('fa-bars');
                mainIcon.classList.add('fa-times'); // Change to X icon on main button
                document.body.style.overflow = 'hidden'; // Prevent scrolling of background content
                menuBtn.setAttribute('aria-expanded', 'true');
            }

            function closeMobileMenu() {
                overlay.classList.remove('open');
                mainIcon.classList.remove('fa-times');
                mainIcon.classList.add('fa-bars'); // Change back to bars icon
                document.body.style.overflow = ''; // Restore scrolling
                menuBtn.setAttribute('aria-expanded', 'false');
            }

            // Toggle logic for the main hamburger button
            menuBtn.addEventListener('click', () => {
                if (overlay.classList.contains('open')) {
                    closeMobileMenu();
                } else {
                    openMobileMenu();
                }
            });

            // Close logic for the X button inside the overlay
            closeBtn.addEventListener('click', closeMobileMenu);

            // Close menu when a link is clicked
            mobileLinks.forEach(link => {
                link.addEventListener('click', closeMobileMenu);
            });
        });
    </script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 700, once: true, easing: 'ease-in-out-quad' });
    </script>
</body>