<?php
// pricing.php - Pricing Page with Clickable Cards
require_once 'config/database.php';
require_once 'includes/functions.php';

$page_title = 'Pricing - Peachy Nails Studio';
$db = getDB();

// Get all services for pricing
$price_query = "SELECT * FROM services ORDER BY price";
$price_stmt = $db->prepare($price_query);
$price_stmt->execute();
$all_services = $price_stmt->fetchAll(PDO::FETCH_ASSOC);

// Get business hours for footer
$business_hours = getSetting('business_hours') ?: "Monday–Friday: 10:00 AM – 7:00 PM\nSaturday: 10:00 AM – 6:00 PM\nSunday: Closed";
$contact_number = getSetting('contact_number') ?: '09XX-XXX-XXXX';

include 'includes/header.php';
?>

<style>
/* Modern Pricing Page Styles */
.pricing-hero {
    background: linear-gradient(135deg, var(--peach) 0%, var(--light-pink) 100%);
    padding: 5rem 1.5rem;
    text-align: center;
    position: relative;
    overflow: hidden;
}

.pricing-hero::before {
    content: '';
    position: absolute;
    width: 300px;
    height: 300px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
    top: -150px;
    right: -150px;
}

.pricing-hero::after {
    content: '';
    position: absolute;
    width: 200px;
    height: 200px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
    bottom: -100px;
    left: -100px;
}

.pricing-hero h1 {
    font-size: 3.5rem;
    color: white;
    margin-bottom: 1rem;
    position: relative;
    z-index: 1;
    text-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.pricing-hero p {
    font-size: 1.3rem;
    color: rgba(255, 255, 255, 0.9);
    max-width: 700px;
    margin: 0 auto;
    position: relative;
    z-index: 1;
}

/* Pricing Grid */
.pricing-grid-modern {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 2rem;
    padding: 3rem 0;
}

.pricing-card {
    background: white;
    border-radius: 30px;
    padding: 2rem;
    box-shadow: 0 15px 35px rgba(255, 154, 162, 0.1);
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
    cursor: pointer;
    border: 1px solid rgba(255, 154, 162, 0.2);
}

.pricing-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 25px 45px rgba(255, 154, 162, 0.2);
    border-color: var(--pink);
}

.pricing-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 5px;
    background: linear-gradient(to right, var(--pink), var(--light-lavender));
    transform: scaleX(0);
    transition: transform 0.3s ease;
}

.pricing-card:hover::before {
    transform: scaleX(1);
}

.pricing-badge {
    position: absolute;
    top: 1.5rem;
    right: -2.5rem;
    background: var(--pink);
    color: white;
    padding: 0.5rem 3rem;
    transform: rotate(45deg);
    font-size: 0.9rem;
    font-weight: 500;
    box-shadow: 0 5px 10px rgba(255, 154, 162, 0.3);
}

.pricing-card-header {
    text-align: center;
    margin-bottom: 2rem;
    padding-bottom: 1.5rem;
    border-bottom: 2px dashed #f0f0f0;
}

.pricing-card-header h3 {
    font-size: 1.8rem;
    color: #5a5a5a;
    margin-bottom: 0.5rem;
}

.pricing-category {
    display: inline-block;
    padding: 0.3rem 1rem;
    background: rgba(255, 154, 162, 0.1);
    color: var(--pink);
    border-radius: 50px;
    font-size: 0.9rem;
    font-weight: 500;
}

.pricing-price {
    font-size: 2.5rem;
    font-weight: 700;
    color: var(--pink);
    margin: 1rem 0;
    line-height: 1;
}

.pricing-price small {
    font-size: 1rem;
    font-weight: 400;
    color: var(--light-text);
}

.pricing-features {
    list-style: none;
    margin: 2rem 0;
}

.pricing-features li {
    display: flex;
    align-items: center;
    gap: 0.8rem;
    padding: 0.8rem 0;
    border-bottom: 1px solid #f0f0f0;
    color: var(--dark-text);
}

.pricing-features li:last-child {
    border-bottom: none;
}

.pricing-features i {
    color: var(--pink);
    font-size: 1.1rem;
    width: 20px;
}

.pricing-stock {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    margin: 1.5rem 0;
    padding: 0.8rem;
    border-radius: 15px;
    font-weight: 500;
}

.stock-available {
    background: rgba(40, 167, 69, 0.1);
    color: #28a745;
}

.stock-low {
    background: rgba(255, 193, 7, 0.1);
    color: #ffc107;
}

.stock-unavailable {
    background: rgba(220, 53, 69, 0.1);
    color: #dc3545;
}

.pricing-card-footer {
    text-align: center;
    margin-top: 1.5rem;
}

