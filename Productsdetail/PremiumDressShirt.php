<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Premium Cotton Shirt | Men's Fashion Store</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../stylesheet.css">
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
        .size-options .btn {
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
        
        /* Color circles for shirt colors */
        .color-circle {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            cursor: pointer;
            border: 2px solid transparent;
        }
        .color-circle:hover {
            border-color: #000;
        }
        .color-circle.active {
            border-color: #000;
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
                        <img src="../images/shirt.jpg" id="mainImage" class="img-fluid main-image" alt="Premium Cotton Shirt">
                        <div class="thumbnail-container">
                            <img src="../images/shirt.jpg" class="thumbnail" onclick="changeImage(this)" alt="Shirt Front View">
                            <img src="../images/shirt.jpg" class="thumbnail" onclick="changeImage(this)" alt="Shirt Back View">
                            <img src="../images/shirt.jpg" class="thumbnail" onclick="changeImage(this)" alt="Shirt Detail View">
                        </div>
                    </div>
                </div>

                <!-- Product Details -->
                <div class="col-lg-6">
                    <h1 class="product-title mb-3">Premium Cotton Dress Shirt</h1>
                    
                    <div class="rating mb-3">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                        <span class="ms-2">(4275 reviews)</span>
                    </div>
                    
                    <div class="product-price mb-4">
                        $49.99 <span class="original-price">$69.99</span>
                        <span class="discount-badge">29% OFF</span>
                    </div>
                    
                    <div class="product-description mb-4">
                        <h5>Description</h5>
                        <p>This premium cotton dress shirt is crafted from 100% Egyptian cotton for exceptional softness and breathability. Featuring a classic fit with a modern silhouette, this shirt offers both comfort and style. The reinforced stitching ensures durability, while the wrinkle-resistant fabric keeps you looking sharp all day long.</p>
                        <ul>
                            <li>100% Premium Egyptian Cotton</li>
                            <li>Classic fit with button-down collar</li>
                            <li>Single button cuffs</li>
                            <li>Wrinkle-resistant fabric</li>
                            <li>Machine washable, tumble dry low</li>
                            <li>Available in multiple colors</li>
                        </ul>
                    </div>
                    
                    <!-- Size Selection -->
                    <div class="size-options mb-4">
                        <h5>Available Sizes</h5>
                        <div class="d-flex flex-wrap">
                            <button type="button" class="btn btn-outline-dark">S</button>
                            <button type="button" class="btn btn-outline-dark">M</button>
                            <button type="button" class="btn btn-outline-dark active">L</button>
                            <button type="button" class="btn btn-outline-dark">XL</button>
                            <button type="button" class="btn btn-outline-dark">XXL</button>
                        </div>
                        <a href="#" class="small" data-bs-toggle="modal" data-bs-target="#sizeGuideModal">Size Guide</a>
                    </div>
                    
                    <!-- Color Selection -->
                    <div class="color-options mb-4">
                        <h5>Available Colors</h5>
                        <div class="d-flex">
                            <div class="color-circle me-2 active" style="background-color: #ffffff; border: 1px solid #ddd;" title="White" onclick="selectColor(this, 'White')"></div>
                            <div class="color-circle me-2" style="background-color: #0077be;" title="Light Blue" onclick="selectColor(this, 'Light Blue')"></div>
                            <div class="color-circle me-2" style="background-color: #3d3d3d;" title="Charcoal" onclick="selectColor(this, 'Charcoal')"></div>
                            <div class="color-circle me-2" style="background-color: #e6e6e6;" title="Light Gray" onclick="selectColor(this, 'Light Gray')"></div>
                            <div class="color-circle" style="background-color: #0a2240;" title="Navy" onclick="selectColor(this, 'Navy')"></div>
                        </div>
                        <div class="mt-2">
                            <span id="selectedColor">Selected: White</span>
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
                            <span><i class="fas fa-shield-alt me-2"></i> 1-Year Warranty</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Product Tabs - Now styled like buttons -->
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
                            Reviews (142)
                        </button>
                    </div>
                    
                    <div class="tab-content p-4 border" id="productTabsContent">
                        <div class="tab-pane fade show active" id="description" role="tabpanel">
                            <h4>Product Details</h4>
                            <p>Our Premium Cotton Dress Shirt is designed for the modern gentleman who values both comfort and style. Made from 100% Egyptian cotton, this shirt offers superior breathability and softness against your skin. The classic fit provides enough room for movement while maintaining a polished appearance.</p>
                            <p>The shirt features a button-down collar that stays in place, whether you're wearing it with a tie or open at the neck. The single-button cuffs offer a clean look and easy adjustability. The wrinkle-resistant fabric means you'll look crisp and professional even after a long day at the office or during travel.</p>
                            <p>Available in a range of versatile colors, this shirt pairs perfectly with suits for formal occasions or with chinos for business casual settings. The reinforced stitching at stress points ensures this shirt will maintain its shape and appearance wash after wash.</p>
                        </div>
                        
                        <div class="tab-pane fade" id="specs" role="tabpanel">
                            <table class="table">
                                <tbody>
                                    <tr>
                                        <th>Material</th>
                                        <td>100% Egyptian Cotton</td>
                                    </tr>
                                    <tr>
                                        <th>Fit</th>
                                        <td>Classic Fit</td>
                                    </tr>
                                    <tr>
                                        <th>Collar</th>
                                        <td>Button-Down</td>
                                    </tr>
                                    <tr>
                                        <th>Cuffs</th>
                                        <td>Single Button</td>
                                    </tr>
                                    <tr>
                                        <th>Pocket</th>
                                        <td>Single Chest Pocket</td>
                                    </tr>
                                    <tr>
                                        <th>Care Instructions</th>
                                        <td>Machine Wash Cold, Tumble Dry Low</td>
                                    </tr>
                                    <tr>
                                        <th>Origin</th>
                                        <td>Made in Italy</td>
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
                                                <span class="review-author">James Wilson</span>
                                                <div class="rating">
                                                    <i class="fas fa-star"></i>
                                                    <i class="fas fa-star"></i>
                                                    <i class="fas fa-star"></i>
                                                    <i class="fas fa-star"></i>
                                                    <i class="fas fa-star"></i>
                                                </div>
                                            </div>
                                            <span class="review-date">April 10, 2023</span>
                                        </div>
                                        <h5>Perfect office shirt</h5>
                                        <p>This shirt is incredibly comfortable and looks sharp. The fabric is soft but holds its shape well throughout the day. I've worn it to several important meetings and always receive compliments. The wrinkle-resistant feature is real - I've traveled with it and it still looks freshly pressed.</p>
                                    </div>
                                    
                                    <!-- Review 2 -->
                                    <div class="review-card">
                                        <div class="review-header">
                                            <div>
                                                <span class="review-author">Michael Brown</span>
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
                                        <h5>Great quality for the price</h5>
                                        <p>The fabric feels luxurious and the stitching is well done. The fit is true to size - I'm 6'1", 190 lbs and the Large fits perfectly. My only minor complaint is that the collar is slightly stiffer than I expected, but it's breaking in nicely after a few washes.</p>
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
                                                <p>4275 reviews</p>
                                            </div>
                                            
                                            <div class="rating-progress mb-2">
                                                <div class="d-flex align-items-center">
                                                    <span class="me-2">5 <i class="fas fa-star" style="color: gold;"></i></span>
                                                    <div class="progress flex-grow-1">
                                                        <div class="progress-bar bg-warning" style="width: 75%"></div>
                                                    </div>
                                                    <span class="ms-2">3206</span>
                                                </div>
                                            </div>
                                            
                                            <div class="rating-progress mb-2">
                                                <div class="d-flex align-items-center">
                                                    <span class="me-2">4 <i class="fas fa-star" style="color: gold;"></i></span>
                                                    <div class="progress flex-grow-1">
                                                        <div class="progress-bar bg-warning" style="width: 18%"></div>
                                                    </div>
                                                    <span class="ms-2">769</span>
                                                </div>
                                            </div>
                                            
                                            <div class="rating-progress mb-2">
                                                <div class="d-flex align-items-center">
                                                    <span class="me-2">3 <i class="fas fa-star" style="color: gold;"></i></span>
                                                    <div class="progress flex-grow-1">
                                                        <div class="progress-bar bg-warning" style="width: 5%"></div>
                                                    </div>
                                                    <span class="ms-2">214</span>
                                                </div>
                                            </div>
                                            
                                            <div class="rating-progress mb-2">
                                                <div class="d-flex align-items-center">
                                                    <span class="me-2">2 <i class="fas fa-star" style="color: gold;"></i></span>
                                                    <div class="progress flex-grow-1">
                                                        <div class="progress-bar bg-warning" style="width: 1%"></div>
                                                    </div>
                                                    <span class="ms-2">43</span>
                                                </div>
                                            </div>
                                            
                                            <div class="rating-progress mb-3">
                                                <div class="d-flex align-items-center">
                                                    <span class="me-2">1 <i class="fas fa-star" style="color: gold;"></i></span>
                                                    <div class="progress flex-grow-1">
                                                        <div class="progress-bar bg-warning" style="width: 1%"></div>
                                                    </div>
                                                    <span class="ms-2">43</span>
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
    </section>
    <!-- Size Guide Modal -->
    <div class="modal fade" id="sizeGuideModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Shirt Size Guide</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Size</th>
                                <th>Chest (inches)</th>
                                <th>Waist (inches)</th>
                                <th>Sleeve (inches)</th>
                                <th>Neck (inches)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>S</td>
                                <td>34-36</td>
                                <td>28-30</td>
                                <td>32-33</td>
                                <td>14-14.5</td>
                            </tr>
                            <tr>
                                <td>M</td>
                                <td>38-40</td>
                                <td>32-34</td>
                                <td>33-34</td>
                                <td>15-15.5</td>
                            </tr>
                            <tr>
                                <td>L</td>
                                <td>42-44</td>
                                <td>36-38</td>
                                <td>34-35</td>
                                <td>16-16.5</td>
                            </tr>
                            <tr>
                                <td>XL</td>
                                <td>46-48</td>
                                <td>40-42</td>
                                <td>35-36</td>
                                <td>17-17.5</td>
                            </tr>
                            <tr>
                                <td>XXL</td>
                                <td>50-52</td>
                                <td>44-46</td>
                                <td>36-37</td>
                                <td>18-18.5</td>
                            </tr>
                        </tbody>
                    </table>
                    <p><strong>How to measure:</strong></p>
                    <ol>
                        <li><strong>Chest:</strong> Measure around the fullest part of your chest, under your armpits and over your shoulder blades.</li>
                        <li><strong>Waist:</strong> Measure around your natural waistline.</li>
                        <li><strong>Sleeve:</strong> Measure from the center back of your neck, over your shoulder, and down to your wrist.</li>
                        <li><strong>Neck:</strong> Measure around your neck where the collar would normally sit.</li>
                    </ol>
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
        
        // Size selection
        document.querySelectorAll('.size-options .btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                document.querySelectorAll('.size-options .btn').forEach(b => {
                    b.classList.remove('active');
                });
                this.classList.add('active');
            });
        });
        
        // Color selection
        function selectColor(element, colorName) {
            document.querySelectorAll('.color-circle').forEach(circle => {
                circle.classList.remove('active');
            });
            element.classList.add('active');
            document.getElementById('selectedColor').textContent = 'Selected: ' + colorName;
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