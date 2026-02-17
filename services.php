<?php
// services.php - Services Page with Beautiful Design
require_once 'config/database.php';
require_once 'includes/functions.php';

$page_title = 'Services - Peachy Nails Studio';
$db = getDB();

// Get all services
$services_query = "SELECT * FROM services ORDER BY category, price";
$services_stmt = $db->prepare($services_query);
$services_stmt->execute();
$services = $services_stmt->fetchAll(PDO::FETCH_ASSOC);

// Get business hours for footer
$business_hours = getSetting('business_hours') ?: "Monday–Friday: 10:00 AM – 7:00 PM\nSaturday: 10:00 AM – 6:00 PM\nSunday: Closed";
$contact_number = getSetting('contact_number') ?: '09XX-XXX-XXXX';

include 'includes/header.php';
?>

<style>
/* Modern Services Page Styles - Peachy Color Scheme */
.services-hero {
    background: linear-gradient(135deg, var(--peach) 0%, var(--light-pink) 100%);
    padding: 5rem 1.5rem;
    text-align: center;
    position: relative;
    overflow: hidden;
}

.services-hero::before {
    content: '';
    position: absolute;
    width: 400px;
    height: 400px;
    background: rgba(255, 255, 255, 0.15);
    border-radius: 50%;
    top: -200px;
    right: -200px;
}

.services-hero::after {
    content: '';
    position: absolute;
    width: 300px;
    height: 300px;
    background: rgba(255, 255, 255, 0.15);
    border-radius: 50%;
    bottom: -150px;
    left: -150px;
}

.services-hero h1 {
    font-size: 4rem;
    color: white;
    margin-bottom: 1rem;
    position: relative;
    z-index: 1;
    text-shadow: 0 2px 15px rgba(255, 154, 162, 0.3);
    font-family: 'Playfair Display', serif;
}

.services-hero p {
    font-size: 1.3rem;
    color: rgba(255, 255, 255, 0.95);
    max-width: 700px;
    margin: 0 auto;
    position: relative;
    z-index: 1;
}

/* Category Filters */
.category-filters {
    display: flex;
    justify-content: center;
    gap: 1rem;
    flex-wrap: wrap;
    margin: 3rem 0 2rem;
}

.filter-btn {
    padding: 0.8rem 2rem;
    border: 2px solid var(--pink);
    background: transparent;
    color: var(--pink);
    border-radius: 50px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 1rem;
}

.filter-btn:hover,
.filter-btn.active {
    background: var(--pink);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(255, 154, 162, 0.3);
}

/* Services Grid */
.services-grid-modern {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 2.5rem;
    padding: 2rem 0 4rem;
}

.service-card-modern {
    background: white;
    border-radius: 30px;
    padding: 2rem;
    box-shadow: 0 15px 35px rgba(255, 154, 162, 0.1);
    transition: all 0.4s ease;
    position: relative;
    overflow: hidden;
    cursor: pointer;
    border: 1px solid rgba(255, 154, 162, 0.1);
}

.service-card-modern:hover {
    transform: translateY(-12px);
    box-shadow: 0 25px 45px rgba(255, 154, 162, 0.2);
    border-color: var(--pink);
}

.service-card-modern::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 6px;
    background: linear-gradient(to right, var(--pink), var(--light-lavender));
    transform: scaleX(0);
    transition: transform 0.4s ease;
}

.service-card-modern:hover::before {
    transform: scaleX(1);
}

.service-badge {
    position: absolute;
    top: 1.5rem;
    right: 1.5rem;
    background: var(--pink);
    color: white;
    padding: 0.3rem 1rem;
    border-radius: 25px;
    font-size: 0.8rem;
    font-weight: 600;
    letter-spacing: 0.5px;
    box-shadow: 0 3px 10px rgba(255, 154, 162, 0.3);
    z-index: 2;
}

.service-icon-wrapper {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, var(--peach) 0%, var(--light-lavender) 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 1.5rem;
    transition: all 0.3s ease;
}

