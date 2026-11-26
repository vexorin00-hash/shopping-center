<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Techva Navbar</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>
<body>
<nav class="navbar">
<h2 class="logo">Techva</h2>
<ul>
<li><a href="#">Home</a></li>
<li><a href="#">Services</a></li>
<li><a href="#">About</a></li>
<li><a href="#">Contact</a></li>
</ul>
<div class="profile">
<?php if (isset($_SESSION["username"])): ?>
<a href="logout.php" aria-label="Log out">
<i class="fa-solid fa-right-from-bracket"></i>
<span>Logout</span>
</a>
<?php else: ?>
<a href="login.php">
<i class="fa-solid fa-user"></i>
<span>Login</span>
</a>
<a href="register.php">
<i class="fa-solid fa-user-plus"></i>
<span>Register</span>
</a>
<?php endif; ?>
</div>
</nav>
  

<div class="search-section">
    <h2>Find Your Perfect Product</h2>
    <p>Search your favourite products at Techva</p>

    <div class="search-box">
        <i class="fa-solid fa-magnifying-glass"></i>

        <input type="text" id="search"
        placeholder="What are you looking for?">

        <button onclick="searchProduct()">
            Search <i class="fa-solid fa-arrow-right"></i>
        </button>
    </div>
</div>



  
<section class="category-section">

    <div class="category-heading">
        <h2>Explore Our Categories</h2>
        <p>Discover products you love at Techva</p>
    </div>

    <div class="marquee-container">

        <div class="category-track">

            <!-- FIRST SET -->
            <div class="category-group">

                <div class="product-card">
                    <div class="product-image">
                        <!-- Add your product image here -->
                    </div>
                    <h3>Electronics</h3>
                    <p class="product-date">Date: 20 Nov 2026</p>
                    <div class="product-info">
                        <span>⭐ 4.8 Rating</span>
                        <button class="fav-btn" onclick="toggleFavorite(this)">
                            <i class="fa-regular fa-heart"></i>
                        </button>
                        <button class="save-btn" onclick="toggleSave(this)">
                            <i class="fa-regular fa-bookmark"></i> Save
                        </button>
                    </div>
                </div>

                <div class="product-card">
                    <div class="product-image">
                        <!-- Add your product image here -->
                    </div>
                    <h3>Fashion</h3>
                    <p class="product-date">Date: 20 Nov 2026</p>
                    <div class="product-info">
                        <span>⭐ 4.5 Rating</span>
                        <button class="fav-btn" onclick="toggleFavorite(this)">
                            <i class="fa-regular fa-heart"></i>
                        </button>
                        <button class="save-btn" onclick="toggleSave(this)">
                            <i class="fa-regular fa-bookmark"></i> Save
                        </button>
                    </div>
                </div>

                <div class="product-card">
                    <div class="product-image">
                        <!-- Add your product image here -->
                    </div>
                    <h3>Shoes</h3>
                    <p class="product-date">Date: 20 Nov 2026</p>
                    <div class="product-info">
                        <span>⭐ 4.7 Rating</span>
                        <button class="fav-btn" onclick="toggleFavorite(this)">
                            <i class="fa-regular fa-heart"></i>
                        </button>
                        <button class="save-btn" onclick="toggleSave(this)">
                            <i class="fa-regular fa-bookmark"></i> Save
                        </button>
                    </div>
                </div>

                <div class="product-card">
                    <div class="product-image">
                        <!-- Add your product image here -->
                    </div>
                    <h3>Accessories</h3>
                    <p class="product-date">Date: 20 Nov 2026</p>
                    <div class="product-info">
                        <span>⭐ 4.9 Rating</span>
                        <button class="fav-btn" onclick="toggleFavorite(this)">
                            <i class="fa-regular fa-heart"></i>
                        </button>
                        <button class="save-btn" onclick="toggleSave(this)">
                            <i class="fa-regular fa-bookmark"></i> Save
                        </button>
                    </div>
                </div>

            </div>

            <!-- DUPLICATE SET FOR CONTINUOUS MARQUEE -->
            <div class="category-group" aria-hidden="true">

                <div class="product-card">
                    <div class="product-image"></div>
                    <h3>Electronics</h3>
                    <p class="product-date">Date: 20 Nov 2026</p>
                    <div class="product-info">
                        <span>⭐ 4.8 Rating</span>
                        <button class="fav-btn" onclick="toggleFavorite(this)">
                            <i class="fa-regular fa-heart"></i>
                        </button>
                        <button class="save-btn" onclick="toggleSave(this)">
                            <i class="fa-regular fa-bookmark"></i> Save
                        </button>
                    </div>
                </div>

                <div class="product-card">
                    <div class="product-image"></div>
                    <h3>Fashion</h3>
                    <p class="product-date">Date: 20 Nov 2026</p>
                    <div class="product-info">
                        <span>⭐ 4.5 Rating</span>
                        <button class="fav-btn" onclick="toggleFavorite(this)">
                            <i class="fa-regular fa-heart"></i>
                        </button>
                        <button class="save-btn" onclick="toggleSave(this)">
                            <i class="fa-regular fa-bookmark"></i> Save
                        </button>
                    </div>
                </div>

                <div class="product-card">
                    <div class="product-image"></div>
                    <h3>Shoes</h3>
                    <p class="product-date">Date: 20 Nov 2026</p>
                    <div class="product-info">
                        <span>⭐ 4.7 Rating</span>
                        <button class="fav-btn" onclick="toggleFavorite(this)">
                            <i class="fa-regular fa-heart"></i>
                        </button>
                        <button class="save-btn" onclick="toggleSave(this)">
                            <i class="fa-regular fa-bookmark"></i> Save
                        </button>
                    </div>
                </div>

                <div class="product-card">
                    <div class="product-image"></div>
                    <h3>Accessories</h3>
                    <p class="product-date">Date: 20 Nov 2026</p>
                    <div class="product-info">
                        <span>⭐ 4.9 Rating</span>
                        <button class="fav-btn" onclick="toggleFavorite(this)">
                            <i class="fa-regular fa-heart"></i>
                        </button>
                        <button class="save-btn" onclick="toggleSave(this)">
                            <i class="fa-regular fa-bookmark"></i> Save
                        </button>
                    </div>
                </div>

            </div>

        </div>
    </div>
