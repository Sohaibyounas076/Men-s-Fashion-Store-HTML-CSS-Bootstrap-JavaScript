<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | Mens Fashion Store</title>
    <meta name="description" content="Learn about Mens Fashion Store - our story, mission and commitment to premium men's fashion">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="styleSheet.css">
</head>

<body>
    <!-- Header Section (Same as Homepage) -->
   <?php include 'header.php'; ?>
   <!-- Hero Section -->
    <section class="hero-section text-white text-center py-5">
        <div class="container py-5" data-aos="fade-up" data-aos-duration="1000">
            <h1 class="display-4 fw-bold mb-4">About Us</h1>
            <p class="lead mb-5">Premium men's fashion that combines quality, comfort and sophistication</p>
            <div data-aos="fade-up" data-aos-delay="300">
                <a href="viewCatalog.php" class="btn btn-primary btn-lg px-4 me-2 btn-animate">Shop Now</a>
                <a href="Contact.php" class="btn btn-outline-light btn-lg px-4 btn-animate">Contact Us</a>
            </div>
        </div>
    </section>

    <!-- About Us Content Section -->
    <main class="about-section">
        <div class="container py-5">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title">Our Story</h2>
                    <p class="lead">Premium fashion for the modern gentleman</p>
                </div>
            </div>

            <!-- About Content with Image -->
            <div class="row align-items-center mb-5">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <div class="about-image-container">
                        <img src="https://images.unsplash.com/photo-1601924994987-69e26d50dc26?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80" 
                             alt="Our fashion team" class="img-fluid rounded shadow-lg">
                    </div>
                </div>
                <div class="col-lg-6">
                    <h3 class="category-title mb-4">Redefining Men's Fashion</h3>
                    <p class="about-text">Founded in 2015, Mens Fashion Store began as a small boutique with a big vision: to bring premium, curated fashion to discerning gentlemen. What started as a single store has grown into a premier destination for men who appreciate quality craftsmanship and timeless style.</p>
                    <p class="about-text">Our journey has been guided by a simple principle - fashion should make you look good and feel confident. Every piece in our collection is carefully selected to meet our exacting standards of quality, fit, and style.</p>
                    <div class="signature mt-4">
                        <p class="mb-1">Johnathan Smith</p>
                        <p class="text-muted">Founder & CEO</p>
                    </div>
                </div>
            </div>

            <!-- Mission Section -->
            <div class="row mission-section py-5 my-5">
                <div class="col-12 text-center mb-4">
                    <h3 class="category-title">Our Mission</h3>
                </div>
                <div class="col-md-8 mx-auto text-center">
                    <p class="mission-statement">To empower men to express their individuality through premium fashion that combines contemporary style with enduring quality, while providing exceptional service that makes every shopping experience memorable.</p>
                </div>
            </div>

            <!-- Values Section -->
            <div class="row values-section mb-5">
                <div class="col-12 text-center mb-5">
                    <h3 class="section-title">Our Values</h3>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="value-card p-4 text-center h-100">
                        <div class="value-icon mb-3">
                            <i class="fas fa-gem fa-3x"></i>
                        </div>
                        <h4 class="value-title mb-3">Quality</h4>
                        <p class="value-text">We source only the finest materials and work with reputable designers to ensure every piece meets our high standards.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="value-card p-4 text-center h-100">
                        <div class="value-icon mb-3">
                            <i class="fas fa-star fa-3x"></i>
                        </div>
                        <h4 class="value-title mb-3">Style</h4>
                        <p class="value-text">Our collections blend contemporary trends with classic elements to create looks that stand the test of time.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="value-card p-4 text-center h-100">
                        <div class="value-icon mb-3">
                            <i class="fas fa-hands-helping fa-3x"></i>
                        </div>
                        <h4 class="value-title mb-3">Service</h4>
                        <p class="value-text">Our knowledgeable staff provides personalized attention to help you find exactly what you're looking for.</p>
                    </div>
                </div>
            </div>

            <!-- Team Section -->
            <div class="row team-section py-2">
                <div class="col-12 text-center mb-5">
                    <h3 class="section-title">Meet Our Team</h3>
                </div>
                <div class="col-md-4 mb-2">
                    <div class="team-member text-center">
                        <div class="member-photo mb-3">
                            <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="Johnathan Smith" class="img-fluid rounded-circle">
                        </div>
                        <h4 class="member-name">Johnathan Smith</h4>
                        <p class="member-position">Founder & CEO</p>
                        <p class="member-bio">With over 20 years in the fashion industry, Johnathan's vision drives our brand forward.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-2">
                    <div class="team-member text-center">
                        <div class="member-photo mb-3">
                            <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="Sarah Johnson" class="img-fluid rounded-circle">
                        </div>
                        <h4 class="member-name">Sarah Johnson</h4>
                        <p class="member-position">Creative Director</p>
                        <p class="member-bio">Sarah's keen eye for style ensures our collections are always on trend.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-2">
                    <div class="team-member text-center">
                        <div class="member-photo mb-3">
                            <img src="https://randomuser.me/api/portraits/men/75.jpg" alt="Michael Chen" class="img-fluid rounded-circle">
                        </div>
                        <h4 class="member-name">Michael Chen</h4>
                        <p class="member-position">Head of Customer Experience</p>
                        <p class="member-bio">Michael ensures every customer receives the VIP treatment they deserve.</p>
                    </div>
                </div>
            </div>
        </div>
    </main>

     <!-- Testimonials Section -->
    <section class="testimonials-section py-2">
        <div class="container">
            <h2 class="section-title text-center mb-5">What Our Customers Say</h2>
            
            <div class="row">
                <div class="col-lg-4 mb-4">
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
                
                <div class="col-lg-4 mb-4">
                    <div class="testimonial-card p-4 h-100">
                        <div class="testimonial-rating mb-3">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                        </div>
                        <p class="testimonial-text mb-4">"I've been looking for a quality denim jacket for ages. The one I got from Mens Fashion Store is perfect - great quality and style."</p>
                        <div class="testimonial-author d-flex align-items-center">
                            <img src="https://randomuser.me/api/portraits/men/44.jpg" alt="David Wilson" class="rounded-circle me-3" width="60">
                            <div>
                                <h5 class="mb-1">David Wilson</h5>
                                <p class="text-muted mb-0">Verified Buyer</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 mb-4">
                    <div class="testimonial-card p-4 h-100">
                        <div class="testimonial-rating mb-3">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <p class="testimonial-text mb-4">"Excellent customer service and fast shipping. The watch I ordered looks even better in person than in the photos. Highly recommend!"</p>
                        <div class="testimonial-author d-flex align-items-center">
                            <img src="https://randomuser.me/api/portraits/men/75.jpg" alt="Robert Chen" class="rounded-circle me-3" width="60">
                            <div>
                                <h5 class="mb-1">Robert Chen</h5>
                                <p class="text-muted mb-0">Verified Buyer</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer Section (Same as Homepage) -->
  <?php include 'footer.php'; ?>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>