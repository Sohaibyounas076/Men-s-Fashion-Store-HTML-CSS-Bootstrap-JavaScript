<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | Mens Fashion Store</title>
    <meta name="description" content="Get in touch with our mens fashion store for inquiries and support">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    
    <!-- Material Icons -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Icons+Outlined" rel="stylesheet">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="styleSheet.css">
</head>

<body>
    <!-- Header Section -->
    <?php include 'header.php'; ?>
     <section class="hero-section text-white text-center py-5">
        <div class="container py-5" data-aos="fade-up" data-aos-duration="1000">
            <h1 class="display-4 fw-bold mb-4">Contact  Us</h1>
            <p class="lead mb-5">Premium men's fashion that combines quality, comfort and sophistication</p>
            <div data-aos="fade-up" data-aos-delay="300">
                <a href="viewCatalog.php" class="btn btn-primary btn-lg px-4 me-2 btn-animate">Shop Now</a>
                <a href="AboutUs.php" class="btn btn-outline-light btn-lg px-4 btn-animate">About Us</a>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <main class="contact-page py-5">
        <div class="container">
            <div class="row">
                <!-- Left Side - Contact Info -->
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <div class="contact-info">
                        <h2 class="mb-4">Contact Information</h2>
                        
                        <div class="contact-item d-flex mb-4">
                            <div class="icon me-3">
                                <span class="material-icons-outlined">location_on</span>
                            </div>
                            <div>
                                <h5 class="mb-1">Our Location</h5>
                                <p class="mb-0">123 Fashion Street, Style District, New York, NY 10001</p>
                            </div>
                        </div>
                        
                        <div class="contact-item d-flex mb-4">
                            <div class="icon me-3">
                                <span class="material-icons-outlined">call</span>
                            </div>
                            <div>
                                <h5 class="mb-1">Phone Number</h5>
                                <p class="mb-0">+1 (555) 123-4567</p>
                            </div>
                        </div>
                        
                        <div class="contact-item d-flex mb-4">
                            <div class="icon me-3">
                                <span class="material-icons-outlined">email</span>
                            </div>
                            <div>
                                <h5 class="mb-1">Email Address</h5>
                                <p class="mb-0">info@mensfashionstore.com</p>
                            </div>
                        </div>
                        
                        <div class="contact-item d-flex">
                            <div class="icon me-3">
                                <span class="material-icons-outlined">schedule</span>
                            </div>
                            <div>
                                <h5 class="mb-1">Working Hours</h5>
                                <p class="mb-0">Monday - Friday: 9:00 AM - 6:00 PM<br>Saturday: 10:00 AM - 4:00 PM</p>
                            </div>
                        </div>
                        
                        <!-- Social Icons -->
                        <div class="social-icons mt-5">
                            <h5 class="mb-3">Connect With Us</h5>
                            <div class="d-flex flex-wrap gap-3">
                                <a href="https://facebook.com" class="social-icon fb" target="_blank">
                                    <span class="material-icons-outlined">facebook</span>
                                </a>
                                <a href="https://instagram.com" class="social-icon ig" target="_blank">
                                    <img src="https://www.google.com/images/icons/product/google-1x.png" alt="Instagram" style="display:none">
                                    <span class="material-icons-outlined">photo_camera</span>
                                </a>
                                <a href="https://twitter.com" class="social-icon tw" target="_blank">
                                    <span class="material-icons-outlined">flutter_dash</span>
                                </a>
                                <a href="https://wa.me/15551234567" class="social-icon wa" target="_blank">
                                    <span class="material-icons-outlined">chat</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Right Side - Contact Form -->
                <div class="col-lg-6">
                    <div class="contact-form">
                        <h2 class="mb-4">Send Us a Message</h2>
                        <form>
                            <div class="mb-3">
                                <label for="name" class="form-label">Your Name</label>
                                <input type="text" class="form-control" id="name" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" class="form-control" id="email" required>
                            </div>
                            <div class="mb-3">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input type="tel" class="form-control" id="phone">
                            </div>
                            <div class="mb-3">
                                <label for="message" class="form-label">Your Message</label>
                                <textarea class="form-control" id="message" rows="5" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary px-4 py-2">Send Message</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer Section -->
    <?php include 'footer.php'; ?>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>