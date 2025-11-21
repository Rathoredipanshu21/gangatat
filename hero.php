<?php
// Connect to the database. Make sure the path is correct.
// NOTE: This file assumes a 'config/db.php' file exists for database connection.
include 'config/db.php'; 

// --- Fetch images and their associated text from the database ---
// It is a good practice to handle potential connection errors before querying.
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$result = $conn->query("SELECT image_path, headline, description FROM hero_images ORDER BY id DESC");
$slides = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $slides[] = $row;
    }
} else {
    // Provide a default slide if the database is empty or connection fails to prevent a blank screen
    $slides[] = [
        // Using a high-quality placeholder image for visual appeal
        'image_path' => 'https://images.unsplash.com/photo-1542470659976-13d4323c2a68?q=80&w=2500&auto=format&fit=crop',
        'headline' => 'Discover Worlds Unseen',
        'description' => 'Dive into breathtaking landscapes and untold stories. Our hero section uses fluid typography and cinematic styling to deliver an immersive experience on any device.'
    ];
     $slides[] = [
        'image_path' => 'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1920&q=80',
        'headline' => 'The Next Chapter Awaits',
        'description' => 'From vast oceans to towering peaks, every moment is a scene waiting to unfold. Experience true responsiveness and seamless transitions.'
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cinematic Hero Section</title>
    <style>
        /* Import Google Fonts for a cinematic look */
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Roboto:wght@300;400;700&display=swap');
        
        /* Global Reset and Overflow Fix */
        body { 
            margin: 0; 
            background-color: #000; 
            font-family: 'Roboto', sans-serif; 
            color: #fff; 
            /* Hides horizontal scroll as requested */
            overflow-x: hidden; 
        }

        .hero-container { 
            width: 100%; 
            /* Set height to viewport height */
            height: 100vh;
            position: relative; 
            overflow: hidden;
            display: flex;
            align-items: center;
            padding: 0 8%; 
            box-sizing: border-box;
        }

        /* Full-screen background image container */
        .main-image-container { 
            position: absolute; 
            top: 0; 
            left: 0; 
            width: 100%; 
            height: 100%; 
        }

        .main-image { 
            position: absolute; 
            top: 0; 
            left: 0; 
            width: 100%; 
            height: 100%; 
            object-fit: cover; 
            opacity: 0; 
            transition: opacity 2s cubic-bezier(0.4, 0, 0.2, 1); 
            transform-origin: center center; 
            will-change: transform, opacity;
        }

        .main-image.active { 
            opacity: 1; 
            /* Ken Burns Effect for subtle movement */
            animation: kenBurns 15s infinite alternate ease-in-out; 
        }

        @keyframes kenBurns { 
            0% { transform: scale(1.05) translate(0, 0); } 
            100% { transform: scale(1.15) translate(-3%, 3%); } 
        }
        
        /* Dark Gradient Overlay for Text Contrast (Crucial for readability) */
        .hero-container::after { 
            content: ''; 
            position: absolute; 
            top: 0; 
            left: 0; 
            width: 100%; 
            height: 100%; 
            /* Strong gradient to the left where the text is */
            background: linear-gradient(to right, rgba(0,0,0,0.9) 15%, rgba(0,0,0,0.4) 50%, rgba(0,0,0,0.1) 80%); 
            z-index: 1; 
        }
        
        /* Sidebar Navigation Strip */
        .film-strip { 
            position: absolute; 
            top: 50%; 
            right: 4%; /* Move slightly left */
            transform: translateY(-50%); 
            width: 80px; /* Slimmer look */
            height: 60vh; 
            overflow: hidden; 
            z-index: 2; 
            border-left: 1px solid rgba(255, 255, 255, 0.1);
        }

        .thumbnail-track { 
            position: absolute; 
            top: 0; 
            left: 0; 
            width: 100%; 
            transition: transform 0.8s cubic-bezier(0.23, 1, 0.32, 1); /* Smoother transition */
        }

        .thumbnail-img { 
            width: 100%; 
            height: 10vh; /* Responsive height */
            object-fit: cover; 
            margin-bottom: 12px; 
            border-radius: 4px; 
            border: 3px solid transparent; 
            opacity: 0.4; 
            transition: opacity 0.5s, border-color 0.5s, transform 0.3s; 
            cursor: pointer;
        }

        .thumbnail-img.current { 
            opacity: 1; 
            border-color: #fff; 
            transform: scale(1.05);
        }

        /* Text Content Area */
        .hero-text-wrapper {
            position: relative;
            z-index: 2;
            max-width: 45%; 
            /* Ensure height is set to handle absolute positioning of children */
            height: auto; 
            min-height: 250px; 
            text-align: left;
        }

        .hero-content {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            opacity: 0;
            /* Initial state for slide-up effect */
            transform: translateY(20px); 
            transition: opacity 1.2s ease-out, transform 1.2s ease-out;
            /* Added for consistent display of text */
            visibility: hidden; 
        }
        
        .hero-content.active { 
            opacity: 1; 
            transform: translateY(0);
            visibility: visible;
            position: static; /* Takes up space when active */
        }

        /* Headline Styling */
        .hero-content h1 { 
            font-family: 'Playfair Display', serif; 
            /* Fluid typography: scales from 2.5rem to 4.5rem */
            font-size: clamp(2.5rem, 6vw, 4.5rem); 
            margin: 0 0 1rem 0; 
            text-shadow: 0 4px 10px rgba(0,0,0,0.8); 
            line-height: 1.1; 
            font-weight: 700;
        }

        /* Description Styling */
        .hero-content p { 
            /* Fluid typography: scales from 1rem to 1.25rem */
            font-size: clamp(1rem, 1.8vw, 1.25rem);
            font-weight: 300; 
            margin: 0;
            line-height: 1.6; 
            max-width: 600px;
            text-shadow: 0 2px 6px rgba(0,0,0,0.5);
            color: rgba(255, 255, 255, 0.9);
            /* Ensure description text does not overflow horizontally */
            word-wrap: break-word;
            overflow-wrap: break-word;
        }

        /* --- Fully Responsive Styles --- */

        /* Tablets and Large Phones */
        @media (max-width: 992px) {
            .film-strip { 
                /* Hide sidebar on smaller devices to save space */
                display: none; 
            }
            .hero-text-wrapper { 
                max-width: 80%; 
            }
            /* Make gradient stronger for better readability on mobile */
            .hero-container::after {
                background: linear-gradient(to top, rgba(0,0,0,0.85) 5%, rgba(0,0,0,0.3) 50%, rgba(0,0,0,0.0) 100%);
            }
            .hero-container {
                /* Change layout to bottom-aligned text */
                align-items: flex-end; 
                padding: 0 5% 10vh 5%; /* Padding at the bottom for comfortable text placement */
            }
            .hero-content {
                /* Reset content position for bottom alignment */
                position: relative;
                top: auto;
                left: auto;
            }
             .hero-content.active { 
                position: relative; 
            }
            .hero-content h1 {
                font-size: clamp(2rem, 8vw, 3.5rem); 
            }
        }

        /* Small Phones */
        @media (max-width: 576px) {
            .hero-text-wrapper { max-width: 100%; }
            .hero-container { 
                padding: 0 4% 8vh 4%; 
            }
            .hero-content p { 
                font-size: clamp(0.9rem, 4vw, 1rem); 
            }
        }
    </style>
</head>
<body>
    <div class="hero-container">
        <div class="main-image-container">
            <?php foreach ($slides as $index => $slide): ?>
                <img 
                    src="<?php echo htmlspecialchars($slide['image_path']); ?>" 
                    class="main-image<?php if ($index === 0) echo ' active'; ?>" 
                    alt="<?php echo htmlspecialchars($slide['headline']); ?>"
                    onerror="this.src='https://placehold.co/1920x1080/1a1a1a/ffffff?text=Image+Load+Error'"
                    data-index="<?php echo $index; ?>"
                >
            <?php endforeach; ?>
        </div>
        
        <!-- Film Strip Navigation (Hidden on mobile via CSS) -->
        <div class="film-strip">
            <div class="thumbnail-track">
                <?php foreach ($slides as $index => $slide): ?>
                    <img 
                        src="<?php echo htmlspecialchars($slide['image_path']); ?>" 
                        class="thumbnail-img<?php if ($index === 0) echo ' current'; ?>" 
                        alt="Thumbnail for <?php echo htmlspecialchars($slide['headline']); ?>"
                        data-index="<?php echo $index; ?>"
                        onerror="this.src='https://placehold.co/80x120/1a1a1a/ffffff?text=Thumb'"
                    >
                <?php endforeach; ?>
            </div>
        </div>

        <div class="hero-text-wrapper">
            <?php foreach ($slides as $index => $slide): ?>
                <div class="hero-content<?php if ($index === 0) echo ' active'; ?>" data-index="<?php echo $index; ?>">
                    <h1><?php echo htmlspecialchars($slide['headline']); ?></h1>
                    <p><?php echo htmlspecialchars($slide['description']); ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const mainImages = document.querySelectorAll('.main-image');
            const heroContents = document.querySelectorAll('.hero-content');
            const thumbnails = document.querySelectorAll('.thumbnail-img');
            const thumbnailTrack = document.querySelector('.thumbnail-track');
            const filmStrip = document.querySelector('.film-strip');
            const totalSlides = mainImages.length;
            
            if (totalSlides <= 1) { 
                if(filmStrip) filmStrip.style.display = 'none';
                return;
            }

            let currentIndex = 0;
            let intervalId;

            // Function to manage the visibility and state of content
            function showContent(index) {
                // Ensure index wraps around if necessary
                index = (index + totalSlides) % totalSlides; 
                currentIndex = index;

                mainImages.forEach((img, i) => img.classList.toggle('active', i === index));
                heroContents.forEach((content, i) => content.classList.toggle('active', i === index));

                // Only manage thumbnails if they are visible (i.e., not on mobile)
                if (thumbnails.length > 0 && filmStrip && getComputedStyle(filmStrip).display !== 'none') {
                    thumbnails.forEach((thumb, i) => thumb.classList.toggle('current', i === index));
                    
                    // Calculate offset to center the active thumbnail
                    const thumbnailHeight = thumbnails[0].offsetHeight + 12; // Image height + margin
                    const filmStripHeight = filmStrip.offsetHeight;
                    
                    // Adjust center point based on current index
                    const offset = (filmStripHeight / 2) - (thumbnailHeight / 2) - (index * thumbnailHeight);
                    thumbnailTrack.style.transform = `translateY(${offset}px)`;
                }
            }
            
            // Function to advance to the next slide
            function nextContent() {
                showContent(currentIndex + 1);
            }

            // Function to reset and start the interval timer
            function startInterval() {
                clearInterval(intervalId);
                intervalId = setInterval(nextContent, 7000); // Change slide every 7 seconds
            }

            // Add click listeners to thumbnails for manual navigation
            thumbnails.forEach(thumb => {
                thumb.addEventListener('click', function() {
                    const index = parseInt(this.getAttribute('data-index'));
                    showContent(index);
                    startInterval(); // Reset timer after manual interaction
                });
            });

            // Initial setup and start timer
            showContent(0);
            startInterval();
        });
    </script>
</body>
</html>