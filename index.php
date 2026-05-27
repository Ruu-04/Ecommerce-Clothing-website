
<?php
ob_start(); // Start output buffering to prevent header issues

$active = "Home";
include("db.php");
include("functions.php");
include("header.php");
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Check and initialize session after output buffering
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['customer_email'])) {
    $_SESSION['customer_email'] = 'unset';
}
?>

<style>
/* ELIMINATE ALL WHITE SPACE - GLOBAL RESET */
body, html {
    margin: 0 !important;
    padding: 0 !important;
    overflow-x: hidden !important;
}
.container-fluid {
    padding: 0 !important;
    margin: 0 !important;
}
section {
    margin: 0 !important;
    border: none !important;
}
/* FORCE COMPACT LAYOUT - INLINE STYLES TO OVERRIDE EVERYTHING */
.hero-section {
    height: 400px !important;
    max-height: 400px !important;
    margin: 0 !important;
    padding: 0 !important;
    overflow: hidden !important;
}
.single-hero-items {
    height: 400px !important;
    max-height: 400px !important;
    background-position: center center !important;
    background-size: cover !important;
    background-repeat: no-repeat !important;
    position: relative !important;
    margin: 0 !important;
    padding: 0 !important;
    display: flex !important;
    align-items: center !important;
}
.single-hero-items .container {
    position: relative !important;
    z-index: 2 !important;
    width: 100% !important;
}
.hero-items {
    margin: 0 !important;
    padding: 0 !important;
}
.hero-items .owl-stage-outer,
.hero-items .owl-stage,
.hero-items .owl-item {
    height: 400px !important;
    margin: 0 !important;
    padding: 0 !important;
}
.hero-text h1 {
    font-size: 28px !important;
    margin-bottom: 15px !important;
}
.hero-text p {
    font-size: 16px !important;
    margin-bottom: 20px !important;
}
.off-card {
    padding: 20px !important;
    right: 40px !important;
}
.festival-section {
    padding: 25px 0 !important;
    margin: 0 !important;
    border-top: none !important;
}
.festival-card {
    height: 160px !important;
    padding: 8px !important;
    margin: 8px !important;
    border-radius: 15px !important;
    overflow: hidden !important;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1) !important;
    transition: transform 0.3s ease !important;
}
.festival-card:hover {
    transform: translateY(-3px) !important;
}
.festival-card img {
    height: 140px !important;
    width: 100% !important;
    object-fit: cover !important;
    object-position: center !important;
    border-radius: 10px !important;
    transition: transform 0.3s ease !important;
}
.festival-card:hover img {
    transform: scale(1.05) !important;
}
.uniform-section {
    padding: 30px 0 !important;
    margin: 0 !important;
    border-top: none !important;
    background: #2E7D32 !important;
}
.uniform-grid {
    display: flex !important;
    justify-content: space-evenly !important;
    align-items: center !important;
    flex-wrap: nowrap !important;
    gap: 10px !important;
    padding: 0 15px !important;
    width: 100% !important;
}
.uniform-card {
    height: 350px !important;
    width: calc(25% - 15px) !important;
    max-width: 280px !important;
    min-width: 220px !important;
    border-radius: 15px !important;
    overflow: hidden !important;
    box-shadow: 0 8px 20px rgba(0,0,0,0.15) !important;
    transition: transform 0.3s ease !important;
    background: white !important;
    flex: 1 1 auto !important;
    margin: 0 !important;
}
.uniform-card:hover {
    transform: translateY(-8px) !important;
}
.card-image {
    height: 260px !important;
    overflow: hidden !important;
    position: relative !important;
    border-radius: 15px 15px 0 0 !important;
}
.card-image img {
    width: 100% !important;
    height: 100% !important;
    object-fit: contain !important;
    object-position: center !important;
    transition: transform 0.3s ease !important;
    background: white !important;
}
.card-image:hover img {
    transform: scale(1.02) !important;
}
.card-content {
    height: 90px !important;
    padding: 15px !important;
    background: white !important;
    display: flex !important;
    flex-direction: column !important;
    justify-content: center !important;
    text-align: center !important;
}
.card-content h5 {
    font-size: 18px !important;
    margin: 0 0 5px 0 !important;
    font-weight: 600 !important;
    color: #333 !important;
}
.card-content p {
    font-size: 14px !important;
    color: #666 !important;
    margin: 0 !important;
}
.navratri-section {
    padding: 0 !important;
    margin: 0 !important;
    border-top: none !important;
    background: linear-gradient(135deg, #f4e4a6 0%, #f7e98e 100%) !important;
}
.navratri-grid {
    display: flex !important;
    overflow-x: auto !important;
    gap: 15px !important;
    scroll-behavior: smooth !important;
    padding: 40px 20px !important;
}
.navratri-card {
    min-width: 200px !important;
    height: 280px !important;
    flex-shrink: 0 !important;
    border-radius: 15px !important;
    overflow: hidden !important;
    box-shadow: 0 6px 20px rgba(0,0,0,0.15) !important;
    transition: transform 0.3s ease !important;
    background: white !important;
    margin: 0 10px !important;
    position: relative !important;
}
.navratri-card:hover {
    transform: translateY(-8px) !important;
}
.navratri-card .card-image {
    height: 280px !important;
    overflow: hidden !important;
    position: relative !important;
}
.navratri-card .card-image img {
    width: 100% !important;
    height: 100% !important;
    object-fit: cover !important;
    object-position: center !important;
    transition: transform 0.3s ease !important;
}
.navratri-card .card-image:hover img {
    transform: scale(1.05) !important;
}
.navratri-card .color-label {
    position: absolute !important;
    top: 10px !important;
    left: 10px !important;
    padding: 6px 12px !important;
    border-radius: 4px !important;
    font-size: 12px !important;
    font-weight: 600 !important;
    color: white !important;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.5) !important;
    z-index: 2 !important;
    text-transform: lowercase !important;
    line-height: 1.2 !important;
}
.section-title {
    font-size: 28px !important;
    margin-bottom: 20px !important;
    color: white !important;
    text-align: center !important;
    font-weight: 700 !important;
    text-transform: uppercase !important;
    letter-spacing: 2px !important;
}
.navratri-section .section-title {
    font-size: 36px !important;
}
/* Hide navigation dots */
.owl-dots {
    display: none !important;
}
/* Add responsive improvements */
@media (max-width: 768px) {
    .single-hero-items {
        height: 300px !important;
    }
    .hero-text h1 {
        font-size: 24px !important;
    }
    .hero-text p {
        font-size: 14px !important;
    }
    .uniform-card {
        height: 320px !important;
        width: 300px !important;
        margin: 10px auto !important;
    }
    .card-image {
        height: 240px !important;
    }
    .uniform-grid {
        flex-direction: column !important;
        align-items: center !important;
    }
    .navratri-card {
        height: 200px !important;
    }
    .navratri-card .card-image {
        height: 140px !important;
    }
    .festival-card {
        height: 160px !important;
    }
    .festival-card img {
        height: 100px !important;
    }
}
@media (max-width: 1200px) {
    .uniform-card {
        width: calc(25% - 10px) !important;
        min-width: 200px !important;
        max-width: 250px !important;
    }
    .uniform-grid {
        gap: 8px !important;
        padding: 0 10px !important;
    }
}
@media (max-width: 768px) {
    .uniform-grid {
        flex-wrap: wrap !important;
        justify-content: center !important;
        gap: 15px !important;
    }
    .uniform-card {
        width: calc(50% - 15px) !important;
        height: 320px !important;
        min-width: 150px !important;
        max-width: 200px !important;
        margin: 10px 0 !important;
    }
    .card-image {
        height: 200px !important;
    }
}
/* Ensure smooth transitions for all hover effects */
.card-link {
    text-decoration: none !important;
    color: inherit !important;
    display: block !important;
}
.card-link:hover {
    text-decoration: none !important;
    color: inherit !important;
}
/* Offer badge styling */
.offer-badge {
    position: absolute !important;
    top: 10px !important;
    right: 10px !important;
    background: #fe4231 !important;
    color: white !important;
    padding: 5px 10px !important;
    border-radius: 15px !important;
    font-size: 12px !important;
    font-weight: 600 !important;
    z-index: 2 !important;
}
.navratri-nav {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    background: rgba(0,0,0,0.5);
    color: white;
    border: none;
    padding: 10px 15px;
    cursor: pointer;
    font-size: 18px;
    border-radius: 50%;
}
.navratri-nav:hover {
    background: rgba(0,0,0,0.8);
}
.navratri-prev {
    left: 10px;
}
.navratri-next {
    right: 10px;
}
</style>

