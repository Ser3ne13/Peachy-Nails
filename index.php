<?php
// index.php - Home Page with Clickable Services
require_once 'config/database.php';
require_once 'includes/functions.php';

$page_title = 'Home - Peachy Nails Studio';
$db = getDB();

// Get studio settings
$studio_name = getSetting('studio_name') ?: 'Peachy Nails Studio';
$contact_number = getSetting('contact_number') ?: '09XX-XXX-XXXX';

// Get services for featured section - 4 services for 2x2 grid
$services_query = "SELECT * FROM services ORDER BY service_id LIMIT 4";
$services_stmt = $db->prepare($services_query);
$services_stmt->execute();
$services = $services_stmt->fetchAll(PDO::FETCH_ASSOC);

include 'includes/header.php';
?>

<style>
/* Modal Styles - Copy from services.php */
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
    margin: 5% auto;
    padding: 2.5rem;
    border-radius: 30px;
    width: 90%;
    max-width: 600px;
    position: relative;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
    animation: slideIn 0.3s ease;
}

@keyframes slideIn {
    from {
        transform: translateY(-50px);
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
}

.close-modal:hover {
    color: var(--pink);
}

.modal-header {
    margin-bottom: 2rem;
    padding-bottom: 1rem;
    border-bottom: 2px solid #f0f0f0;
}

.modal-header h2 {
    font-size: 2.2rem;
    color: #5a5a5a;
    margin-bottom: 0.5rem;
}

.modal-category {
    display: inline-block;
    padding: 0.3rem 1rem;
    background: rgba(255, 154, 162, 0.1);
    color: var(--pink);
    border-radius: 50px;
    font-size: 0.9rem;
    font-weight: 500;
}

.modal-body {
    margin-bottom: 2rem;
}

.modal-description {
    font-size: 1.1rem;
    line-height: 1.8;
    color: var(--light-text);
    margin-bottom: 2rem;
}

.modal-details {
    background-color: #f9f9f9;
    border-radius: 20px;
    padding: 1.5rem;
    margin-bottom: 1.5rem;
}

.detail-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.8rem 0;
    border-bottom: 1px solid #eee;
}

.detail-row:last-child {
    border-bottom: none;
}

.detail-label {
    font-weight: 500;
    color: #5a5a5a;
}

.detail-value {
    font-size: 1.2rem;
    font-weight: 600;
}

.detail-value.price {
    color: var(--pink);
}

.detail-value.stock {
    color: #28a745;
}

.detail-value.stock.low {
    color: #dc3545;
}

.modal-footer {
    display: flex;
    gap: 1rem;
    margin-top: 2rem;
}

.modal-footer .btn {
    flex: 1;
    text-align: center;
}

.service-card {
    cursor: pointer;
    transition: all 0.3s ease;
}

.service-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(255, 154, 162, 0.2);
}

/* Responsive */
@media (max-width: 768px) {
    .modal-content {
        margin: 10% auto;
        padding: 1.5rem;
        width: 95%;
    }
    
    .modal-header h2 {
        font-size: 1.8rem;
    }
    
    .modal-footer {
        flex-direction: column;
    }
}
</style>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-content">
        <h1>Peachy Nails Studio</h1>
        <div class="tagline">Soft, pretty nails made with love</div>
        <p>Welcome to Quezon City's premier Korean-style nail salon. We specialize in gentle, beautiful nail art that enhances your natural beauty while keeping your nails healthy and strong.</p>
        <a href="booking.php" class="btn">Book an Appointment</a>
    </div>
</section>

