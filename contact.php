<?php
// Removed STEP 1: Include the DYNAMIC color config file (config.php)
// The page will now use a fixed color scheme.
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Surgical MART</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        /* STEP 2: Define FIXED theme colors (Removed dynamic PHP variables) */
        :root {
            --primary-color: #115E59; /* Fixed Teal-900 */
            --text-on-primary: white; /* Fixed white */
            --bg-light: #f8fafc;
            /* Added a light version for the focus box shadow */
            --primary-color-20: rgba(17, 94, 89, 0.2); 
        }
        body {
            font-family: 'Poppins', sans-serif;
            background-color: white;
            color: #334155; /* slate-700 */
        }
        
        /* --- Unique Class Names for this Page --- */
        .contact-hero-section {
            background-image: url('https://images.unsplash.com/photo-1587854692152-cbe660dbde88?q=80&w=2000&auto=format&fit=crop');
        }
        .contact-hero-overlay::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            /* CHANGED to use the fixed primary color variable */
            background-color: var(--primary-color);
            opacity: 0.9;
            z-index: 1;
        }
        .contact-form-input {
            transition: all 0.3s ease;
            border-color: #cbd5e1; /* slate-300 */
        }
        /* CHANGED: Focus color is now from fixed variable */
        .contact-form-input:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px var(--primary-color-20);
        }
        /* FAQ Accordion Styles */
         .contact-faq-header {
            cursor: pointer;
        }
        .contact-faq-chevron {
            transition: transform 0.3s ease;
        }
        .contact-faq-item.active .contact-faq-chevron {
            transform: rotate(90deg);
        }
        .contact-faq-content {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.4s ease-in-out;
        }
    </style>