<section class="hero-section">
    <div class="hero-items owl-carousel">
        <!-- Trending Saree Slide -->
        <div class='single-hero-items set-bg' data-setbg='img1/trendingsaree.jpg'>
            <div class='container'>
                <div class='row'>
                    <div class='col-lg-6'>
                        <div class='hero-text'>
                            <h1>Premium Saree Collection</h1>
                            <p>Discover our trending saree collection with traditional elegance and modern style</p>
                            <a href='shop.php?category=Sarees' class='primary-btn'>Shop Sarees</a>
                        </div>
                    </div>
                </div>
                <div class='off-card'>
                    <h2>Up to <span>70%</span></h2>
                    <p>OFF</p>
                </div>  
            </div>
        </div>
        
        <!-- Classic Denim Slide -->
        <div class='single-hero-items set-bg' data-setbg='img1/classicdenim.png'>
            <div class='container'>
                <div class='row'>
                    <div class='col-lg-6'>
                        <div class='hero-text'>
                            <h1 style='color: white;'>Classic Denim Collection</h1>
                            <p style='color: white;'>Timeless denim pieces for the modern woman</p>
                            <a href='shop.php?category=Casual' class='primary-btn'>Shop Denim</a>
                        </div>
                    </div>
                </div>
                <div class='off-card'>
                    <h2>Under <span>₹899</span></h2>
                </div>
            </div>
        </div>
        
        <!-- Ethics Elegance Slide -->
        <div class='single-hero-items set-bg' data-setbg='img1/ethicseligance.jpg'>
            <div class='container'>
                <div class='row'>
                    <div class='col-lg-6'>
                        <div class='hero-text'>
                            <h1>Ethical Elegance</h1>
                            <p>Sustainable fashion with timeless elegance and ethical production</p>
                            <a href='shop.php?category=Blouses' class='primary-btn'>Shop Elegance</a>
                        </div>
                    </div>
                </div>
                <div class='off-card'>
                    <h2>Min <span>60%</span></h2>
                    <p>OFF</p>
                </div>
            </div>
        </div>
        
        <!-- Kurta Sets Slide -->
        <div class='single-hero-items set-bg' data-setbg='img1/kurtaset.jpg'>
            <div class='container'>
                <div class='row'>
                    <div class='col-lg-6'>
                        <div class='hero-text'>
                            <h1 style='color: white;'>Designer Kurta Sets</h1>
                            <p style='color: white;'>Elegant kurta sets for every occasion</p>
                            <a href='shop.php?category=Kurtas' class='primary-btn'>Shop Kurtas</a>
                        </div>
                    </div>
                </div>
                <div class='off-card'>
                    <h2>Min <span>75%</span></h2>
                    <p>OFF</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Festival Categories Section Begin -->
