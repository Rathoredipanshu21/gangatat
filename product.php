<?php 
    // Set the page title 
    $pageTitle = 'Our Regional Delicacies - Ganga Tat'; 

    // This includes the <body> tag and the <header> navigation
    include 'navbar.php'; 
?>

<div class="products-page-wrapper">
    
    <!-- STATIC STYLES FOR THIS PAGE ONLY -->
    <style>
        /* Define static colors for the theme */
        :root {
            --primary-color: #115E59;
            --secondary-accent: #A0522D; /* Earthy contrast */
            --tertiary-bg: #F0FCFB;
        }
        .text-primary-color { color: var(--primary-color); }
        .bg-primary-color { background-color: var(--primary-color); }
        .merriweather { font-family: 'Merriweather', serif; }

        /* Custom Wave for Flowing Design */
        .river-flow {
            width: 100%;
            height: 100px;
            background: var(--tertiary-bg);
            clip-path: polygon(0 0, 100% 0, 100% 100%, 0 70%);
        }
    </style>

    <!-- HERO SECTION - The Flow of Home -->
    <section class="page-hero-section relative h-[70vh] flex items-center text-white bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1724709162875-fe100dd0e04b?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTB8fHByb2R1Y3RzJTIwd2FyZWhvdXNlfGVufDB8fDB8fHww&auto=format&fit=crop&q=60&w=600');">
        <div class="page-hero-overlay absolute inset-0 bg-primary-color/70"></div>
        <div class="relative z-10 container mx-auto px-4 sm:px-6 lg:px-8 w-full text-center">
            <div class="max-w-3xl mx-auto">
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold tracking-tight merriweather" data-aos="fade-up">
                    Our Regional Favorites
                </h1>
                <p class="mt-6 text-lg md:text-xl text-slate-100 merriweather" data-aos="fade-up" data-aos-delay="200">
                    The authentic tastes of home, delivered from the banks of the river to your table.
                </p>
                <div class="mt-10" data-aos="fade-up" data-aos-delay="400">
                    <a href="#products-grid" class="inline-block bg-white text-primary-color font-bold py-3 px-8 rounded-lg text-center transition-transform duration-300 transform hover:scale-105 shadow-xl">
                        <i class="fas fa-arrow-down mr-2"></i> View The Catalog
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 1: GANGA TAT STORY (Narrative Focus) -->
    <section class="py-20 sm:py-28 bg-white">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">
                
                <div data-aos="fade-right">
                    <h2 class="text-base font-semibold tracking-wider uppercase text-secondary-accent">
                        Ganga Tat: The Journey of Sourcing
                    </h2>
                    <p class="mt-2 text-3xl font-extrabold text-gray-900 tracking-tight sm:text-4xl merriweather">
                        From Farmer's Hands to Your Home
                    </p>
                    <p class="mt-6 text-lg text-slate-600">
                        We are a bridge, connecting you—the individual in Maharashtra who misses the   love of your state  —with the genuine   desi favourite food items   that aren't available locally. Our platform ensures that if a product is selling in Bihar, UP, or any other region, you can purchase it here.
                    </p>
                    <div class="mt-8 space-y-4">
                        <div class="flex items-start" data-aos="fade-up" data-aos-delay="100">
                            <i class="fa-solid fa-hand-holding-usd text-2xl mt-1 flex-shrink-0 text-primary-color"></i>
                            <div class="ml-3">
                                <h4 class="text-lg font-semibold text-gray-900">Fair Regional Price</h4>
                                <p class="mt-1 text-slate-600">We partner directly with the local man and woman producers to ensure they receive a fair,   regional price   for their labor and specialized goods.</p>
                            </div>
                        </div>
                        <div class="flex items-start" data-aos="fade-up" data-aos-delay="200">
                            <i class="fa-solid fa-seedling text-2xl mt-1 flex-shrink-0 text-primary-color"></i>
                            <div class="ml-3">
                                <h4 class="text-lg font-semibold text-gray-900">Fresh Item Promise</h4>
                                <p class="mt-1 text-slate-600">By prioritizing direct sourcing, we guarantee a   fresh item   every time, preserving the authentic taste and quality you remember.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="relative grid grid-cols-2 gap-4" data-aos="zoom-in" data-aos-delay="100">
                    <img class="w-full h-56 object-cover rounded-xl shadow-lg transform rotate-1" src="https://images.unsplash.com/photo-1610433605854-32371a7aa495?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTF8fGZhcm1lciUyMGluZGlhbnxlbnwwfHwwfHx8MA%3D%3D&auto=format&fit=crop&q=60&w=600" alt="Farmer Working Hard">
                    <img class="w-full h-56 object-cover rounded-xl shadow-lg transform -rotate-2" src="https://images.unsplash.com/photo-1589778655375-3e622a9fc91c?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8aW5kaWElMjBmb29kfGVufDB8fDB8fHww&auto=format&fit=crop&q=60&w=600" alt="Regional Staple Food">
                    <img class="col-span-2 w-full h-64 object-cover rounded-xl shadow-2xl mt-4" src="https://images.unsplash.com/photo-1710186012216-9b2cf2a800bf?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8M3x8ZmFtaWx5JTIwZGlubmVyJTIwZmFybWVyfGVufDB8fDB8fHww&auto=format&fit=crop&q=60&w=600" alt="Family Eating Together">
                </div>
            </div>
        </div>
    </section>
     <?php 
                // CRUCIAL: INCLUDE THE SEPARATE PRODUCTS FILE HERE
                include 'products.php'; 
            ?>

    <!-- SECTION 2: PRODUCT CATEGORIES (Without Specific Names) -->
    <section class="py-20 sm:py-28 bg-[var(--tertiary-bg)]">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto" data-aos="fade-up">
                <h2 class="text-base font-semibold tracking-wider uppercase text-primary-color">
                    The Taste of Home
                </h2>
                <p class="mt-2 text-3xl font-extrabold text-gray-900 tracking-tight sm:text-4xl merriweather">
                    Our Desi Favorite Product Categories
                </p>
                <p class="mt-4 text-lg text-slate-600">
                    We organize our unique regional offerings into categories, allowing you to easily find the comfort food you remember, whether it's grains, snacks, or specialty items.
                </p>
            </div>

            <div class="mt-16 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                
                <div class="bg-white rounded-xl p-6 shadow-lg border-b-4 border-b-secondary-accent" data-aos="fade-up" data-aos-delay="100">
                    <i class="fa-solid fa-wheat-awn text-4xl text-primary-color mb-3"></i>
                    <h3 class="mt-2 text-xl font-bold text-gray-900">Roasted Grain Staples</h3>
                    <p class="mt-1 text-slate-600">High-protein flour derived from roasting, known for its versatility in drinks and traditional savory dishes.</p>
                </div>

                <div class="bg-white rounded-xl p-6 shadow-lg border-b-4 border-b-secondary-accent" data-aos="fade-up" data-aos-delay="200">
                    <i class="fa-solid fa-bowl-rice text-4xl text-primary-color mb-3"></i>
                    <h3 class="mt-2 text-xl font-bold text-gray-900">Aromatic Flattened Rice (Poha)</h3>
                    <p class="mt-1 text-slate-600">Multiple grades of beaten rice, ranging from fine, fragrant types to thick, hearty varieties used for different regional snacks.</p>
                </div>

                <div class="bg-white rounded-xl p-6 shadow-lg border-b-4 border-b-secondary-accent" data-aos="fade-up" data-aos-delay="300">
                    <i class="fa-solid fa-mountain-city text-4xl text-primary-color mb-3"></i>
                    <h3 class="mt-2 text-xl font-bold text-gray-900">Specialty Grains</h3>
                    <p class="mt-1 text-slate-600">Unique, highly fragrant, short-grain rice varieties essential for ceremonial or special family meals.</p>
                </div>

                <div class="bg-white rounded-xl p-6 shadow-lg border-b-4 border-b-secondary-accent" data-aos="fade-up" data-aos-delay="400">
                    <i class="fa-solid fa-gift text-4xl text-primary-color mb-3"></i>
                    <h3 class="mt-2 text-xl font-bold text-gray-900">Artisan & Snack Items</h3>
                    <p class="mt-1 text-slate-600">Includes comforting handloom textiles and healthy aquatic nuts, representing the cultural and agricultural wealth.</p>
                </div>

            </div>
        </div>
    </section>

    <!-- RIVER FLOW DIVIDER -->
    <div class="river-flow"></div>

    <!-- SECTION 3: THE FILTERABLE PRODUCT CATALOG -->
    <section id="products-grid" class="py-20 sm:py-28 bg-white">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-4xl mx-auto mb-12" data-aos="fade-up">
                <h2 class="text-base font-semibold tracking-wider uppercase text-secondary-accent">
                    The Complete Catalog
                </h2>
                <p class="mt-2 text-3xl font-extrabold text-gray-900 tracking-tight sm:text-4xl merriweather">
                    Find Your Favorite Item
                </p>
                <p class="mt-4 text-lg text-slate-600">
                    Use the filters below to browse our inventory of high-quality regional products.
                </p>
            </div>
            
           
        </div>
    </section>

    <!-- SECTION 4: LOGISTICS & ADDRESS (Final Details) -->
    <section class="py-20 sm:py-28 text-white bg-primary-color">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="text-center mb-16" data-aos="fade-up">
                <h2 class="text-4xl font-extrabold mb-2 merriweather">
                    Order & Delivery Information
                </h2>
                <p class="text-lg text-gray-200 max-w-3xl mx-auto">
                    Connecting you from our Pune hub to every corner of Maharashtra.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <!-- Delivery Rules -->
                <div class="lg:col-span-2 space-y-4" data-aos="fade-right" data-aos-delay="100">
                    <h3 class="text-2xl font-extrabold mb-4 text-white">DELIVERY SPECIALS & TERMS</h3>

                    <div class="big-delivery-notice" data-aos="fade-up" data-aos-delay="200">
                        1. DOOR DELIVERY IN PUNE FOR ORDERS ABOVE ₹3000
                    </div>

                    <div class="big-delivery-notice" data-aos="fade-up" data-aos-delay="300">
                        2. DOOR DELIVERY IN MUMBAI FOR ORDERS ABOVE ₹6000
                    </div>

                    <div class="big-delivery-notice bg-yellow-100 text-gray-900 border-yellow-500" data-aos="fade-up" data-aos-delay="400">
                        3. Rest of Maharashtra: Order from anywhere! Delivery will be completed in   7 days  .
                    </div>

                    <div class="big-delivery-notice bg-red-100 text-red-700 border-red-700" data-aos="fade-up" data-aos-delay="500">
                        PAYMENT NOTE: NO COD ACCEPTED NOW. All orders must be prepaid.
                    </div>
                </div>

                <!-- Address & Contact -->
                <div data-aos="fade-left" data-aos-delay="200">
                    <h3 class="text-2xl font-extrabold mb-4 text-white">OUR HUB: GANGATAT.COM</h3>
                    <address class="not-italic text-lg text-gray-200 space-y-1">
                        <p class="font-semibold text-white">Pankaj Complex</p>
                        <p>Wadegaon Shinde Road</p>
                        <p>Lohegaon</p>
                        <p>Lake View City</p>
                        <p>Pune   411047  </p>
                    </address>
                    <div class="mt-6">
                        <i class="fas fa-map-marked-alt text-4xl text-white opacity-80"></i>
                        <p class="text-sm mt-2 text-gray-300">The central point from which we share the comfort of your home.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

</div> 

<?php 
    // INCLUDE FOOTER
    include 'footer.php'; 
?>

<script>
    // GSAP text reveal animation for the hero section
    document.addEventListener('DOMContentLoaded', () => {
        const tl = gsap.timeline({ defaults: { duration: 0.8, ease: "power2.out" } });

        tl.fromTo(".page-hero-section h1", { y: 20, opacity: 0 }, { y: 0, opacity: 1 }, 0.4)
          .fromTo(".page-hero-section p", { y: 20, opacity: 0 }, { y: 0, opacity: 1 }, 0.6)
          .fromTo(".page-hero-section a", { scale: 0.8, opacity: 0 }, { scale: 1, opacity: 1, duration: 0.5 }, 1);
    });
</script>

</body>
</html>