<!-- Featured Services Preview - Clickable Cards -->
<section class="services-section">
    <div class="container">
        <h2>Our Services</h2>
        <div class="services-grid">
            <?php foreach ($services as $service): ?>
            <div class="service-card" onclick="openServiceModal(<?php echo htmlspecialchars(json_encode($service)); ?>)">
                <div class="service-icon">
                    <?php
                    $icon = 'fa-spa';
                    switch($service['category']) {
                        case 'manicure': $icon = 'fa-hand-sparkles'; break;
                        case 'art': $icon = 'fa-palette'; break;
                        case 'extensions': $icon = 'fa-feather-alt'; break;
                        case 'addon': $icon = 'fa-sticker-mule'; break;
                        case 'pedicure': $icon = 'fa-foot'; break;
                        default: $icon = 'fa-spa';
                    }
                    ?>
                    <i class="fas <?php echo $icon; ?>"></i>
                </div>
                <h3><?php echo htmlspecialchars($service['service_name']); ?></h3>
                <p><?php echo htmlspecialchars(substr($service['description'], 0, 80)) . '...'; ?></p>
                <p style="color: var(--pink); font-weight: 600; margin-top: 0.5rem;">
                    ₱<?php echo number_format($service['price']); ?>
                </p>
                <div style="margin-top: 0.5rem; text-align: center; color: var(--pink); font-size: 0.9rem;">
                    <i class="fas fa-info-circle"></i> Click for details
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div style="text-align: center; margin-top: 2rem;">
            <a href="services.php" class="btn">View All Services</a>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="artist-section" style="background-color: var(--lavender);">
    <div class="container" style="text-align: center;">
        <h2>Ready for a Peachy Treat?</h2>
        <p style="font-size: 1.2rem; margin-bottom: 2rem;">Book your appointment today and experience the best Korean-style nail art in Quezon City.</p>
        <a href="booking.php" class="btn" style="font-size: 1.2rem; padding: 1rem 3rem;">✨ Book Now</a>
    </div>
</section>

<!-- Service Details Modal (same as services.php) -->
<div id="serviceModal" class="modal">
    <div class="modal-content">
        <span class="close-modal" onclick="closeServiceModal()">&times;</span>
        
        <div class="modal-header">
            <h2 id="modalTitle">Service Name</h2>
            <span id="modalCategory" class="modal-category">Category</span>
        </div>
        
        <div class="modal-body">
            <p id="modalDescription" class="modal-description"></p>
            
            <div class="modal-details">
                <div class="detail-row">
                    <span class="detail-label">Price:</span>
                    <span id="modalPrice" class="detail-value price">₱0</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Duration:</span>
                    <span id="modalDuration" class="detail-value">60 minutes</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Availability:</span>
                    <span id="modalStock" class="detail-value stock">In Stock</span>
                </div>
            </div>
            
            <p style="color: var(--light-text); font-size: 0.95rem; margin-top: 1rem;">
                <i class="fas fa-clock"></i> Session typically lasts 60-90 minutes
            </p>
        </div>
        
        <div class="modal-footer">
            <a href="booking.php" id="modalBookBtn" class="btn btn-primary">Book This Service</a>
            <button onclick="closeServiceModal()" class="btn" style="background: #f0f0f0; color: #666;">Close</button>
        </div>
    </div>
</div>

<script>
// Service Modal Functions (same as services.php)
function openServiceModal(service) {
    // Set modal content
    document.getElementById('modalTitle').textContent = service.service_name;
    document.getElementById('modalCategory').textContent = service.category ? service.category.charAt(0).toUpperCase() + service.category.slice(1) : 'General';
    document.getElementById('modalDescription').textContent = service.description || 'No description available.';
    document.getElementById('modalPrice').textContent = '₱' + Number(service.price).toLocaleString();
    
    // Set duration based on category
    let duration = '60 minutes';
    switch(service.category) {
        case 'extensions':
            duration = '90 minutes';
            break;
        case 'art':
            duration = '75 minutes';
            break;
        case 'manicure':
            duration = '60 minutes';
            break;
        case 'pedicure':
            duration = '60 minutes';
            break;
    }
    document.getElementById('modalDuration').textContent = duration;
    
    // Set stock status
    const stockEl = document.getElementById('modalStock');
    if (service.stock > 0) {
        stockEl.textContent = 'In Stock (' + service.stock + ' available)';
        stockEl.className = 'detail-value stock';
    } else {
        stockEl.textContent = 'Out of Stock';
        stockEl.className = 'detail-value stock low';
    }
    
    // Update book button link
    document.getElementById('modalBookBtn').href = 'booking.php?service=' + service.service_id;
    
    // Show modal
    document.getElementById('serviceModal').style.display = 'block';
    
    // Prevent scrolling on body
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
</script>

<?php
include 'includes/footer.php';
?>