</head>
<body class="antialiased">

    <?php 
    
    include 'navbar.php'; 
    ?>

    <div class="contact-page-wrapper">

        <section class="contact-hero-section relative h-[50vh] flex items-center text-white bg-cover bg-center">
            <div class="contact-hero-overlay absolute inset-0"></div>
            <div class="relative z-10 container mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <div class="max-w-3xl mx-auto">
                    <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold tracking-tight" data-aos="fade-up">Get In Touch</h1>
                    <p class="mt-6 text-lg md:text-xl text-slate-200" data-aos="fade-up" data-aos-delay="200">We're here to help. Contact us for quotes, support, or any inquiries.</p>
                </div>
            </div>
        </section>

        <section class="contact-main-section py-20 sm:py-28">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid lg:grid-cols-2 gap-12 lg:gap-16">
                    <div class="contact-info-panel" data-aos="fade-right">
                        <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">Contact Information</h2>
                        <p class="mt-3 text-lg text-slate-600">Our team is ready to assist you. Reach out through any of the channels below, and we'll get back to you promptly.</p>
                        <div class="mt-10 space-y-8">
                            <div class="contact-info-item flex items-start">
                                <div class="flex-shrink-0"><i class="fas fa-map-marker-alt text-2xl p-4 rounded-full bg-[var(--primary-color)]/10" style="color: var(--primary-color);"></i></div>
                                <div class="ml-4">
                                    <h3 class="text-lg font-bold text-gray-900">Our Address</h3>
                                    <p class="mt-1 text-slate-600">Pankaj Complex, Wadegaon Shinde Road, Lohegaon, Lake View City, Pune 411047, India</p>
                                </div>
                            </div>
                            <div class="contact-info-item flex items-start">
                                <div class="flex-shrink-0"><i class="fas fa-envelope text-2xl p-4 rounded-full bg-[var(--primary-color)]/10" style="color: var(--primary-color);"></i></div>
                                <div class="ml-4">
                                    <h3 class="text-lg font-bold text-gray-900">Email Us</h3>
                                    <a href="mailto:sales@gangatat.com" class="mt-1 text-slate-600 hover:text-[var(--primary-color)]">sales@medequippro.com</a>
                                </div>
                            </div>
                            <div class="contact-info-item flex items-start">
                                <div class="flex-shrink-0"><i class="fas fa-phone-alt text-2xl p-4 rounded-full bg-[var(--primary-color)]/10" style="color: var(--primary-color);"></i></div>
                                <div class="ml-4">
                                    <h3 class="text-lg font-bold text-gray-900">Call Us</h3>
                                    <a href="tel:+919973394798" class="mt-1 text-slate-600 hover:text-[var(--primary-color)]">+91 997 339 4798</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="contact-form-panel bg-white p-8 rounded-2xl shadow-2xl border border-slate-200" data-aos="fade-left" data-aos-delay="200">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6">Send Us a Message</h2>
                        <form action="#" method="POST" class="space-y-6">
                            <div>
                                <label for="full-name" class="font-semibold text-slate-700">Full Name</label>
                                <input type="text" name="full-name" id="full-name" required class="contact-form-input w-full mt-2 px-4 py-3 rounded-lg border focus:outline-none">
                            </div>
                            <div>
                                <label for="email" class="font-semibold text-slate-700">Email Address</label>
                                <input type="email" name="email" id="email" required class="contact-form-input w-full mt-2 px-4 py-3 rounded-lg border focus:outline-none">
                            </div>
                             <div>
                                <label for="subject" class="font-semibold text-slate-700">Subject</label>
                                <input type="text" name="subject" id="subject" required class="contact-form-input w-full mt-2 px-4 py-3 rounded-lg border focus:outline-none">
                            </div>
                            <div>
                                <label for="message" class="font-semibold text-slate-700">Message</label>
                                <textarea name="message" id="message" rows="5" required class="contact-form-input w-full mt-2 px-4 py-3 rounded-lg border focus:outline-none"></textarea>
                            </div>
                            <div>
                                <button type="submit" class="w-full font-bold py-3 px-8 rounded-lg transition-all duration-300 transform hover:scale-105 hover:brightness-90 flex items-center justify-center" 
                                        style="background-color: var(--primary-color); color: var(--text-on-primary);">
                                    <i class="fas fa-paper-plane mr-3"></i> Send Message
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>

        <section class="contact-map-section" data-aos="fade-up">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3502.348093225211!2d77.21773341508242!3d28.61933588242249!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390cfd34a5555555%3A0x1b734244f74d4715!2sIndia%20Gate!5e0!3m2!1sen!2sin!4v1633434343434!5m2!1sen!2sin" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
        </section>
        
        <section class="contact-faq-section py-20 sm:py-28" style="background-color: var(--bg-light);">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-3xl mx-auto mb-16" data-aos="fade-up">
                    <h2 class="text-base font-semibold tracking-wider uppercase" style="color: var(--primary-color);">Have Questions?</h2>
                    <p class="mt-2 text-3xl font-extrabold text-gray-900 tracking-tight sm:text-4xl">Frequently Asked Questions</p>
                </div>
                <div id="faq-accordion" class="max-w-3xl mx-auto space-y-4">
                    <div class="contact-faq-item bg-white rounded-xl shadow-md border border-slate-200 overflow-hidden" data-aos="fade-up">
                        <div class="contact-faq-header flex justify-between items-center p-5"><h3 class="text-lg font-bold">What are your business hours?</h3><i class="fas fa-chevron-right contact-faq-chevron text-slate-500"></i></div>
                        <div class="contact-faq-content"><div class="p-5 border-t border-slate-200 text-slate-600"><p>Our office is open from Monday to Saturday, 9:00 AM to 6:00 PM IST. Our support team is available 24/7 for emergency inquiries.</p></div></div>
                    </div>
                    <div class="contact-faq-item bg-white rounded-xl shadow-md border border-slate-200 overflow-hidden" data-aos="fade-up" data-aos-delay="100">
                        <div class="contact-faq-header flex justify-between items-center p-5"><h3 class="text-lg font-bold">Do you ship internationally?</h3><i class="fas fa-chevron-right contact-faq-chevron text-slate-500"></i></div>
                        <div class="contact-faq-content"><div class="p-5 border-t border-slate-200 text-slate-600"><p>Currently, we primarily serve clients within India. For international orders, please contact our sales team to discuss shipping possibilities and regulations.</p></div></div>
                    </div>
                    <div class="contact-faq-item bg-white rounded-xl shadow-md border border-slate-200 overflow-hidden" data-aos="fade-up" data-aos-delay="200">
                        <div class="contact-faq-header flex justify-between items-center p-5"><h3 class="text-lg font-bold">How can I get a quote?</h3><i class="fas fa-chevron-right contact-faq-chevron text-slate-500"></i></div>
                        <div class="contact-faq-content"><div class="p-5 border-t border-slate-200 text-slate-600"><p>You can request a quote by filling out the contact form on this page with your product requirements, or by emailing our sales team directly at sales@medequippro.com.</p></div></div>
                    </div>
                </div>
            </div>
        </section>

    </div> 
    
    <?php 
    // We don't include footer.php here because we assume
    // this file (contact.php) will be included by index.php
    // If you use this as a standalone page, uncomment the line below
    include 'footer.php'; 
    ?>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            AOS.init({ duration: 800, once: true, offset: 100 });
            
            // FAQ Accordion Logic
            const faqAccordion = document.getElementById('faq-accordion');
            const faqItems = faqAccordion.querySelectorAll('.contact-faq-item');
            faqItems.forEach(item => {
                const header = item.querySelector('.contact-faq-header');
                const content = item.querySelector('.contact-faq-content');
                header.addEventListener('click', () => {
                    const isActive = item.classList.contains('active');
                    faqItems.forEach(i => { i.classList.remove('active'); i.querySelector('.contact-faq-content').style.maxHeight = '0px'; });
                    if (!isActive) {
                        item.classList.add('active');
                        content.style.maxHeight = content.scrollHeight + 'px';
                    }
                });
            });
        });
    </script>
</body>
</html>