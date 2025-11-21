<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Surgical Mart</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    
    <style>
        /* Keyframe animation for a subtle floating effect */
        @keyframes gentle-float {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-12px);
            }
        }

        /* Preloader container styles */
        #preloader {
            font-family: 'Poppins', sans-serif;
            /* Smooth transition for the fade-out effect */
            transition: opacity 0.6s ease-out, visibility 0.6s ease-out;
        }

        /* This class is added by JavaScript to hide the preloader */
        #preloader.hidden {
            opacity: 0;
            visibility: hidden;
        }

        /* Apply the animation to the icon */
        .animated-icon {
            animation: gentle-float 2.5s infinite ease-in-out;
        }
    </style>
</head>
<body>

    <div id="preloader" class="fixed inset-0 z-[100] flex flex-col items-center justify-center bg-white text-center p-4">
        
        <div class="mb-6">
            <i class="fa-solid fa-stethoscope animated-icon text-7xl" style="color: #115E59;"></i>
        </div>

        <h1 class="text-3xl md:text-4xl font-bold tracking-wide" style="color: #115E59;">
            Welcome to Surgical MART
        </h1>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const preloader = document.getElementById('preloader');

            // Set a timeout to hide the preloader after 1.6 seconds (1600 milliseconds)
            setTimeout(() => {
                preloader.classList.add('hidden');
            }, 1600);
        });
    </script>
    
</body>
</html>