.service-card-modern:hover .service-icon-wrapper {
    background: linear-gradient(135deg, var(--pink) 0%, var(--light-pink) 100%);
    transform: scale(1.1) rotate(5deg);
}

.service-icon {
    font-size: 2.5rem;
    color: white;
    transition: all 0.3s ease;
}

.service-category {
    display: inline-block;
    padding: 0.3rem 1rem;
    background: rgba(255, 154, 162, 0.1);
    color: var(--pink);
    border-radius: 50px;
    font-size: 0.8rem;
    font-weight: 500;
    margin-bottom: 1rem;
}

.service-title {
    font-size: 1.6rem;
    color: #5a5a5a;
    margin-bottom: 1rem;
    line-height: 1.3;
}

.service-description {
    color: var(--light-text);
    line-height: 1.7;
    margin-bottom: 1.5rem;
    font-size: 0.95rem;
}

.service-details {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1rem 0;
    border-top: 2px dashed #f0f0f0;
    border-bottom: 2px dashed #f0f0f0;
    margin-bottom: 1.5rem;
}

.service-price {
    font-size: 1.8rem;
    font-weight: 700;
    color: var(--pink);
}

.service-price small {
    font-size: 0.9rem;
    font-weight: 400;
    color: var(--light-text);
}

.service-duration {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: #5a5a5a;
    font-weight: 500;
}

.service-duration i {
    color: var(--pink);
}

.service-stock {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 1rem;
    border-radius: 50px;
    font-size: 0.9rem;
    font-weight: 500;
    width: fit-content;
}

.stock-high {
    background: rgba(40, 167, 69, 0.1);
    color: #28a745;
}

.stock-medium {
    background: rgba(255, 193, 7, 0.1);
    color: #ffc107;
}

.stock-low {
    background: rgba(220, 53, 69, 0.1);
    color: #dc3545;
}

.service-footer {
    display: flex;
    gap: 1rem;
    margin-top: 1.5rem;
}

.service-footer .btn {
    flex: 1;
    text-align: center;
    padding: 0.8rem;
    border-radius: 15px;
    font-weight: 600;
    transition: all 0.3s;
    text-decoration: none;
    font-size: 0.95rem;
}

.btn-book {
    background: linear-gradient(to right, var(--pink), var(--light-pink));
    color: white;
    border: none;
}

.btn-book:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(255, 154, 162, 0.3);
}

.btn-details {
    background: transparent;
    border: 2px solid var(--pink);
    color: var(--pink);
}

.btn-details:hover {
    background: var(--pink);
    color: white;
}

