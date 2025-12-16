<?php
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- This makes the layout responsive sa ibang mobile devices -->
    <title>Cashier Dashboard - Espresso Hub</title>

    <!-- Font Links -->
    <!-- These links load custom Google Fonts used in the design -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS Link -->
    <!-- This loads Bootstrap for layout, buttons, and utilities -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" xintegrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    
    <style>
        /* This container holds the full-screen background video */
        .video-background {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 1;
        }

        /* This makes the video cover the entire screen */
        .video-background video {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* This dark overlay improves text readability */
        .dark-overlay {
            background-color: rgba(0, 0, 0, 0.6); 
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 2; 
        }
        
        body {
            /* This centers the main content vertically and horizontally */
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: transparent; 
            position: relative;
        }
        
        /* Central Content Styling */
        /* This styles the text content shown above the video */
        .main-content-wrapper {
            z-index: 3;
            color: white;
            text-shadow: 1px 1px 3px #000;
            width: 90%;
            max-width: 500px;
        }
        
        /* Circular Logo for Top Left */
        /* This styles the logo image as a circle */
        .circular-logo-sm {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #6f4e37;
            position: absolute;
            z-index: 4;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.4);
        }

        /* This controls the size and shape of the main buttons */
        .btnsize {
            padding: 10px 0;
            font-size: 1.0rem;
            width: 50%;
            border-radius: 12px;
        }

        /* This applies the Playfair font to selected text */
        .playfair {
            font-family: "Playfair Display", serif !important;
        }
    </style>
</head>
<body class="montserrat">
    
    <!-- BG video container -->
    <div class="video-background">
        <video autoplay loop muted playsinline>
            <!-- This video plays silently in the background -->
            <source src="coffeebg.mp4" type="video/mp4">
        </video>
    </div>

    <!-- Dark Overlay for Readability -->
    <div class="dark-overlay"></div>

    <!-- Top Left Circular Logo -->
    <!-- This displays the Espresso Hub logo on the screen -->
    <img src="espressologo.jpg" class="circular-logo-sm top-0 start-0 m-4" alt="Espresso Hub Logo">
    
    <!-- Central Content Container -->
    <div class="text-center main-content-wrapper">
        <!-- This holds the main heading and buttons -->
        
        <h1 class="mb-5 playfair display-4">Ready to serve?</h1>
        <!-- This is the main greeting textt -->
        
        <!-- Use Bootstrap Grid for Spacing -->
        <div class="row g-4 justify-content-center">
            
            <!-- TAKE ORDER Button -->
            <!-- This button redirects the cashier to the POS page -->
            <div class="col-12">
                <a href="cashier_pos.php" class="btn btn-outline-light btnsize">
                    TAKE ORDER
                </a>
            </div>
            
            <!-- LOGOUT Button -->
            <!-- This button sends the user back to the start page -->
            <div class="col-12">
                <a href="startpage.html" class="btn btn-outline-danger btnsize">
                    LOGOUT
                </a>
            </div>
            
        </div>
        
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" xintegrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>