.pricing-card-footer .btn {
    width: 100%;
    padding: 1rem;
    border-radius: 15px;
    background: linear-gradient(to right, var(--pink), var(--light-pink));
    color: white;
    font-weight: 600;
    transition: all 0.3s;
    border: none;
    cursor: pointer;
}

.pricing-card-footer .btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(255, 154, 162, 0.3);
}

/* Additional Services Section */
.additional-services {
    background: linear-gradient(135deg, #f9f9f9 0%, white 100%);
    padding: 4rem 2rem;
    border-radius: 50px;
    margin-top: 2rem;
}

.additional-title {
    text-align: center;
    font-size: 2rem;
    color: #5a5a5a;
    margin-bottom: 2rem;
}

.additional-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1.5rem;
    max-width: 800px;
    margin: 0 auto;
}

.additional-item {
    background: white;
    border-radius: 20px;
    padding: 1.5rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 10px 20px rgba(0,0,0,0.03);
    transition: all 0.3s;
    border: 1px solid #f0f0f0;
}

.additional-item:hover {
    transform: translateX(5px);
    border-color: var(--pink);
    box-shadow: 0 10px 25px rgba(255, 154, 162, 0.1);
}

.additional-item span {
    font-size: 1.1rem;
    color: #5a5a5a;
}

.additional-item strong {
    color: var(--pink);
    font-size: 1.2rem;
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
    box-shadow: 0 30px 70px rgba(0, 0, 0, 0.2);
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
    background: #f9f9f9;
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
    background: #f9f9f9;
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
}

.btn-primary {
    background: linear-gradient(to right, var(--pink), var(--light-pink));
    color: white;
    border: none;
}

.btn-outline {
    background: transparent;
    border: 2px solid var(--pink);
    color: var(--pink);
}

