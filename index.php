<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mens Fashion Store | Premium Men's Fashion</title>
    <meta name="description" content="Premium men's fashion clothing and accessories">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="stylesheet.css">
</head>

<body>
    <!-- Header Section -->
    <?php include 'header.php'; ?>

    <!-- Hero Section -->
    <section class="hero-section text-white text-center py-5">
        <div class="container py-5" data-aos="fade-up" data-aos-duration="1000">
            <h1 class="display-4 fw-bold mb-4">Elevate Your Style</h1>
            <p class="lead mb-5">Premium men's fashion that combines quality, comfort and sophistication</p>
            <div data-aos="fade-up" data-aos-delay="300">
                <a href="viewCatalog.php" class="btn btn-primary btn-lg px-4 me-2 btn-animate">Shop Now</a>
                <a href="about.php" class="btn btn-outline-light btn-lg px-4 btn-animate">Learn More</a>
            </div>
        </div>
    </section>

    <!-- Men's Dresses Section -->
     <section class="products-section py-4 bg-light">
        <div class="container">
            <h2 class="section-title text-center mb-5" data-aos="fade-up">Men's Dresses Collection</h2>
            <?php include 'products/mendress.php'; ?>
            <div class="text-center mt-4" data-aos="fade-up">
        <a href="viewCatalog.php" class="btn btn-outline-primary btn-animate">View All Men Dresses</a>
            </div>
        </div>
    </section>
    
    

    <!-- Men's Accessories Section -->
    <section class="products-section py-4 bg-light">
        <div class="container">
            <h2 class="section-title text-center mb-5" data-aos="fade-up">Men's Accessories</h2>
            <?php include 'products/Accessories.php'; ?>
        <div class="text-center mt-4" data-aos="fade-up">
        <a href="viewCatalog.php" class="btn btn-outline-primary btn-animate">View All Accessories </a>
            </div>
        </div>
    </section>
    

    <!-- Testimonials Section -->
    <section class="testimonials-section py-5">
        <div class="container">
            <h2 class="section-title text-center mb-5" data-aos="fade-up">What Our Customers Say</h2>
            
            <div class="row">
                <div class="col-lg-4 mb-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="testimonial-card p-4 h-100">
                        <div class="testimonial-rating mb-3">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <p class="testimonial-text mb-4">"The quality of the shirts I purchased exceeded my expectations. Perfect fit and comfortable fabric. Will definitely shop here again!"</p>
                        <div class="testimonial-author d-flex align-items-center">
                            <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="Michael Johnson" class="rounded-circle me-3" width="60">
                            <div>
                                <h5 class="mb-1">Michael Johnson</h5>
                                <p class="text-muted mb-0">Verified Buyer</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 mb-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="testimonial-card p-4 h-100">
                        <div class="testimonial-rating mb-3">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                        </div>
                        <p class="testimonial-text mb-4">"The leather wallet is absolutely stunning. The craftsmanship is top-notch and it's holding up beautifully after months of daily use."</p>
                        <div class="testimonial-author d-flex align-items-center">
                            <img src="https://randomuser.me/api/portraits/men/45.jpg" alt="David Wilson" class="rounded-circle me-3" width="60">
                            <div>
                                <h5 class="mb-1">David Wilson</h5>
                                <p class="text-muted mb-0">Regular Customer</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 mb-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="testimonial-card p-4 h-100">
                        <div class="testimonial-rating mb-3">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <p class="testimonial-text mb-4">"Fast shipping and excellent customer service. The bomber jacket fits perfectly and gets compliments everywhere I go. Highly recommended!"</p>
                        <div class="testimonial-author d-flex align-items-center">
                            <img src="https://randomuser.me/api/portraits/men/22.jpg" alt="Robert Chen" class="rounded-circle me-3" width="60">
                            <div>
                                <h5 class="mb-1">Robert Chen</h5>
                                <p class="text-muted mb-0">First-time Buyer</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer Section -->
    <?php include 'footer.php'; ?>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- AOS Animation JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <script>
        // Initialize AOS animation
        AOS.init({
            duration: 1000,
            once: true,
            easing: 'ease-in-out'
        });
    </script>
</body>
</html>