/* Modal Styles */
.modal {
    display: none;
    position: fixed;
    z-index: 9999;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    overflow: auto;
    animation: fadeIn 0.3s ease;
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

.modal-content {
    background-color: white;
    margin: 3% auto;
    padding: 2.5rem;
    border-radius: 40px;
    width: 90%;
    max-width: 700px;
    position: relative;
    box-shadow: 0 30px 70px rgba(255, 154, 162, 0.2);
    animation: slideUp 0.4s ease;
}

@keyframes slideUp {
    from {
        transform: translateY(50px);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}

.close-modal {
    position: absolute;
    right: 25px;
    top: 20px;
    font-size: 2rem;
    font-weight: bold;
    color: #999;
    cursor: pointer;
    transition: color 0.3s;
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: #f5f5f5;
}

.close-modal:hover {
    color: var(--pink);
    background: #f0f0f0;
}

.modal-header {
    margin-bottom: 2rem;
    padding-bottom: 1.5rem;
    border-bottom: 2px solid #f0f0f0;
}

.modal-header h2 {
    font-size: 2.5rem;
    color: #5a5a5a;
    margin-bottom: 0.5rem;
    font-family: 'Playfair Display', serif;
}

.modal-category {
    display: inline-block;
    padding: 0.4rem 1.5rem;
    background: var(--pink);
    color: white;
    border-radius: 50px;
    font-size: 0.9rem;
    font-weight: 500;
    letter-spacing: 1px;
}

.modal-body {
    margin-bottom: 2rem;
}

.modal-description {
    font-size: 1.1rem;
    line-height: 1.8;
    color: var(--light-text);
    margin-bottom: 2rem;
    background: #fff9f4;
    padding: 1.5rem;
    border-radius: 20px;
}

.modal-details-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
    margin: 2rem 0;
}

.modal-detail-card {
    background: #fff9f4;
    border-radius: 20px;
    padding: 1.5rem;
    text-align: center;
}

.modal-detail-card i {
    font-size: 2rem;
    color: var(--pink);
    margin-bottom: 0.5rem;
}

.modal-detail-label {
    font-size: 0.9rem;
    color: var(--light-text);
    margin-bottom: 0.3rem;
}

.modal-detail-value {
    font-size: 1.3rem;
    font-weight: 600;
    color: #5a5a5a;
}

.modal-detail-value.price {
    color: var(--pink);
    font-size: 1.8rem;
}

.modal-benefits {
    background: linear-gradient(135deg, var(--peach) 0%, var(--lavender) 100%);
    padding: 1.5rem;
    border-radius: 20px;
    margin-top: 1.5rem;
}

.modal-benefits h4 {
    color: #5a5a5a;
    margin-bottom: 1rem;
    font-size: 1.2rem;
}

.modal-benefits ul {
    list-style: none;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 0.8rem;
}

.modal-benefits li {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: #5a5a5a;
}

.modal-benefits li i {
    color: var(--pink);
}

.modal-footer {
    display: flex;
    gap: 1rem;
    margin-top: 2rem;
}

.modal-footer .btn {
    flex: 1;
    text-align: center;
    padding: 1rem;
    border-radius: 15px;
    font-weight: 600;
    text-decoration: none;
}

/* Category Sections */
.category-section {
    margin-bottom: 4rem;
}

.category-title {
    font-size: 2.2rem;
    color: #5a5a5a;
    margin-bottom: 2rem;
    position: relative;
    padding-bottom: 1rem;
    font-family: 'Playfair Display', serif;
}

.category-title::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 60px;
    height: 4px;
    background: linear-gradient(to right, var(--pink), var(--light-lavender));
    border-radius: 2px;
}

/* Responsive */
@media (max-width: 768px) {
    .services-hero h1 {
        font-size: 2.8rem;
    }
    
    .services-hero p {
        font-size: 1.1rem;
    }
    
    .modal-content {
        margin: 5% auto;
        padding: 1.5rem;
    }
    
    .modal-header h2 {
        font-size: 2rem;
    }
    
    .modal-footer {
        flex-direction: column;
    }
    
    .service-footer {
        flex-direction: column;
    }
}