</section>



  
<section class="static-products">
    <h2>All Products</h2>

    <div class="static-product-grid">

        <!-- Product 1 -->
        <div class="product-card">
            <div class="product-image">
                <img src="images/phone.jpg" alt="Phone">
            </div>
            <h3>Smart Phone</h3>
            <p>📅 20 November 2026</p>
            <div class="product-info">
                <span>⭐ 4.8 Rating</span>
                <button class="fav-btn" onclick="toggleFavorite(this)">
                    <i class="fa-regular fa-heart"></i>
                </button>
                <button class="save-btn" onclick="toggleSave(this)">
                    <i class="fa-regular fa-bookmark"></i> Save
                </button>
            </div>
        </div>

        <!-- Product 2 -->
        <div class="product-card">
            <div class="product-image">
                <img src="images/laptop.jpg" alt="Laptop">
            </div>
            <h3>Laptop</h3>
            <p>📅 20 November 2026</p>
            <div class="product-info">
                <span>⭐ 4.9 Rating</span>
                <button class="fav-btn" onclick="toggleFavorite(this)">
                    <i class="fa-regular fa-heart"></i>
                </button>
                <button class="save-btn" onclick="toggleSave(this)">
                    <i class="fa-regular fa-bookmark"></i> Save
                </button>
            </div>
        </div>

        <!-- Product 3 -->
        <div class="product-card">
            <div class="product-image">
                <img src="images/watch.jpg" alt="Watch">
            </div>
            <h3>Smart Watch</h3>
            <p>📅 20 November 2026</p>
            <div class="product-info">
                <span>⭐ 4.7 Rating</span>
                <button class="fav-btn" onclick="toggleFavorite(this)">
                    <i class="fa-regular fa-heart"></i>
                </button>
                <button class="save-btn" onclick="toggleSave(this)">
                    <i class="fa-regular fa-bookmark"></i> Save
                </button>
            </div>
        </div>

        <!-- Product 4 -->
        <div class="product-card">
            <div class="product-image">
                <img src="images/headphone.jpg" alt="Headphone">
            </div>
            <h3>Headphone</h3>
            <p>📅 20 November 2026</p>
            <div class="product-info">
                <span>⭐ 4.8 Rating</span>
                <button class="fav-btn" onclick="toggleFavorite(this)">
                    <i class="fa-regular fa-heart"></i>
                </button>
                <button class="save-btn" onclick="toggleSave(this)">
                    <i class="fa-regular fa-bookmark"></i> Save
                </button>
            </div>
        </div>

    </div>
</section>

<footer class="techva-footer">

    <div class="footer-container">

        <div class="footer-about">
            <h2>Techva<span>.</span></h2>
            <p>
                Technology makes life better.
                Discover quality products and explore
                the world of technology with Techva.
            </p>

            <div class="footer-social">
                <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="#"><i class="fa-brands fa-instagram"></i></a>
                <a href="#"><i class="fa-brands fa-youtube"></i></a>
                <a href="#"><i class="fa-brands fa-x-twitter"></i></a>
            </div>
        </div>

        <div class="footer-links">
            <h3>Quick Links</h3>
            <a href="#">Home</a>
            <a href="#">Services</a>
            <a href="#">Products</a>
            <a href="#">About Us</a>
            <a href="#">Contact</a>
        </div>

        <div class="footer-links">
            <h3>Customer Support</h3>
            <a href="#">Help Center</a>
            <a href="#">FAQs</a>
            <a href="#">Privacy Policy</a>
            <a href="#">Terms & Conditions</a>
            <a href="#">Support</a>
        </div>

        <div class="footer-contact">
            <h3>Contact Us</h3>
            <p><i class="fa-solid fa-envelope"></i>
                support@techva.com</p>
            <p><i class="fa-solid fa-phone"></i>
                +977 9800000000</p>
            <p><i class="fa-solid fa-location-dot"></i>
                Nepal</p>
        </div>

    </div>

    <div class="footer-bottom">
        <p>© 2026 Techva. All Rights Reserved.</p>
        <p>Designed with <span>♥️</span> by Techva</p>
    </div>

</footer>

</body>
</html>
