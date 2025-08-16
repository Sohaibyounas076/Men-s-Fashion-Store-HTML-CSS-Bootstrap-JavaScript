b<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luxury Chronograph Watch | Premium Timepieces</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../styleSheet.css">
    <style>
        .product-gallery {
            margin-bottom: 20px;
        }
        .main-image {
            border: 1px solid #eee;
            margin-bottom: 10px;
        }
        .thumbnail-container {
            display: flex;
            gap: 10px;
        }
        .thumbnail {
            width: 80px;
            height: 80px;
            object-fit: cover;
            cursor: pointer;
            border: 1px solid #ddd;
        }
        .thumbnail:hover {
            border-color: var(--secondary);
        }
        .watch-options .btn {
            margin-right: 8px;
            margin-bottom: 8px;
            min-width: 50px;
        }
        .review-card {
            margin-bottom: 20px;
            border: 1px solid #eee;
            border-radius: 8px;
            padding: 15px;
        }
        .review-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }
        .review-author {
            font-weight: bold;
        }
        .review-date {
            color: var(--gray);
            font-size: 0.9rem;
        }
        .rating {
            color: #ffc107;
            margin-bottom: 5px;
        }
        .product-price {
            font-size: 1.5rem;
            font-weight: bold;
            color: var(--secondary);
        }
        .original-price {
            text-decoration: line-through;
            color: var(--gray);
            margin-left: 10px;
        }
        .discount-badge {
            background-color: var(--secondary);
            color: white;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 0.9rem;
            margin-left: 10px;
        }
        
        /* New Tab Styling to match Buy Now button */
        .nav-tabs {
            border-bottom: none;
            gap: 15px;
            margin-bottom: 20px;
        }
        
        .nav-tabs .nav-link {
            border: none;
            color: white;
            font-weight: 500;
            padding: 12px 25px;
            border-radius: 4px;
            background-color: var(--secondary);
            transition: all 0.3s ease;
            margin-right: 0;
            font-size: 1rem;
        }
        
        .nav-tabs .nav-link:hover {
            background-color: var(--secondary-dark);
            color: white;
        }
        
        .nav-tabs .nav-link.active {
            background-color: var(--secondary-dark);
            color: white;
            border: none;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }
        
        .tab-content {
            border: 1px solid #dee2e6;
            border-radius: 4px;
            padding: 25px;
            background: white;
        }
        
        /* Band color options */
        .band-color {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            cursor: pointer;
            border: 2px solid transparent;
        }
        .band-color:hover {
            border-color: #000;
        }
        .band-color.active {
            border-color: #000;
        }
        
        /* Watch features list */
        .features-list {
            list-style-type: none;
            padding-left: 0;
        }
        .features-list li {
            margin-bottom: 8px;
            position: relative;
            padding-left: 25px;
        }
        .features-list li:before {
            content: "✓";
            color: var(--secondary);
            position: absolute;
            left: 0;
        }
    </style>