<div class="festival-section" style="background: linear-gradient(135deg, #8B2C8C, #E91E63); padding: 40px 0;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-2">
                <div class="festival-title" style="color: #fff; text-align: center; padding: 20px;">
                    <img src="img1/celebratefestival.gif" alt="Celebrate Festivals" style="width: 100%; max-width: 180px; height: auto; border-radius: 10px;">
                </div>
            </div>
            <div class="col-lg-10">
                <div class="row festival-categories">
                    <div class="col-lg-2">
                        <a href='shop.php?category=Durga%20Puja' class="festival-item">
                            <div class="festival-card" style="text-align: center; background: #fff; border-radius: 15px; padding: 8px; margin: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
                                <img src="img1/durgapuja.png" alt="Durga Puja" style="width: 100%; height: 140px; object-fit: cover; border-radius: 10px;">
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-2">
                        <a href='shop.php?category=Karwa%20Chauth' class="festival-item">
                            <div class="festival-card" style="text-align: center; background: #fff; border-radius: 15px; padding: 8px; margin: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
                                <img src="img1/karwachauth.png" alt="Karwa Chauth" style="width: 100%; height: 140px; object-fit: cover; border-radius: 10px;">
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-2">
                        <a href='shop.php?category=Dussehra' class="festival-item">
                            <div class="festival-card" style="text-align: center; background: #fff; border-radius: 15px; padding: 8px; margin: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
                                <img src="img1/duhehra.png" alt="Dussehra" style="width: 100%; height: 140px; object-fit: cover; border-radius: 10px;">
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-2">
                        <a href='shop.php?category=Diwali' class="festival-item">
                            <div class="festival-card" style="text-align: center; background: #fff; border-radius: 15px; padding: 8px; margin: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
                                <img src="img1/diwali.png" alt="Diwali" style="width: 100%; height: 140px; object-fit: cover; border-radius: 10px;">
                            </div>
                        </a>
                    </div>
                    <div class="col-lg-2">
                        <a href='shop.php?category=Chhath%20Puja' class="festival-item">
                            <div class="festival-card" style="text-align: center; background: #fff; border-radius: 15px; padding: 8px; margin: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
                                <img src="img1/chathpuja.png" alt="Chhath Puja" style="width: 100%; height: 140px; object-fit: cover; border-radius: 10px;">
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Product Categories Section Begin -->
<section class="uniform-section product-categories-section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Shop by Category</h2>
        </div>
        <div class="uniform-grid">
            <div class="uniform-card">
                <a href='shop.php?category=Lehengas' class="card-link">
                    <div class="card-image">
                        <img src="img1/lehengas.png" alt="Lehengas">
                        <div class="offer-badge">Min. 60% Off</div>
                    </div>
                    <div class="card-content">
                        <h5>Designer Lehengas</h5>
                        <p>Wedding Collection</p>
                    </div>
                </a>
            </div>
            <div class="uniform-card">
                <a href='shop.php?category=Tops' class="card-link">
                    <div class="card-image">
                        <img src="img1/treandyshop.png" alt="Trendy tops">
                        <div class="offer-badge">Under ₹499</div>
                    </div>
                    <div class="card-content">
                        <h5>Trendy Tops</h5>
                        <p>Casual Wear</p>
                    </div>
                </a>
            </div>
            <div class="uniform-card">
                <a href='shop.php?category=Co-ord%20Sets' class="card-link">
                    <div class="card-image">
                        <img src="img1/coordsets.png" alt="Co-ord Sets">
                        <div class="offer-badge">Min. 60% Off</div>
                    </div>
                    <div class="card-content">
                        <h5>Co-ord Sets</h5>
                        <p>Matching Outfits</p>
                    </div>
                </a>
            </div>
            <div class="uniform-card">
                <a href='shop.php?category=Sleepwear' class="card-link">
                    <div class="card-image">
                        <img src="img1/dreamysleepware.png" alt="Sleepwear">
                        <div class="offer-badge">Under ₹799</div>
                    </div>
                    <div class="card-content">
                        <h5>Dreamy Sleepwear</h5>
                        <p>Comfort Collection</p>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>