@media (max-width: 480px) {
    .services-hero h1 {
        font-size: 2.2rem;
    }
    
    .service-title {
        font-size: 1.4rem;
    }
    
    .service-price {
        font-size: 1.5rem;
    }
    
    .modal-details-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<!-- Hero Section -->
<section class="services-hero">
    <h1>Our Services</h1>
    <p>Discover our range of professional nail services designed to make you feel beautiful and pampered.</p>
</section>

<div class="container">
    <!-- Category Filters -->
    <div class="category-filters">
        <button class="filter-btn active" onclick="filterServices('all')">All Services</button>
        <button class="filter-btn" onclick="filterServices('manicure')">Manicure</button>
        <button class="filter-btn" onclick="filterServices('art')">Nail Art</button>
        <button class="filter-btn" onclick="filterServices('extensions')">Extensions</button>
        <button class="filter-btn" onclick="filterServices('addon')">Add-ons</button>
        <button class="filter-btn" onclick="filterServices('pedicure')">Pedicure</button>
    </div>

    <!-- Services Grid -->
    <div class="services-grid-modern" id="servicesGrid">
        <?php foreach ($services as $service): 
            // Determine stock status
            $stock_class = 'stock-high';
            $stock_text = 'In Stock';
            $stock_icon = 'fa-check-circle';
            
            if ($service['stock'] <= 0) {
                $stock_class = 'stock-low';
                $stock_text = 'Out of Stock';
                $stock_icon = 'fa-times-circle';
            } elseif ($service['stock'] <= 5) {
                $stock_class = 'stock-medium';
                $stock_text = 'Low Stock - ' . $service['stock'] . ' left';
                $stock_icon = 'fa-exclamation-circle';
            }
            
            // Set duration
            $duration = '60 min';
            switch($service['category']) {
                case 'extensions':
                    $duration = '90 min';
                    break;
                case 'art':
                    $duration = '75 min';
                    break;
            }
        ?>
        <div class="service-card-modern" data-category="<?php echo $service['category']; ?>" onclick="openServiceModal(<?php echo htmlspecialchars(json_encode($service)); ?>)">
            <?php if ($service['category'] == 'art'): ?>
                <div class="service-badge">Trending</div>
            <?php endif; ?>
            
            <div class="service-icon-wrapper">
                <div class="service-icon">
                    <?php
                    $icon = 'fa-spa';
                    switch($service['category']) {
                        case 'manicure': $icon = 'fa-hand-sparkles'; break;
                        case 'art': $icon = 'fa-palette'; break;
                        case 'extensions': $icon = 'fa-feather-alt'; break;
                        case 'addon': $icon = 'fa-sticker-mule'; break;
                        case 'pedicure': $icon = 'fa-foot'; break;
                    }
                    ?>
                    <i class="fas <?php echo $icon; ?>"></i>
                </div>
            </div>
            
            <span class="service-category"><?php echo ucfirst($service['category'] ?? 'Service'); ?></span>
            <h3 class="service-title"><?php echo htmlspecialchars($service['service_name']); ?></h3>
            <p class="service-description"><?php echo htmlspecialchars(substr($service['description'], 0, 100)) . '...'; ?></p>
            
            <div class="service-details">
                <span class="service-price">₱<?php echo number_format($service['price']); ?></span>
                <span class="service-duration">
                    <i class="fas fa-clock"></i> <?php echo $duration; ?>
                </span>
            </div>
            
            <div class="service-stock <?php echo $stock_class; ?>">
                <i class="fas <?php echo $stock_icon; ?>"></i>
                <span><?php echo $stock_text; ?></span>
            </div>
            
            <div class="service-footer">
                <button class="btn btn-book" onclick="event.stopPropagation(); window.location.href='booking.php?service=<?php echo $service['service_id']; ?>'">
                    Book Now
                </button>
                <button class="btn btn-details" onclick="event.stopPropagation(); openServiceModal(<?php echo htmlspecialchars(json_encode($service)); ?>)">
                    Details
                </button>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Service Details Modal -->
<div id="serviceModal" class="modal">
    <div class="modal-content">
        <span class="close-modal" onclick="closeServiceModal()">&times;</span>
        
        <div class="modal-header">
            <h2 id="modalTitle">Service Name</h2>
            <span id="modalCategory" class="modal-category">Category</span>
        </div>
        
        <div class="modal-body">
            <p id="modalDescription" class="modal-description"></p>
            
            <div class="modal-details-grid">
                <div class="modal-detail-card">
                    <i class="fas fa-tag"></i>
                    <div class="modal-detail-label">Price</div>
                    <div id="modalPrice" class="modal-detail-value price">₱0</div>
                </div>
                
                <div class="modal-detail-card">
                    <i class="fas fa-clock"></i>
                    <div class="modal-detail-label">Duration</div>
                    <div id="modalDuration" class="modal-detail-value">60 min</div>
                </div>
                
                <div class="modal-detail-card">
                    <i class="fas fa-boxes"></i>
                    <div class="modal-detail-label">Availability</div>
                    <div id="modalStock" class="modal-detail-value">In Stock</div>
                </div>
            </div>
            
            <div class="modal-benefits">
                <h4>What's Included:</h4>
                <ul>
                    <li><i class="fas fa-check-circle"></i> Professional Application</li>
                    <li><i class="fas fa-check-circle"></i> Premium Products</li>
                    <li><i class="fas fa-check-circle"></i> Aftercare Advice</li>
                    <li><i class="fas fa-check-circle"></i> Quality Guarantee</li>
                </ul>
            </div>
        </div>
        
        <div class="modal-footer">
            <a href="booking.php" id="modalBookBtn" class="btn btn-book">Book This Service</a>
            <button onclick="closeServiceModal()" class="btn btn-details">Close</button>
        </div>
    </div>
</div>

<script>
// Filter services by category
function filterServices(category) {
    const cards = document.querySelectorAll('.service-card-modern');
    const buttons = document.querySelectorAll('.filter-btn');
    
    // Update active button
    buttons.forEach(btn => {
        btn.classList.remove('active');
        if (btn.textContent.toLowerCase().includes(category) || 
            (category === 'all' && btn.textContent === 'All Services')) {
            btn.classList.add('active');
        }
    });
    
    // Filter cards
    cards.forEach(card => {
        if (category === 'all' || card.dataset.category === category) {
            card.style.display = 'block';
            setTimeout(() => {
                card.style.opacity = '1';
                card.style.transform = 'scale(1)';
            }, 10);
        } else {
            card.style.opacity = '0';
            card.style.transform = 'scale(0.8)';
            setTimeout(() => {
                card.style.display = 'none';
            }, 300);
        }
    });
}

// Modal Functions
function openServiceModal(service) {
    // Set modal content
    document.getElementById('modalTitle').textContent = service.service_name;
    document.getElementById('modalCategory').textContent = service.category ? service.category.charAt(0).toUpperCase() + service.category.slice(1) : 'Service';
    document.getElementById('modalDescription').textContent = service.description || 'Experience our premium service with professional application and long-lasting results.';
    document.getElementById('modalPrice').textContent = '₱' + Number(service.price).toLocaleString();
    
    // Set duration based on category
    let duration = '60 min';
    switch(service.category) {
        case 'extensions':
            duration = '90 min';
            break;
        case 'art':
            duration = '75 min';
            break;
    }
    document.getElementById('modalDuration').textContent = duration;
    
    // Set stock status
    const stockEl = document.getElementById('modalStock');
    if (service.stock > 0) {
        if (service.stock <= 5) {
            stockEl.textContent = 'Low Stock (' + service.stock + ' left)';
            stockEl.style.color = '#ffc107';
        } else {
            stockEl.textContent = 'In Stock (' + service.stock + ' available)';
            stockEl.style.color = '#28a745';
        }
    } else {
        stockEl.textContent = 'Out of Stock';
        stockEl.style.color = '#dc3545';
    }
    
    // Update book button link
    document.getElementById('modalBookBtn').href = 'booking.php?service=' + service.service_id;
    
    // Show modal
    document.getElementById('serviceModal').style.display = 'block';
    document.body.style.overflow = 'hidden';
}

function closeServiceModal() {
    document.getElementById('serviceModal').style.display = 'none';
    document.body.style.overflow = 'auto';
}

// Close modal when clicking outside
window.onclick = function(event) {
    const modal = document.getElementById('serviceModal');
    if (event.target == modal) {
        closeServiceModal();
    }
}

// Close modal with Escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeServiceModal();
    }
});

// Stop propagation when clicking on buttons
document.querySelectorAll('.service-footer .btn').forEach(btn => {
    btn.addEventListener('click', function(e) {
        e.stopPropagation();
    });
});

// Initialize all cards visible
document.addEventListener('DOMContentLoaded', function() {
    filterServices('all');
});
</script>

<?php
include 'includes/footer.php';
?>