</head>
<body>
    <!-- Header Section -->
    <?php include 'header.php'; ?>

    <!-- Main Product Section -->
    <section class="product-section py-5">
        <div class="container">
            <div class="row">
                <!-- Product Images -->
                <div class="col-lg-6">
                    <div class="product-gallery">
                        <img src="../images/watch.jpg" id="mainImage" class="img-fluid main-image" alt="Luxury Chronograph Watch">
                        <div class="thumbnail-container">
                            <img src="../images/watch.jpg" class="thumbnail" onclick="changeImage(this)" alt="Watch Front View">
                            <img src="../images/watch.jpg" class="thumbnail" onclick="changeImage(this)" alt="Watch Side View">
                            <img src="../images/watch.jpg" class="thumbnail" onclick="changeImage(this)" alt="Watch Detail View">
                            <img src="../images/watch.jpg" class="thumbnail" onclick="changeImage(this)" alt="Watch Back View">
                        </div>
                    </div>
                </div>

                <!-- Product Details -->
                <div class="col-lg-6">
                    <h1 class="product-title mb-3">Luxury Chronograph Watch</h1>
                    
                    <div class="rating mb-3">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                        <span class="ms-2">(1,245 reviews)</span>
                    </div>
                    
                    <div class="product-price mb-4">
                        $349.99 <span class="original-price">$499.99</span>
                        <span class="discount-badge">30% OFF</span>
                    </div>
                    
                    <div class="product-description mb-4">
                        <h5>Description</h5>
                        <p>This exquisite chronograph watch combines precision engineering with elegant design. Featuring a stainless steel case, scratch-resistant sapphire crystal, and Swiss quartz movement, this timepiece offers both style and reliability. The chronograph function allows for precise time measurement, while the date display adds practicality to this sophisticated accessory.</p>
                        
                        <ul class="features-list">
                            <li>Swiss quartz chronograph movement</li>
                            <li>Stainless steel case (42mm diameter)</li>
                            <li>Sapphire crystal glass</li>
                            <li>Water resistant to 100m (10ATM)</li>
                            <li>Date display at 4 o'clock position</li>
                            <li>Luminous hands and markers</li>
                            <li>Interchangeable leather straps</li>
                        </ul>
                    </div>
                    
                    <!-- Band Color Selection -->
                    <div class="band-options mb-4">
                        <h5>Band Color</h5>
                        <div class="d-flex">
                            <div class="band-color me-2 active" style="background-color: #3d3d3d;" title="Black Leather" onclick="selectBand(this, 'Black Leather')"></div>
                            <div class="band-color me-2" style="background-color: #8B4513;" title="Brown Leather" onclick="selectBand(this, 'Brown Leather')"></div>
                            <div class="band-color me-2" style="background-color: #C0C0C0;" title="Stainless Steel" onclick="selectBand(this, 'Stainless Steel')"></div>
                            <div class="band-color" style="background-color: #000080;" title="Navy Blue" onclick="selectBand(this, 'Navy Blue')"></div>
                        </div>
                        <div class="mt-2">
                            <span id="selectedBand">Selected: Black Leather</span>
                        </div>
                    </div>
                    
                    <!-- Add to Cart -->
                    <div class="d-flex align-items-center mb-2">
                        <div class="quantity-selector me-3">
                            <button class="btn btn-outline-secondary" onclick="adjustQuantity(-1)">-</button>
                            <input type="number" value="1" min="1" class="form-control text-center" id="quantity" style="width: 60px; display: inline-block;">
                            <button class="btn btn-outline-secondary" onclick="adjustQuantity(1)">+</button>
                        </div>
                        <a href="https://wa.me/15551234567" class="btn btn-primary btn-lg flex-grow-1">
                            <i class="fas fa-shopping-cart me-2"></i> Buy Now Through Whatsapp
                        </a>
                    </div>
                    
                    <div class="product-meta">
                        <div class="d-flex mb-2">
                            <span class="me-3"><i class="fas fa-truck me-2"></i> Free Delivery</span>
                            <span><i class="fas fa-undo me-2"></i> 30-Day Returns</span>
                        </div>
                        <div>
                            <span><i class="fas fa-shield-alt me-2"></i> 2-Year Warranty</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Product Tabs -->
            <div class="row mt-5">
                <div class="col-12">
                    <div class="d-flex mb-4" id="productTabs" role="tablist">
                        <button class="btn btn-primary me-3 active" id="description-tab" data-bs-toggle="tab" data-bs-target="#description" type="button" role="tab">
                            Description
                        </button>
                        <button class="btn btn-primary me-3" id="specs-tab" data-bs-toggle="tab" data-bs-target="#specs" type="button" role="tab">
                            Specifications
                        </button>
                        <button class="btn btn-primary" id="reviews-tab" data-bs-toggle="tab" data-bs-target="#reviews" type="button" role="tab">
                            Reviews (1,245)
                        </button>
                    </div>
                    
                    <div class="tab-content p-4 border" id="productTabsContent">
                        <div class="tab-pane fade show active" id="description" role="tabpanel">
                            <h4>Product Details</h4>
                            <p>Our Luxury Chronograph Watch is designed for those who appreciate fine craftsmanship and timeless style. The watch features a precise Swiss quartz movement that ensures accurate timekeeping, while the chronograph function allows you to measure elapsed time with precision.</p>
                            <p>The stainless steel case measures 42mm in diameter, making it a perfect size for most wrists. The scratch-resistant sapphire crystal protects the watch face from everyday wear and tear, while the luminous hands and markers ensure readability in low-light conditions.</p>
                            <p>With water resistance up to 100 meters (10ATM), this watch is suitable for swimming and snorkeling, though not for scuba diving. The date display at the 4 o'clock position adds practicality to this elegant timepiece.</p>
                            <p>The watch comes with interchangeable straps, allowing you to change its look to match different occasions. Whether you're dressing up for a formal event or keeping it casual, this watch adapts to your style.</p>
                        </div>
                        
                        <div class="tab-pane fade" id="specs" role="tabpanel">
                            <table class="table">
                                <tbody>
                                    <tr>
                                        <th>Movement</th>
                                        <td>Swiss quartz chronograph</td>
                                    </tr>
                                    <tr>
                                        <th>Case Material</th>
                                        <td>Stainless steel</td>
                                    </tr>
                                    <tr>
                                        <th>Case Diameter</th>
                                        <td>42mm</td>
                                    </tr>
                                    <tr>
                                        <th>Case Thickness</th>
                                        <td>12mm</td>
                                    </tr>
                                    <tr>
                                        <th>Crystal</th>
                                        <td>Scratch-resistant sapphire</td>
                                    </tr>
                                    <tr>
                                        <th>Water Resistance</th>
                                        <td>100 meters (10ATM)</td>
                                    </tr>
                                    <tr>
                                        <th>Band Material</th>
                                        <td>Genuine leather (interchangeable)</td>
                                    </tr>
                                    <tr>
                                        <th>Band Width</th>
                                        <td>22mm</td>
                                    </tr>
                                    <tr>
                                        <th>Functions</th>
                                        <td>Hours, minutes, seconds, chronograph, date</td>
                                    </tr>
                                    <tr>
                                        <th>Warranty</th>
                                        <td>2 years</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="tab-pane fade" id="reviews" role="tabpanel">
                            <div class="row">
                                <div class="col-md-8">
                                    <h4>Customer Reviews</h4>
                                    
                                    <!-- Review 1 -->
                                    <div class="review-card">
                                        <div class="review-header">
                                            <div>
                                                <span class="review-author">Robert Johnson</span>
                                                <div class="rating">
                                                    <i class="fas fa-star"></i>
                                                    <i class="fas fa-star"></i>
                                                    <i class="fas fa-star"></i>
                                                    <i class="fas fa-star"></i>
                                                    <i class="fas fa-star"></i>
                                                </div>
                                            </div>
                                            <span class="review-date">April 5, 2023</span>
                                        </div>
                                        <h5>Exceptional quality</h5>
                                        <p>This watch exceeded all my expectations. The craftsmanship is outstanding, and it keeps perfect time. The chronograph functions work smoothly, and the watch has a substantial feel without being too heavy. I've received numerous compliments already. The interchangeable bands are a great feature that lets me change up the look for different occasions.</p>
                                    </div>
                                    
                                    <!-- Review 2 -->
                                    <div class="review-card">
                                        <div class="review-header">
                                            <div>
                                                <span class="review-author">Michael Chen</span>
                                                <div class="rating">
                                                    <i class="fas fa-star"></i>
                                                    <i class="fas fa-star"></i>
                                                    <i class="fas fa-star"></i>
                                                    <i class="fas fa-star"></i>
                                                    <i class="far fa-star"></i>
                                                </div>
                                            </div>
                                            <span class="review-date">March 22, 2023</span>
                                        </div>
                                        <h5>Great value for the price</h5>
                                        <p>For a Swiss movement watch with sapphire crystal, this is an excellent value. The chronograph works perfectly, and the date function is convenient. My only minor complaint is that the lume could be brighter, but it's still readable in low light. The leather band is comfortable and seems durable. Overall, very satisfied with my purchase.</p>
                                    </div>
                                    
                                    <!-- Review Form -->
                                    <div class="review-form mt-5">
                                        <h4>Write a Review</h4>
                                        <form>
                                            <div class="mb-3">
                                                <label class="form-label">Rating</label>
                                                <div class="rating-input">
                                                    <i class="far fa-star" data-rating="1"></i>
                                                    <i class="far fa-star" data-rating="2"></i>
                                                    <i class="far fa-star" data-rating="3"></i>
                                                    <i class="far fa-star" data-rating="4"></i>
                                                    <i class="far fa-star" data-rating="5"></i>
                                                    <input type="hidden" name="rating" id="ratingValue">
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <label for="reviewTitle" class="form-label">Review Title</label>
                                                <input type="text" class="form-control" id="reviewTitle" placeholder="Summarize your review">
                                            </div>
                                            <div class="mb-3">
                                                <label for="reviewText" class="form-label">Your Review</label>
                                                <textarea class="form-control" id="reviewText" rows="4"></textarea>
                                            </div>
                                            <button type="submit" class="btn btn-primary">Submit Review</button>
                                        </form>
                                    </div>
                                </div>
                                
                                <div class="col-md-4">
                                    <div class="card">
                                        <div class="card-body">
                                            <h5 class="card-title">Review Summary</h5>
                                            <div class="text-center mb-3">
                                                <div class="display-4">4.6</div>
                                                <div class="rating mb-2">
                                                    <i class="fas fa-star"></i>
                                                    <i class="fas fa-star"></i>
                                                    <i class="fas fa-star"></i>
                                                    <i class="fas fa-star"></i>
                                                    <i class="fas fa-star-half-alt"></i>
                                                </div>
                                                <p>1,245 reviews</p>
                                            </div>
                                            
                                            <div class="rating-progress mb-2">
                                                <div class="d-flex align-items-center">
                                                    <span class="me-2">5 <i class="fas fa-star" style="color: gold;"></i></span>
                                                    <div class="progress flex-grow-1">
                                                        <div class="progress-bar bg-warning" style="width: 72%"></div>
                                                    </div>
                                                    <span class="ms-2">896</span>
                                                </div>
                                            </div>
                                            
                                            <div class="rating-progress mb-2">
                                                <div class="d-flex align-items-center">
                                                    <span class="me-2">4 <i class="fas fa-star" style="color: gold;"></i></span>
                                                    <div class="progress flex-grow-1">
                                                        <div class="progress-bar bg-warning" style="width: 20%"></div>
                                                    </div>
                                                    <span class="ms-2">249</span>
                                                </div>
                                            </div>
                                            
                                            <div class="rating-progress mb-2">
                                                <div class="d-flex align-items-center">
                                                    <span class="me-2">3 <i class="fas fa-star" style="color: gold;"></i></span>
                                                    <div class="progress flex-grow-1">
                                                        <div class="progress-bar bg-warning" style="width: 5%"></div>
                                                    </div>
                                                    <span class="ms-2">62</span>
                                                </div>
                                            </div>
                                            
                                            <div class="rating-progress mb-2">
                                                <div class="d-flex align-items-center">
                                                    <span class="me-2">2 <i class="fas fa-star" style="color: gold;"></i></span>
                                                    <div class="progress flex-grow-1">
                                                        <div class="progress-bar bg-warning" style="width: 2%"></div>
                                                    </div>
                                                    <span class="ms-2">25</span>
                                                </div>
                                            </div>
                                            
                                            <div class="rating-progress mb-3">
                                                <div class="d-flex align-items-center">
                                                    <span class="me-2">1 <i class="fas fa-star" style="color: gold;"></i></span>
                                                    <div class="progress flex-grow-1">
                                                        <div class="progress-bar bg-warning" style="width: 1%"></div>
                                                    </div>
                                                    <span class="ms-2">13</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Related Products -->
    <section class="related-products py-5 bg-light">
        <div class="container">
            <h3 class="section-title mb-4">You May Also Like</h3>
            <div class="row">
                <!-- Related Product 1 -->
                <div class="col-lg-3 col-md-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="card item-card h-100">
                        <div class="product-badge">
                            <span class="badge bg-success">Top Rated</span>
                        </div>
                        <a href="../productsdetail/PremiumDressShirt.php"><img src="../images/shirt.jpg" class="card-img-top" alt="Premium Dress Shirt"></a>
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h3 class="card-title mb-0">Premium Dress Shirt</h3>
                                <div class="product-rating">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star-half-alt"></i>
                                </div>
                            </div>
                            <p class="card-text text-muted mb-2">Cougar</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <p class="price mb-0">$79.99</p>
                                <button class="btn btn-sm btn-primary add-to-cart btn-animate">
                                    <i class="fas fa-shopping-cart me-1 "></i>Add to Cart</button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Dress 2 -->
                <div class="col-lg-3 col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="card item-card h-100">
                        <div class="product-badge">
                            <span class="badge bg-danger">Sale</span>
                        </div>
                        <a href="../Productsdetail/SlimFitJeans.php"><img src="../images/jeans.jpg" class="card-img-top" alt="Slim Fit Jeans"></a>
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h3 class="card-title mb-0">Slim Fit Jeans</h3>
                                <div class="product-rating">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="far fa-star"></i>
                                </div>
                            </div>
                            <p class="card-text text-muted mb-2">Denim House</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <p class="price mb-0"><span class="text-decoration-line-through text-muted me-2">$59.99</p>
                                <button class="btn btn-sm btn-outline-primary add-to-cart btn-animate">
                                    <i class="fas fa-shopping-cart me-1 p-0"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                
                
                
   <!-- Related 3 -->
                <div class="col-lg-3 col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="card item-card h-100">
                        <div class="product-badge">
                            <span class="badge bg-info">Top Demand </span>
                        </div>
                        <img src="../images/bracelet.jpg" class="card-img-top" alt="Aviator Sunglasses">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h3 class="card-title mb-0">barcelet</h3>
                                <div class="product-rating">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="far fa-star"></i>
                                </div>
                            </div>
                            <p class="card-text text-muted mb-2">Ray-Ban</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <p class="price mb-0">$65.99</p>
                                <button class="btn btn-sm btn-outline-primary add-to-cart btn-animate">
                                    <i class="fas fa-shopping-cart me-1"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!--  Related  4 -->
                <div class="col-lg-3 col-md-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="card item-card h-100">
                        <div class="product-badge">
                            <span class="badge bg-primary">Related</span>
                        </div>
                        <img src="../images/watch3.avif" class="card-img-top" alt="Leather Wallet">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h3 class="card-title mb-0">Watch</h3>
                                <div class="product-rating">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star-half-alt"></i>
                                </div>
                            </div>
                            <p class="card-text text-muted mb-2">Gucci</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <p class="price mb-0">$89.99</p>
                                <button class="btn btn-sm btn-outline-primary add-to-cart btn-animate">
                                    <i class="fas fa-shopping-cart me-1"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </section>

    <!-- Size Guide Modal -->
    <div class="modal fade" id="sizeGuideModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Watch Size Guide</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Case Size</th>
                                <th>Wrist Size</th>
                                <th>Description</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>36-38mm</td>
                                <td>5.5-6.5 inches</td>
                                <td>Small to medium wrists</td>
                            </tr>
                            <tr>
                                <td>39-42mm</td>
                                <td>6.5-7.5 inches</td>
                                <td>Medium to large wrists (most common size)</td>
                            </tr>
                            <tr>
                                <td>43-46mm</td>
                                <td>7.5-8.5 inches</td>
                                <td>Large to extra large wrists</td>
                            </tr>
                            <tr>
                                <td>47mm+</td>
                                <td>8.5 inches+</td>
                                <td>Extra large wrists (oversized watches)</td>
                            </tr>
                        </tbody>
                    </table>
                    <p><strong>How to measure your wrist size:</strong></p>
                    <ol>
                        <li>Use a flexible tape measure or a strip of paper</li>
                        <li>Wrap it around your wrist where you normally wear your watch</li>
                        <li>Mark where it overlaps and measure the length</li>
                        <li>Add about 1/2 inch (1.25cm) to your wrist measurement for comfort</li>
                    </ol>
                    <p><strong>Note:</strong> Our Luxury Chronograph Watch has a 42mm case diameter, which fits most wrist sizes comfortably.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer Section -->
    <?php include 'footer.php'; ?>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS -->
    <script>
        // Change product image when thumbnail is clicked
        function changeImage(element) {
            document.getElementById('mainImage').src = element.src;
        }
        
        // Star rating for reviews
        document.querySelectorAll('.rating-input i').forEach(star => {
            star.addEventListener('click', function() {
                const rating = this.getAttribute('data-rating');
                document.getElementById('ratingValue').value = rating;
                
                // Update star display
                document.querySelectorAll('.rating-input i').forEach((s, index) => {
                    if (index < rating) {
                        s.classList.remove('far');
                        s.classList.add('fas');
                    } else {
                        s.classList.remove('fas');
                        s.classList.add('far');
                    }
                });
            });
        });
        
        // Band color selection
        function selectBand(element, bandName) {
            document.querySelectorAll('.band-color').forEach(band => {
                band.classList.remove('active');
            });
            element.classList.add('active');
            document.getElementById('selectedBand').textContent = 'Selected: ' + bandName;
        }
        
        // Quantity adjustment
        function adjustQuantity(change) {
            const quantityInput = document.getElementById('quantity');
            let newValue = parseInt(quantityInput.value) + change;
            if (newValue < 1) newValue = 1;
            quantityInput.value = newValue;
        }
    </script>
</body>
</html>