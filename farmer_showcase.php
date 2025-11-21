<?php
// Define primary colors
$primary_color = '#115e59'; // Deep Teal (115e59)
$light_bg = '#f7fdfc'; // A crisp, near-white background
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masterpiece: Farmer's Journey & Ecosystem</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

    <style>
        /* ------------------------------------- */
        /* Custom Colors & Utilities */
        /* ------------------------------------- */
        :root { --color-primary: <?php echo $primary_color; ?>; }
        .bg-primary { background-color: var(--color-primary); }
        .text-primary { color: var(--color-primary); }
        .bg-light { background-color: <?php echo $light_bg; ?>; }

        /* ------------------------------------- */
        /* UNIQUE STYLING: COLLAGE ALBUM */
        /* ------------------------------------- */
        .collage-container {
             /* Set a perspective for 3D tilt effects */
            perspective: 1500px; 
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .collage-item {
            transition: all 0.7s cubic-bezier(0.2, 1, 0.3, 1);
            border: 6px solid white;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2); 
            position: absolute;
            width: 280px;
            height: 200px;
            background-size: cover;
            background-position: center;
        }
        /* Specific, stylish rotations for a scattered album effect */
        .collage-1 { transform: rotate(-8deg) translate(-200px, -20px); z-index: 3; background-color: #e2e8f0; }
        .collage-2 { transform: rotate(4deg) translate(0px, 10px); z-index: 5; background-color: #cbd5e1; }
        .collage-3 { transform: rotate(10deg) translate(200px, -30px); z-index: 4; background-color: #94a3b8; }

        .collage-item:hover {
            transform: rotate(0deg) scale(1.1) translateZ(50px);
            z-index: 10;
        }
        
        /* ------------------------------------- */
        /* UNIQUE STYLING: FLOWING RIVER (Simplified GSAP target) */
        /* ------------------------------------- */
        .river-line-animation {
            height: 12px;
            background: linear-gradient(90deg, #38bdf8 0%, #115e59 50%, #38bdf8 100%);
            background-size: 200% 100%;
        }
    </style>
</head>
<body class="font-serif antialiased bg-light">

    <header class="bg-primary text-white py-16 text-center shadow-2xl">
        <h1 class="text-6xl font-black mb-2 tracking-wider" data-aos="zoom-in">The Rooted Value</h1>
        <p class="text-xl font-light opacity-90" data-aos="fade-up" data-aos-delay="300">From the Earth's hands to your family's future.</p>
    </header>
    
    <div id="river-flow" class="river-line-animation" data-aos="fade-down"></div>

    <section class="py-24 px-4 sm:px-6 lg:px-8 bg-light">
        <div class="max-w-7xl mx-auto text-center">
            <h2 class="text-4xl font-extrabold mb-20 text-primary" data-aos="fade-down">The Farmer's Real Album</h2>
            
            <div class="collage-container h-[500px] mb-20">
                
                <div class="collage-item collage-1 p-6 text-white" data-aos="flip-left" data-aos-duration="1000">
                    <i class="fas fa-tractor text-5xl mb-3 text-primary"></i>
                    <h3 class="text-xl font-bold text-primary">The Relentless Work</h3>
                    <p class="text-sm text-primary">Days are measured in sunrises and sunsets, demanding resilience against the unknown.</p>
                </div>
                
                <div class="collage-item collage-2 p-6 text-white" data-aos="flip-up" data-aos-duration="1000" data-aos-delay="200">
                    <i class="fas fa-faucet-drip text-5xl mb-3 text-red-500"></i>
                    <h3 class="text-xl font-bold text-red-500">The Struggle for Water</h3>
                    <p class="text-sm text-gray-700">Droughts and unpredictable weather make every harvest a high-stakes victory.</p>
                </div>
                
                <div class="collage-item collage-3 p-6 text-white" data-aos="flip-right" data-aos-duration="1000" data-aos-delay="400">
                    <i class="fas fa-hand-holding-dollar text-5xl mb-3 text-green-600"></i>
                    <h3 class="text-xl font-bold text-green-600">The Economic Pressure</h3>
                    <p class="text-sm text-gray-700">Fighting high costs and low prices to bring the best to your table, fairly.</p>
                </div>
            </div>
            

            <a href="#tree" class="inline-block mt-8 px-8 py-3 bg-primary text-white font-semibold rounded-full hover:bg-opacity-90 transition duration-300 shadow-xl" data-aos="zoom-in">
                Next: Our Solution & Love <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
    </section>

    <section id="tree" class="py-24 px-4 sm:px-6 lg:px-8 bg-primary text-white">
        <div class="max-w-7xl mx-auto text-center">
            <h2 class="text-4xl font-extrabold mb-16" data-aos="fade-up">The Branching Future: Our Ecosystem</h2>
            
            <div class="relative mb-16">
                <i class="fas fa-tree text-9xl text-green-300 drop-shadow-lg" data-aos="zoom-in" data-aos-duration="1500"></i>
                <h3 class="text-2xl font-bold mt-4">The Heart of Our Home Product</h3>
            </div>
            

            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-10">
                
                <div class="p-6 bg-white text-primary rounded-xl shadow-2xl h-full" data-aos="fade-up" data-aos-delay="200">
                    <i class="fas fa-box text-4xl mb-3"></i>
                    <h4 class="text-xl font-bold">The Home Product Promise</h4>
                    <p class="text-sm mt-2 opacity-80">Only the best quality. See our   new content   for ingredient origin and process transparency.</p>
                </div>

                <div class="p-6 bg-white text-primary rounded-xl shadow-2xl h-full" data-aos="fade-up" data-aos-delay="400">
                    <i class="fas fa-chart-line text-4xl mb-3"></i>
                    <h4 class="text-xl font-bold">Smart Operation,   New Design  </h4>
                    <p class="text-sm mt-2 opacity-80">Streamlined logistics and a beautiful, intuitive website. We operate with efficiency and clarity.</p>
                </div>
                
                <div class="p-6 bg-white text-primary rounded-xl shadow-2xl h-full" data-aos="fade-up" data-aos-delay="600">
                    <i class="fas fa-hand-holding-heart text-4xl mb-3"></i>
                    <h4 class="text-xl font-bold">Helping Hands</h4>
                    <p class="text-sm mt-2 opacity-80">Our programs provide education and resources, directly   helping people   in the rural communities we partner with.</p>
                </div>

                <div class="p-6 bg-white text-primary rounded-xl shadow-2xl h-full" data-aos="fade-up" data-aos-delay="800">
                    <i class="fas fa-heart text-4xl mb-3 text-red-500"></i>
                    <h4 class="text-xl font-bold">What is Love?</h4>
                    <p class="text-sm mt-2 opacity-80">It's fair wages and dignity. It is the unwavering   love for our own people  —our farmers and staff.</p>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-light py-10 text-center text-primary">
        <p class="text-xl font-medium" data-aos="fade-up">Ready to support the journey?</p>
        <a href="#" class="mt-4 inline-block px-12 py-4 text-white bg-primary font-bold text-lg uppercase tracking-wider rounded-lg hover:bg-opacity-90 transition duration-500 shadow-lg" data-aos="zoom-in" data-aos-delay="300">
            Shop the Home Product Now
        </a>
    </footer>

    <script>
        // 1. Initialize AOS
        AOS.init({
            duration: 1200,
            once: true,
            mirror: false,
        });

        // 2. GSAP Flowing River Animation (Simplified and reliable)
        gsap.to("#river-flow", {
            backgroundPosition: "200% 0", 
            ease: "none", 
            repeat: -1, 
            duration: 15, // Slow, continuous motion
        });
        
        // 3. GSAP for a subtle intro on the main title
        gsap.from("h1", {
            y: 20,
            opacity: 0,
            duration: 1.5,
            delay: 0.5,
            ease: "power3.out"
        });

    </script>
</body>
</html>