<!-- Nine Hues of Navratri Section Begin -->
<section class="uniform-section navratri-section" style="position: relative;">
    <div style="width: 100vw; margin-left: calc(-50vw + 50%); position: relative;">
        <div class="section-header">
            <div style="width: 100%; margin: 0; padding: 0;">
                <img src="img1/ninehead.png" alt="Nine Hues of Navratri" style="width: 100%; height: auto; display: block; margin: 0; padding: 0;">
            </div>
        </div>
    </div>
    <div class="container">
        <button class="navratri-nav navratri-prev" onclick="scrollNavratri(-1)">❮</button>
        <button class="navratri-nav navratri-next" onclick="scrollNavratri(1)">❯</button>
        <div class="navratri-grid" id="navratriContainer">
            <div class="uniform-card navratri-card" onclick="filterByColor('White')" style="cursor: pointer;">
                <div class="card-image">
                    <img src="img1/nine1.png" alt="White Wonder">
                    <div class="card-overlay">
                        <h5>White Wonder</h5>
                        <p class="color-subtitle">Shop White Collection</p>
                    </div>
                </div>
            </div>
            <div class="uniform-card navratri-card" onclick="filterByColor('Red')" style="cursor: pointer;">
                <div class="card-image">
                    <img src="img1/nine2.png" alt="Raring Red">
                    <div class="card-overlay">
                        <h5>Raring Red</h5>
                        <p class="color-subtitle">Shop Red Collection</p>
                    </div>
                </div>
            </div>
            <div class="uniform-card navratri-card" onclick="filterByColor('Blue')" style="cursor: pointer;">
                <div class="card-image">
                    <img src="img1/nine3.png" alt="Cool Blue">
                    <div class="card-overlay">
                        <h5>Cool Blue</h5>
                        <p class="color-subtitle">Shop Blue Collection</p>
                    </div>
                </div>
            </div>
            <div class="uniform-card navratri-card" onclick="filterByColor('Yellow')" style="cursor: pointer;">
                <div class="card-image">
                    <img src="img1/nine4.png" alt="Sunny Yellow">
                    <div class="card-overlay">
                        <h5>Sunny Yellow</h5>
                        <p class="color-subtitle">Shop Yellow Collection</p>
                    </div>
                </div>
            </div>
            <div class="uniform-card navratri-card" onclick="filterByColor('Green')" style="cursor: pointer;">
                <div class="card-image">
                    <img src="img1/nine5.png" alt="Lush Green">
                    <div class="card-overlay">
                        <h5>Lush Green</h5>
                        <p class="color-subtitle">Shop Green Collection</p>
                    </div>
                </div>
            </div>
            <div class="uniform-card navratri-card" onclick="filterByColor('Grey')" style="cursor: pointer;">
                <div class="card-image">
                    <img src="img1/nine6.png" alt="Glistening Grey">
                    <div class="card-overlay">
                        <h5>Glistening Grey</h5>
                        <p class="color-subtitle">Shop Grey Collection</p>
                    </div>
                </div>
            </div>
            <div class="uniform-card navratri-card" onclick="filterByColor('Orange')" style="cursor: pointer;">
                <div class="card-image">
                    <img src="img1/nine7.png" alt="Vibrant Orange">
                    <div class="card-overlay">
                        <h5>Vibrant Orange</h5>
                        <p class="color-subtitle">Shop Orange Collection</p>
                    </div>
                </div>
            </div>
            <div class="uniform-card navratri-card" onclick="filterByColor('Purple')" style="cursor: pointer;">
                <div class="card-image">
                    <img src="img1/nine8.png" alt="Royal Purple">
                    <div class="card-overlay">
                        <h5>Royal Purple</h5>
                        <p class="color-subtitle">Shop Purple Collection</p>
                    </div>
                </div>
            </div>
            <div class="uniform-card navratri-card" onclick="filterByColor('Pink')" style="cursor: pointer;">
                <div class="card-image">
                    <img src="img1/nine9.png" alt="Radiant Pink">
                    <div class="card-overlay">
                        <h5>Radiant Pink</h5>
                        <p class="color-subtitle">Shop Pink Collection</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
