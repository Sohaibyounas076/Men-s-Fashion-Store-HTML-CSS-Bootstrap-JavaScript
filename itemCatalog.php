<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop | Mens Fashion Store</title>
    <meta name="description" content="Browse our premium collection of men's fashion clothing and accessories">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- NoUI Slider CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/noUiSlider/15.5.1/nouislider.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="styleSheet.css">
</head>

<body>
    <!-- Header Section -->
    <?php include 'header.php'; ?>

    <!-- Main Content -->
    <main class="shop-page">
        <div class="container-fluid">
            <div class="row">
                <!-- Filters Sidebar -->
                <aside class="col-lg-3 col-md-4 filters-sidebar p-4">
                    <div class="filter-header d-flex justify-content-between align-items-center mb-4">
                        <h3 class="filter-title mb-0">Filters</h3>
                        <button class="btn btn-sm btn-outline-secondary d-lg-none" id="closeFilters">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    
                    <!-- Price Filter -->
                    <div class="filter-section mb-4">
                        <h4 class="filter-section-title">Price Range</h4>
                        <div class="price-range-slider mt-3">
                            <div id="price-slider" class="mb-3"></div>
                            <div class="d-flex justify-content-between">
                                <span id="min-price">$0</span>
                                <span id="max-price">$500</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Categories Filter -->
                    <div class="filter-section mb-4">
                        <h4 class="filter-section-title">Categories</h4>
                        <div class="form-check mt-2">
                            <input class="form-check-input" type="checkbox" id="category-clothing" checked>
                            <label class="form-check-label" for="category-clothing">Clothing</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="category-accessories" checked>
                            <label class="form-check-label" for="category-accessories">Accessories</label>
                        </div>
                    </div>
                    
                    <!-- Brands Filter -->
                    <div class="filter-section mb-4">
                        <h4 class="filter-section-title">Brands</h4>
                        <div class="brand-list">
                            <div class="form-check mt-2">
                                <input class="form-check-input" type="checkbox" id="brand-cougar" checked>
                                <label class="form-check-label" for="brand-cougar">Cougar</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="brand-levis" checked>
                                <label class="form-check-label" for="brand-levis">Levis</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="brand-tommy" checked>
                                <label class="form-check-label" for="brand-tommy">Tommy Hilfiger</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="brand-tissot" checked>
                                <label class="form-check-label" for="brand-tissot">Tissot</label>
                            </div>
                        </div>
                    </div>
                    
                    <button class="btn btn-primary w-100" id="apply-filters">Apply Filters</button>
                    <button class="btn btn-outline-secondary w-100 mt-2" id="reset-filters">Reset All</button>
                </aside>
                
                <!-- Products Section -->
                <section class="col-lg-9 col-md-8 products-section p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2 class="section-title mb-0">Our Collection</h2>
                        <div class="d-flex align-items-center">
                            <button class="btn btn-outline-secondary me-2 d-lg-none" id="showFilters">
                                <i class="fas fa-filter me-1"></i> Filters
                            </button>
                            <div class="sort-dropdown">
                                <select class="form-select" id="sort-products">
                                    <option value="default">Default Sorting</option>
                                    <option value="price-low">Price: Low to High</option>
                                    <option value="price-high">Price: High to Low</option>
                                    <option value="name-asc">Name: A to Z</option>
                                    <option value="name-desc">Name: Z to A</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Men's Dresses Section -->
                    <?php include 'products/mendress.php'; ?>

                    <!-- Men's Accessories Section -->
                    <?php include 'products/Accessories.php'; ?>
                    
                    <!-- Pagination -->
                    <nav class="mt-5" aria-label="Page navigation">
                        <ul class="pagination justify-content-center">
                            <li class="page-item disabled">
                                <a class="page-link" href="#" tabindex="-1" aria-disabled="true">Previous</a>
                            </li>
                            <li class="page-item active"><a class="page-link" href="#">1</a></li>
                            <li class="page-item"><a class="page-link" href="#">2</a></li>
                            <li class="page-item"><a class="page-link" href="#">3</a></li>
                            <li class="page-item">
                                <a class="page-link" href="#">Next</a>
                            </li>
                        </ul>
                    </nav>
                </section>
            </div>
        </div>
    </main>

    <!-- Footer Section -->
    <?php include 'footer.php'; ?>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- NoUI Slider JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/noUiSlider/15.5.1/nouislider.min.js"></script>
    
    <!-- Custom JS -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize price slider
        const priceSlider = document.getElementById('price-slider');
        
        noUiSlider.create(priceSlider, {
            start: [0, 500],
            connect: true,
            range: {
                'min': 0,
                'max': 500
            }
        });
        
        const minPrice = document.getElementById('min-price');
        const maxPrice = document.getElementById('max-price');
        
        priceSlider.noUiSlider.on('update', function(values, handle) {
            const value = values[handle];
            if (handle) {
                maxPrice.innerHTML = '$' + Math.round(value);
            } else {
                minPrice.innerHTML = '$' + Math.round(value);
            }
        });

        // Toggle filters sidebar on mobile
        const showFiltersBtn = document.getElementById('showFilters');
        const closeFiltersBtn = document.getElementById('closeFilters');
        const filtersSidebar = document.querySelector('.filters-sidebar');
        
        showFiltersBtn.addEventListener('click', function() {
            filtersSidebar.style.display = 'block';
            filtersSidebar.classList.add('show');
        });
        
        closeFiltersBtn.addEventListener('click', function() {
            filtersSidebar.style.display = 'none';
            filtersSidebar.classList.remove('show');
        });

        // Reset filters
        document.getElementById('reset-filters').addEventListener('click', function() {
            // Reset checkboxes
            document.querySelectorAll('.filter-section input[type="checkbox"]').forEach(checkbox => {
                checkbox.checked = true;
            });
            
            // Reset price slider
            priceSlider.noUiSlider.set([0, 500]);
            
            // Reset sort dropdown
            document.getElementById('sort-products').value = 'default';
        });
    });
    </script>
</body>
</html>