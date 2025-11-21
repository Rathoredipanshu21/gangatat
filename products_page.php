<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ganga Tat - The Flowing Narrative</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <!-- GSAP for subtle text animations -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />

    <!-- AOS (Animate on Scroll) Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!-- Google Fonts: Poppins & Merriweather (for elegance) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Merriweather:wght@300;400;700;900&display=swap" rel="stylesheet">

    <style>
        /* --- STATIC COLOR DEFINITIONS --- */
        :root {
            --primary-color: #115E59;
            --secondary-accent: #A0522D; /* Earthy contrast */
            --tertiary-bg: #F0FCFB; /* Extremely light teal/green for flowing sections */
        }
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #ffffff;
        }
        .merriweather {
            font-family: 'Merriweather', serif;
        }
        .text-primary-color { color: var(--primary-color); }
        .bg-primary-color { background-color: var(--primary-color); }
        .text-secondary-accent { color: var(--secondary-accent); }

        /* Custom Wave Divider Style */
        .wave-divider {
            height: 100px;
            width: 100%;
            background: var(--tertiary-bg);
            /* Creating an SVG-like wave effect using clip-path */
            clip-path: polygon(0 0, 100% 0, 100% 100%, 50% 80%, 0 100%);
        }
        
        /* Custom Tree/Branch Motif Icon */
        .branch-icon {
            display: inline-block;
            color: var(--primary-color);
            background-color: #ffffff;
            border: 3px solid var(--primary-color);
            padding: 1rem;
            border-radius: 50%;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body class="text-gray-700">

    <!-- HERO SECTION - The Source (Static River Head) -->
    <section class="py-32 sm:py-40 bg-primary-color text-white relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full text-center relative z-10">
            <div data-aos="fade-down" data-aos-duration="1200">
                <i id="hero-icon" class="fas fa-hand-holding-water text-6xl text-white mb-4 opacity-0 scale-50"></i>
                <h1 id="hero-title" class="mt-2 text-5xl md:text-7xl font-extrabold tracking-tight opacity-0">
                    GANGA TAT: The River's Promise
                </h1>
                <p id="hero-text" class="mt-4 text-xl merriweather max-w-4xl mx-auto text-gray-200 opacity-0">
                    We don't list products; we trace the journey from the   farmer's hands   to your table. Experience the deep   love for our people   and the pure   culture   that flows through every authentic regional favorite we deliver.
                </p>
                <a href="#narrative" class="mt-8 inline-block bg-white text-primary-color font-bold py-3 px-8 rounded-full shadow-xl transition-all duration-300 transform hover:scale-105 opacity-0" id="hero-cta">
                    Begin the Journey <i class="fas fa-arrow-down ml-2"></i>
                </a>
            </div>
        </div>
        <!-- Abstract Flowing River/Texture Overlay -->
        <div class="absolute inset-0 z-0 opacity-10" style="background-image: url('data:image/svg+xml;utf8,<svg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 100 100\' preserveAspectRatio=\'none\'><path fill=\'#FFFFFF\' d=\'M0,50 Q25,60 50,50 T100,50 V100 H0 Z\' /></svg>'); background-repeat: repeat-x; background-size: 100% 100px;"></div>
    </section>

    <!-- SECTION 1: THE SOURCE & LABOR (Stylish Collage Album) -->
    <section id="narrative" class="py-20 sm:py-28 bg-white relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">
                
                <!-- Left: Stylish Collage Album (Visual Narrative) -->
                <div class="grid grid-cols-2 gap-4" data-aos="zoom-in" data-aos-duration="1200">
                    <img class="w-full h-48 object-cover rounded-xl shadow-xl transform hover:scale-[1.03] transition duration-500" src="https://images.unsplash.com/photo-1719498481814-bbbaf2eb4121?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8cHVyaXR5JTIwc291cmNlJTIwaW5kaWFufGVufDB8fDB8fHww&auto=format&fit=crop&q=60&w=600" alt="Purity Source">
                    <img class="w-full h-48 object-cover rounded-xl shadow-xl transform hover:scale-[1.03] transition duration-500" src="https://images.unsplash.com/photo-1741580172079-44f7eb83dd84?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTJ8fGhhcnZlc3QlMjBoYW5kJTIwaW5kaWElMjBncm91cHxlbnwwfHwwfHx8MA%3D%3D&auto=format&fit=crop&q=60&w=600" alt="Harvest Hands">
                    <img class="w-full h-48 object-cover rounded-xl shadow-xl transform hover:scale-[1.03] transition duration-500 col-span-2" src="https://plus.unsplash.com/premium_photo-1682092607850-4ee61bcf73c5?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTd8fGhhcnZlc3QlMjBoYW5kJTIwaW5kaWElMjBncm91cHxlbnwwfHwwfHx8MA%3D%3D&auto=format&fit=crop&q=60&w=600" alt="Farmer in fields">
                </div>

                <!-- Right: The Roots Content -->
                <div data-aos="fade-left" data-aos-delay="300" data-aos-duration="1000">
                    <i class="fas fa-seedling branch-icon text-3xl mb-4 text-secondary-accent"></i>
                    <h2 class="text-4xl font-extrabold text-gray-900 mb-4 merriweather">
                        1. The Roots: Labor, Land, and Legacy
                    </h2>
                    <p class="text-xl text-gray-600 mb-4">
                        Our journey begins with the   farmer and the artisan  . This is a tribute to their dedicated   sun-hardened work  . We don't speak of products, but of the   Sattu   that's been carefully roasted, the fragrant   Katarni Chawal   patiently grown, and the   Makhana   skillfully harvested from the water.
                    </p>
                    <ul class="space-y-2 text-sm font-semibold text-gray-700 mt-6">
                        <li data-aos="fade-up" data-aos-delay="400" class="flex items-center"><i class="fas fa-sun mr-3 text-primary-color"></i> Acknowledging the Farmer's Difficulty and Toil.</li>
                        <li data-aos="fade-up" data-aos-delay="500" class="flex items-center"><i class="fas fa-hands-holding-circle mr-3 text-primary-color"></i> Preserving Authentic, Traditional Sourcing.</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- WAVE DIVIDER -->
    <div class="wave-divider bg-white" style="clip-path: polygon(0 0, 100% 0, 100% 100%, 50% 80%, 0 100%);"></div>

    <!-- SECTION 2: THE FLOW OF ETHICS (How We Help People) -->
    <section class="py-20 sm:py-28 bg-[var(--tertiary-bg)]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12" data-aos="fade-up">
                <i class="fas fa-handshake branch-icon text-3xl mb-4 text-primary-color"></i>
                <h2 class="text-4xl font-extrabold text-gray-900 mb-4 merriweather">
                    2. The Flow of Ethics: Fair Exchange
                </h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    We believe the river of commerce must flow fairly. Our operation is designed to ensure the local man and woman receive a   fair regional price  , creating a system of dignity and sustainable livelihood.
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-12">
                <!-- How We Help 1 -->
                <div class="p-6 bg-white rounded-xl shadow-lg border-t-4 border-t-primary-color" data-aos="fade-up" data-aos-delay="100">
                    <i class="fas fa-money-bill-wave text-2xl text-secondary-accent mb-3"></i>
                    <h4 class="font-bold text-xl text-gray-900">Direct Pricing</h4>
                    <p class="text-sm text-gray-600 mt-2">Eliminating middlemen to ensure the highest share of the revenue goes straight to the producer's hand.</p>
                </div>
                <!-- How We Help 2 -->
                <div class="p-6 bg-white rounded-xl shadow-lg border-t-4 border-t-primary-color" data-aos="fade-up" data-aos-delay="300">
                    <i class="fas fa-people-carry-box text-2xl text-secondary-accent mb-3"></i>
                    <h4 class="font-bold text-xl text-gray-900">Community Support</h4>
                    <p class="text-sm text-gray-600 mt-2">A commitment to local man and woman sellers, building stronger regional economies together.</p>
                </div>
                <!-- How We Help 3 -->
                <div class="p-6 bg-white rounded-xl shadow-lg border-t-4 border-t-primary-color" data-aos="fade-up" data-aos-delay="500">
                    <i class="fas fa-handshake-angle text-2xl text-secondary-accent mb-3"></i>
                    <h4 class="font-bold text-xl text-gray-900">Ethical Partnership</h4>
                    <p class="text-sm text-gray-600 mt-2">Our long-term partnership ensures stability and motivation for producing   fresh, authentic items  .</p>
                </div>
            </div>
        </div>
    </section>

    <!-- WAVE DIVIDER (Inverted Color) -->
    <div class="wave-divider bg-white" style="clip-path: polygon(0 0, 100% 0, 100% 20%, 50% 0, 0 20%); background: var(--tertiary-bg);"></div>

    <!-- SECTION 3: THE BRANCHES OF COMFORT (What is Love for Our People) -->
    <section class="py-20 sm:py-28 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12" data-aos="fade-up">
                <i class="fas fa-house-chimney-heart branch-icon text-3xl mb-4 text-primary-color"></i>
                <h2 class="text-4xl font-extrabold text-gray-900 mb-4 merriweather">
                    3. The Branches: Love, Nostalgia, and Home
                </h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    What is the love for our own people? It is the feeling of home, delivered. We serve those who are   too far away from their own house  , giving them access to their culinary heritage.
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 mt-12">
                <!-- Comfort 1: Culinary Heritage -->
                <div data-aos="fade-right" data-aos-delay="100">
                    <img class="rounded-xl shadow-xl w-full h-72 object-cover mb-4" src="https://images.unsplash.com/photo-1758390286123-4750a8fc41af?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NHx8Q3VsaW5hcnklMjBIZXJpdGFnZSUyMGluJTIwaW5kaWFufGVufDB8fDB8fHww&auto=format&fit=crop&q=60&w=600" alt="Culinary Heritage">
                    <h3 class="text-2xl font-bold text-gray-900 mb-2">The Comfort Delivered</h3>
                    <p class="text-gray-600 merriweather">
                        Every package carries the comfort of   Maal Bhog Chura   or the warmth of the   Bhagalpuri Chadar  . It's a reminder of festivals, family gatherings, and childhood tastes—a piece of home culture, sealed and shipped.
                    </p>
                </div>
                <!-- Comfort 2: Logistics of Care -->
                <div data-aos="fade-left" data-aos-delay="300">
                    <img class="rounded-xl shadow-xl w-full h-72 object-cover mb-4" src="https://images.unsplash.com/photo-1577296483835-724b167c7013?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MjB8fExvZ2lzdGljcyUyMG9mJTIwQ2FyZSUyMGluZGlhbnxlbnwwfHwwfHx8MA%3D%3D&auto=format&fit=crop&q=60&w=600" alt="Logistics of Care">
                    <h3 class="text-2xl font-bold text-gray-900 mb-2">Our Operation of Love</h3>
                    <p class="text-gray-600 merriweather">
                        Our Pune-based operation ensures   door delivery   efficiency in Pune and Mumbai for high-value orders, and guaranteed 7-day delivery across the rest of Maharashtra. Care and speed are essential components of our promise.
                    </p>
                    <a href="logistics.php" class="mt-4 text-sm font-semibold text-primary-color hover:underline inline-block">View Logistics Details</a>
                </div>
            </div>
        </div>
    </section>
    
    <!-- FINAL CTA SECTION (Full Width Teal) -->
    <section class="bg-primary-color py-16 sm:py-20 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center" data-aos="zoom-in" data-aos-duration="800">
            <h2 class="text-3xl font-extrabold merriweather">Ready to Taste Home?</h2>
            <p class="mt-3 text-lg text-gray-200 merriweather max-w-3xl mx-auto">
                Explore the authentic, high-quality favorites waiting for you. Experience the flow of home comfort today.
            </p>
            <div class="mt-8">
                <a href="product-list.php" class="inline-block bg-white text-primary-color font-bold py-3 px-10 rounded-full shadow-xl transition-all duration-300 transform hover:scale-105">Order Now</a>
            </div>
        </div>
    </section>


    <!-- GSAP & AOS Initialization Script -->
    <script>
        gsap.registerPlugin();
        
        // GSAP text reveal animation
        document.addEventListener('DOMContentLoaded', () => {
            const tl = gsap.timeline({ defaults: { duration: 0.8, ease: "power2.out" } });

            tl.fromTo("#hero-icon", { scale: 0.5, opacity: 0 }, { scale: 1, opacity: 1, duration: 0.6 }, 0)
              .fromTo("#hero-title", { y: 20, opacity: 0 }, { y: 0, opacity: 1 }, 0.4)
              .fromTo("#hero-text", { y: 20, opacity: 0 }, { y: 0, opacity: 1 }, 0.6)
              .fromTo("#hero-cta", { scale: 0.8, opacity: 0 }, { scale: 1, opacity: 1, duration: 0.5 }, 1);
        });
        
        AOS.init({
            duration: 800,  
            once: true,     
            offset: 100,    
        });
    </script>
</body>
</html>