function scrollNavratri(direction) {
    const container = document.getElementById('navratriContainer');
    const cardWidth = 120;
    const gap = 15;
    const cardsToScroll = 2; // Scroll 2 cards at a time for smoother navigation
    const scrollAmount = (cardWidth + gap) * cardsToScroll;
    
    container.scrollBy({
        left: direction * scrollAmount,
        behavior: 'smooth'
    });
    
    // Debug log to verify function is working
    console.log('Scrolling Nine Hues:', direction, 'Amount:', scrollAmount);
}

// Function to filter products by color
function filterByColor(color) {
    // Add loading animation
    const clickedCard = event.currentTarget;
    clickedCard.style.transform = 'scale(0.95)';
    clickedCard.style.transition = 'transform 0.2s ease';
    
    setTimeout(() => {
        clickedCard.style.transform = 'scale(1)';
    }, 200);
    
    // Redirect to shop page with color filter
    window.location.href = `shop.php?color=${encodeURIComponent(color)}&navratri=true`;
}
</script>
<!-- Footer -->

<?php
include('footer.php');

if (isset($_GET['stat'])) {
    echo "
        <script>
                bootbox.alert({
                    message: 'Welcome! You are logged in.',
                    backdrop: true
                });
        </script>";
}
?>

<script>
// Hide preloader after page loads
window.addEventListener('load', function() {
    const preloader = document.getElementById('preload');
    if (preloader) {
        preloader.style.display = 'none';
    }
});

// Timeout fallback to hide preloader
setTimeout(function() {
    const preloader = document.getElementById('preload');
    if (preloader) {
        preloader.style.display = 'none';
    }
}, 5000); // Hide after 5 seconds maximum
</script>

</body>

</html>