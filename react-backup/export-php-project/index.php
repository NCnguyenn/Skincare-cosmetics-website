<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GlowCare - Shop</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Inter:wght@400;600&display=swap" rel="stylesheet">
</head>
<body>
    <header class="header">
        <div class="container">
            <h1 class="logo">GlowCare</h1>
        </div>
    </header>

    <main class="main-content">
        <div class="container">
            <h2 class="section-title">Skin Essentials</h2>
            <!-- The product grid where JS will inject items -->
            <div id="productGrid" class="product-grid">
                <!-- Loading State indicator -->
                <div class="loading">Loading luxurious products...</div>
            </div>
        </div>
    </main>

    <!-- Client-side Logic -->
    <script src="main.js"></script>
</body>
</html>