/* Responsive */
@media (max-width: 768px) {
    .pricing-hero h1 {
        font-size: 2.5rem;
    }
    
    .pricing-hero p {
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
    
    .additional-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 480px) {
    .pricing-card-header h3 {
        font-size: 1.5rem;
    }
    
    .pricing-price {
        font-size: 2rem;
    }
    
    .additional-item {
        flex-direction: column;
        gap: 0.5rem;
        text-align: center;
    }
}
</style>

<!-- Hero Section -->
<section class="pricing-hero">
    <h1>Price Guide</h1>
    <p>Transparent pricing with no hidden fees. Quality service at affordable rates.</p>
</section>

<div class="container">
    <!-- Main Services Grid -->
    <div class="pricing-grid-modern">
        <?php foreach ($all_services as $service): 
            // Determine stock status
            $stock_status = 'available';
            $stock_text = 'Available';
            $stock_icon = 'fa-check-circle';
            
            if ($service['stock'] <= 0) {
                $stock_status = 'unavailable';
                $stock_text = 'Out of Stock';
                $stock_icon = 'fa-times-circle';
            } elseif ($service['stock'] <= 5) {
                $stock_status = 'low';
                $stock_text = 'Low Stock - ' . $service['stock'] . ' left';
                $stock_icon = 'fa-exclamation-circle';
            }
            
            // Determine if popular (you can set criteria)
            $is_popular = ($service['price'] < 800 && $service['stock'] > 10) ? true : false;
        ?>
        <div class="pricing-card" onclick="openPricingModal(<?php echo htmlspecialchars(json_encode($service)); ?>)">
            <?php if ($is_popular): ?>
                <div class="pricing-badge">Popular</div>
            <?php endif; ?>
            
            <div class="pricing-card-header">
                <h3><?php echo htmlspecialchars($service['service_name']); ?></h3>
                <span class="pricing-category"><?php echo ucfirst($service['category'] ?? 'Service'); ?></span>
                <div class="pricing-price">
                    ₱<?php echo number_format($service['price']); ?>
                    <?php if ($service['category'] == 'addon'): ?>
                        <small>add-on</small>
                    <?php endif; ?>
                </div>
            </div>
            
            <ul class="pricing-features">
                <li>
                    <i class="fas fa-clock"></i>
                    <span>
                        <?php 
                        $duration = '60 mins';
                        switch($service['category']) {
                            case 'extensions': $duration = '90 mins'; break;
                            case 'art': $duration = '75 mins'; break;
                        }
                        echo $duration;
                        ?>
                    </span>
                </li>
                <li>
                    <i class="fas fa-hand-sparkles"></i>
                    <span>Professional Application</span>
                </li>
                <li>
                    <i class="fas fa-shield-alt"></i>
                    <span>Long-lasting Results</span>
                </li>
            </ul>
            
            <div class="pricing-stock stock-<?php echo $stock_status; ?>">
                <i class="fas <?php echo $stock_icon; ?>"></i>
                <span><?php echo $stock_text; ?></span>
            </div>
            
            <div class="pricing-card-footer">
                <button class="btn" onclick="event.stopPropagation(); window.location.href='booking.php?service=<?php echo $service['service_id']; ?>'">
                    Book Now
                </button>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    
    <!-- Additional Services -->
    <div class="additional-services">
        <h3 class="additional-title">Additional Services</h3>
        <div class="additional-grid">
            <div class="additional-item">
                <span>Nail Repair (per nail)</span>
                <strong>₱150</strong>
            </div>
            <div class="additional-item">
                <span>Removal from other salon</span>
                <strong>₱300</strong>
            </div>
            <div class="additional-item">
                <span>Nail Art - Simple Design</span>
                <strong>+₱200</strong>
            </div>
            <div class="additional-item">
                <span>Nail Art - Complex Design</span>
                <strong>+₱500</strong>
            </div>
        </div>
    </div>
    
    <!-- Payment Methods -->
    <div style="text-align: center; margin: 3rem 0; padding: 2rem; background: white; border-radius: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.03);">
        <h3 style="color: #5a5a5a; margin-bottom: 1.5rem;">We Accept</h3>
        <div style="display: flex; gap: 2rem; justify-content: center; flex-wrap: wrap;">
            <div style="display: flex; align-items: center; gap: 0.5rem;">
                <i class="fas fa-money-bill-wave" style="color: var(--pink); font-size: 1.5rem;"></i>
                <span>Cash</span>
            </div>
            <div style="display: flex; align-items: center; gap: 0.5rem;">
                <i class="fas fa-mobile-alt" style="color: var(--pink); font-size: 1.5rem;"></i>
                <span>GCash</span>
            </div>
            <div style="display: flex; align-items: center; gap: 0.5rem;">
                <i class="fas fa-mobile-alt" style="color: var(--pink); font-size: 1.5rem;"></i>
                <span>Maya</span>
            </div>
            <div style="display: flex; align-items: center; gap: 0.5rem;">
                <i class="fas fa-university" style="color: var(--pink); font-size: 1.5rem;"></i>
                <span>Bank Transfer</span>
            </div>
        </div>
    </div>
    
    <!-- Note -->
    <p class="price-note" style="text-align: center; color: var(--light-text); font-style: italic; margin-bottom: 3rem;">
        * Final price may vary depending on design complexity and nail length.
    </p>
</div>

<!-- Service Details Modal -->
<div id="serviceModal" class="modal">
    <div class="modal-content">
        <span class="close-modal" onclick="closePricingModal()">&times;</span>
        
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
                    <div id="modalDuration" class="modal-detail-value">60 mins</div>
                </div>
                
                <div class="modal-detail-card">
                    <i class="fas fa-boxes"></i>
                    <div class="modal-detail-label">Availability</div>
                    <div id="modalStock" class="modal-detail-value">In Stock</div>
                </div>
            </div>
            
            <div style="background: linear-gradient(135deg, var(--peach) 0%, var(--light-lavender) 100%); padding: 1.5rem; border-radius: 20px; text-align: center; margin-top: 1.5rem;">
                <p style="color: #5a5a5a; font-weight: 500;">
                    <i class="fas fa-gem"></i> 
                    Includes professional application and quality assurance
                </p>
            </div>
        </div>
        
        <div class="modal-footer">
            <a href="booking.php" id="modalBookBtn" class="btn btn-primary">Book This Service</a>
            <button onclick="closePricingModal()" class="btn btn-outline">Close</button>
        </div>
    </div>
</div>

<script>
// Modal Functions
function openPricingModal(service) {
    // Set modal content
    document.getElementById('modalTitle').textContent = service.service_name;
    document.getElementById('modalCategory').textContent = service.category ? service.category.charAt(0).toUpperCase() + service.category.slice(1) : 'Service';
    document.getElementById('modalDescription').textContent = service.description || 'Experience our premium service with professional application and long-lasting results.';
    document.getElementById('modalPrice').textContent = '₱' + Number(service.price).toLocaleString();
    
    // Set duration based on category
    let duration = '60 mins';
    switch(service.category) {
        case 'extensions':
            duration = '90 mins';
            break;
        case 'art':
            duration = '75 mins';
            break;
        case 'manicure':
            duration = '60 mins';
            break;
        case 'pedicure':
            duration = '60 mins';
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

function closePricingModal() {
    document.getElementById('serviceModal').style.display = 'none';
    document.body.style.overflow = 'auto';
}

// Close modal when clicking outside
window.onclick = function(event) {
    const modal = document.getElementById('serviceModal');
    if (event.target == modal) {
        closePricingModal();
    }
}

// Close modal with Escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closePricingModal();
    }
});

// Stop propagation when clicking on book button to prevent card click
document.querySelectorAll('.pricing-card-footer .btn').forEach(btn => {
    btn.addEventListener('click', function(e) {
        e.stopPropagation();
    });
});
</script>

<?php
include 'includes/footer.php';
?>