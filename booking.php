<?php
// booking.php - Booking Page (PEACHY COLORS ONLY)
require_once 'config/database.php';
require_once 'includes/functions.php';

$page_title = 'Book Appointment - Peachy Nails Studio';
$db = getDB();

// Get selected service if any
$selected_service = isset($_GET['service']) ? intval($_GET['service']) : 0;

// Get business hours for footer
$business_hours = getSetting('business_hours') ?: "Monday–Friday: 10:00 AM – 7:00 PM\nSaturday: 10:00 AM – 6:00 PM\nSunday: Closed";
$contact_number = getSetting('contact_number') ?: '09XX-XXX-XXXX';

include 'includes/header.php';
?>

<style>
/* Booking Page Styles - PURE PEACHY COLORS */
.booking-hero {
    background: linear-gradient(135deg, var(--pink) 0%, var(--light-pink) 100%);
    padding: 5rem 1.5rem;
    text-align: center;
    position: relative;
    overflow: hidden;
}

.booking-hero::before {
    content: '';
    position: absolute;
    width: 400px;
    height: 400px;
    background: rgba(255, 255, 255, 0.15);
    border-radius: 50%;
    top: -200px;
    right: -200px;
}

.booking-hero::after {
    content: '';
    position: absolute;
    width: 300px;
    height: 300px;
    background: rgba(255, 255, 255, 0.15);
    border-radius: 50%;
    bottom: -150px;
    left: -150px;
}

.booking-hero h1 {
    font-size: 4rem;
    color: white;
    margin-bottom: 1rem;
    position: relative;
    z-index: 1;
    text-shadow: 0 2px 15px rgba(255, 154, 162, 0.3);
    font-family: 'Playfair Display', serif;
}

.booking-hero p {
    font-size: 1.3rem;
    color: rgba(255, 255, 255, 0.95);
    max-width: 700px;
    margin: 0 auto;
    position: relative;
    z-index: 1;
}

/* Booking Container */
.booking-container-modern {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 2.5rem;
    max-width: 1200px;
    margin: 4rem auto;
    padding: 0 1.5rem;
}

/* Booking Form */
.booking-form-wrapper {
    background: white;
    border-radius: 40px;
    padding: 3rem;
    box-shadow: 0 20px 40px rgba(255, 154, 162, 0.1);
    border: 1px solid rgba(255, 154, 162, 0.1);
}

.booking-form-wrapper h2 {
    font-size: 2rem;
    color: #5a5a5a;
    margin-bottom: 2rem;
    font-family: 'Playfair Display', serif;
    position: relative;
    padding-bottom: 1rem;
}

.booking-form-wrapper h2::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 60px;
    height: 4px;
    background: linear-gradient(to right, var(--pink), var(--light-lavender));
    border-radius: 2px;
}

.booking-form .form-group {
    margin-bottom: 1.8rem;
}

.booking-form .form-group label {
    display: block;
    margin-bottom: 0.6rem;
    font-weight: 500;
    color: #5a5a5a;
    font-size: 1rem;
}

.booking-form .form-group label i {
    color: var(--pink);
    margin-right: 0.5rem;
}

.booking-form .form-control {
    width: 100%;
    padding: 1rem 1.2rem;
    border: 2px solid #f0f0f0;
    border-radius: 20px;
    font-family: 'Poppins', sans-serif;
    font-size: 1rem;
    transition: all 0.3s ease;
    background: #f9f9f9;
}

.booking-form .form-control:focus {
    outline: none;
    border-color: var(--pink);
    background: white;
    box-shadow: 0 5px 15px rgba(255, 154, 162, 0.1);
}

.booking-form .form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
}

.booking-form textarea.form-control {
    resize: vertical;
    min-height: 120px;
}

.booking-form .btn-submit {
    width: 100%;
    padding: 1.2rem;
    background: linear-gradient(to right, var(--pink), var(--light-pink));
    color: white;
    border: none;
    border-radius: 30px;
    font-weight: 600;
    font-size: 1.1rem;
    cursor: pointer;
    transition: all 0.3s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
}

.booking-form .btn-submit:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 30px rgba(255, 154, 162, 0.3);
}

.booking-form .btn-submit i {
    font-size: 1.2rem;
}

.required-field {
    color: var(--light-text);
    font-size: 0.9rem;
    margin-top: 0.3rem;
    margin-bottom: 1.5rem;
}

.required-field i {
    color: var(--pink);
    font-size: 0.7rem;
}

/* Sidebar Info */
.booking-sidebar {
    display: flex;
    flex-direction: column;
    gap: 2rem;
}

.info-card {
    background: white;
    border-radius: 30px;
    padding: 2rem;
    box-shadow: 0 20px 40px rgba(255, 154, 162, 0.1);
    border: 1px solid rgba(255, 154, 162, 0.1);
}

.info-card h3 {
    font-size: 1.5rem;
    color: #5a5a5a;
    margin-bottom: 1.5rem;
    font-family: 'Playfair Display', serif;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.info-card h3 i {
    color: var(--pink);
}

.info-list {
    list-style: none;
}

.info-list li {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem 0;
    border-bottom: 1px solid #f5f5f5;
}

.info-list li:last-child {
    border-bottom: none;
}

.info-list li i {
    color: var(--pink);
    font-size: 1.2rem;
    width: 25px;
}

.info-list li span {
    color: var(--light-text);
}

.info-list li strong {
    color: #5a5a5a;
    margin-left: auto;
}

/* Service Preview */
.service-preview {
    background: linear-gradient(135deg, var(--peach) 0%, var(--light-pink) 100%);
    border-radius: 30px;
    padding: 2rem;
    color: white;
}

.service-preview h4 {
    font-size: 1.2rem;
    margin-bottom: 1rem;
    opacity: 0.9;
    font-weight: 400;
}

.service-preview .service-name {
    font-size: 1.8rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
    font-family: 'Playfair Display', serif;
}

.service-preview .service-price {
    font-size: 2.2rem;
    font-weight: 700;
    margin-bottom: 1rem;
}

.service-preview .service-price small {
    font-size: 1rem;
    font-weight: 400;
    opacity: 0.9;
}

.service-preview .service-duration {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 1rem;
    opacity: 0.9;
}

.service-preview .service-duration i {
    font-size: 1.2rem;
}

/* Contact Info */
.contact-info {
    background: linear-gradient(135deg, var(--pink) 0%, var(--light-pink) 100%);
    border-radius: 30px;
    padding: 2rem;
    color: white;
}

.contact-info h3 {
    font-size: 1.5rem;
    color: white;
    margin-bottom: 1.5rem;
    font-family: 'Playfair Display', serif;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.contact-info h3 i {
    color: white;
}

.contact-details {
    display: flex;
    flex-direction: column;
    gap: 1.2rem;
}

.contact-item {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.contact-item i {
    font-size: 1.3rem;
    width: 25px;
}

.contact-item span {
    font-size: 1rem;
    opacity: 0.95;
}

/* Success Message */
.success-message-modern {
    text-align: center;
    padding: 3rem;
    background: white;
    border-radius: 40px;
    box-shadow: 0 20px 40px rgba(255, 154, 162, 0.1);
    max-width: 600px;
    margin: 2rem auto;
}

.success-icon {
    font-size: 5rem;
    color: var(--light-lavender);
    margin-bottom: 1.5rem;
}

.success-message-modern h3 {
    font-size: 2rem;
    color: #5a5a5a;
    margin-bottom: 1rem;
    font-family: 'Playfair Display', serif;
}

.success-message-modern p {
    color: var(--light-text);
    font-size: 1.1rem;
    margin-bottom: 0.8rem;
    line-height: 1.6;
}

.success-message-modern .btn {
    margin-top: 2rem;
    display: inline-block;
    padding: 1rem 2.5rem;
    background: linear-gradient(to right, var(--pink), var(--light-pink));
    color: white;
    text-decoration: none;
    border-radius: 30px;
    font-weight: 600;
    transition: all 0.3s;
}

.success-message-modern .btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(255, 154, 162, 0.3);
}

/* Responsive */
@media (max-width: 768px) {
    .booking-hero h1 {
        font-size: 2.8rem;
    }
    
    .booking-container-modern {
        grid-template-columns: 1fr;
    }
    
    .booking-form-wrapper {
        padding: 2rem;
    }
    
    .booking-form .form-row {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 480px) {
    .booking-hero h1 {
        font-size: 2.2rem;
    }
    
    .booking-form-wrapper h2 {
        font-size: 1.6rem;
    }
    
    .info-card {
        padding: 1.5rem;
    }
}
</style>

<!-- Hero Section -->
<section class="booking-hero">
    <h1>Book Your Appointment</h1>
    <p>Fill out the form below and we'll confirm your appointment within 24 hours.</p>
</section>

<div class="booking-container-modern">
    <!-- Booking Form -->
    <div class="booking-form-wrapper">
        <h2>Appointment Details</h2>
        
        <form id="booking-form" class="booking-form">
            <div class="form-group">
                <label for="full-name">
                    <i class="fas fa-user"></i> Full Name <span style="color: var(--pink);">*</span>
                </label>
                <input type="text" id="full-name" class="form-control" placeholder="Enter your full name" required>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="phone">
                        <i class="fas fa-phone"></i> Phone <span style="color: var(--pink);">*</span>
                    </label>
                    <input type="tel" id="phone" class="form-control" placeholder="0917-123-4567" required>
                </div>
                
                <div class="form-group">
                    <label for="email">
                        <i class="fas fa-envelope"></i> Email <span style="color: var(--pink);">*</span>
                    </label>
                    <input type="email" id="email" class="form-control" placeholder="your@email.com" required>
                </div>
            </div>
            
            <div class="form-group">
                <label for="service">
                    <i class="fas fa-spa"></i> Select Service <span style="color: var(--pink);">*</span>
                </label>
                <select id="service" class="form-control" required>
                    <option value="" disabled <?php echo $selected_service == 0 ? 'selected' : ''; ?>>Choose a service</option>
                    <?php
                    $service_options = $db->prepare("SELECT * FROM services ORDER BY price");
                    $service_options->execute();
                    while ($s = $service_options->fetch(PDO::FETCH_ASSOC)):
                    ?>
                    <option value="<?php echo $s['service_id']; ?>" <?php echo $selected_service == $s['service_id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($s['service_name']); ?> - ₱<?php echo number_format($s['price']); ?>
                    </option>
                    <?php endwhile; ?>
                </select>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="date">
                        <i class="fas fa-calendar"></i> Preferred Date <span style="color: var(--pink);">*</span>
                    </label>
                    <input type="date" id="date" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="time">
                        <i class="fas fa-clock"></i> Preferred Time <span style="color: var(--pink);">*</span>
                    </label>
                    <select id="time" class="form-control" required>
                        <option value="" disabled selected>Select time</option>
                        <option value="10:00">10:00 AM</option>
                        <option value="11:00">11:00 AM</option>
                        <option value="12:00">12:00 PM</option>
                        <option value="13:00">1:00 PM</option>
                        <option value="14:00">2:00 PM</option>
                        <option value="15:00">3:00 PM</option>
                        <option value="16:00">4:00 PM</option>
                        <option value="17:00">5:00 PM</option>
                        <option value="18:00">6:00 PM</option>
                    </select>
                </div>
            </div>
            
            <div class="form-group">
                <label for="notes">
                    <i class="fas fa-pen"></i> Special Requests
                </label>
                <textarea id="notes" class="form-control" placeholder="Please describe any specific design requests or nail concerns..."></textarea>
            </div>
            
            <div class="required-field">
                <i class="fas fa-asterisk"></i> Required fields
            </div>
            
            <button type="submit" class="btn-submit">
                <i class="fas fa-calendar-check"></i>
                Reserve My Slot
            </button>
        </form>
        
        <div id="success-message" style="display: none;" class="success-message-modern">
            <div class="success-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <h3>Thank You!</h3>
            <p>Your booking request has been received.</p>
            <p>We'll contact you within 24 hours to confirm your appointment.</p>
            <p style="font-size: 0.95rem; color: var(--light-text); margin-top: 1.5rem;">
                <i class="fas fa-phone-alt"></i> Need immediate assistance? Call us at <strong style="color: var(--pink);"><?php echo $contact_number; ?></strong>
            </p>
            <a href="index.php" class="btn">Return to Home</a>
        </div>
    </div>
    
    <!-- Sidebar -->
    <div class="booking-sidebar">
        <!-- Service Preview (will be updated via JS) -->
        <div class="service-preview" id="servicePreview" style="display: none;">
            <h4>Selected Service</h4>
            <div class="service-name" id="previewServiceName">-</div>
            <div class="service-price" id="previewServicePrice">-</div>
            <div class="service-duration" id="previewServiceDuration">
                <i class="fas fa-clock"></i>
                <span>60 minutes</span>
            </div>
        </div>
        
        <!-- Business Hours -->
        <div class="info-card">
            <h3><i class="fas fa-clock"></i> Business Hours</h3>
            <ul class="info-list">
                <?php
                $hours = explode("\n", $business_hours);
                foreach ($hours as $hour):
                    if (trim($hour)):
                        $parts = explode(':', $hour, 2);
                ?>
                <li>
                    <i class="fas fa-calendar-day"></i>
                    <span><?php echo htmlspecialchars(trim($parts[0])); ?>:</span>
                    <strong><?php echo htmlspecialchars(trim($parts[1] ?? '')); ?></strong>
                </li>
                <?php
                    endif;
                endforeach;
                ?>
            </ul>
        </div>
        
        <!-- Why Choose Us -->
        <div class="info-card">
            <h3><i class="fas fa-star"></i> Why Choose Us</h3>
            <ul class="info-list">
                <li>
                    <i class="fas fa-check-circle"></i>
                    <span>Korean-trained artist</span>
                </li>
                <li>
                    <i class="fas fa-check-circle"></i>
                    <span>Gentle on natural nails</span>
                </li>
                <li>
                    <i class="fas fa-check-circle"></i>
                    <span>Long-lasting results</span>
                </li>
                <li>
                    <i class="fas fa-check-circle"></i>
                    <span>Relaxing experience</span>
                </li>
            </ul>
        </div>
        
        <!-- Contact Info -->
        <div class="contact-info">
            <h3><i class="fas fa-phone-alt"></i> Contact Us</h3>
            <div class="contact-details">
                <div class="contact-item">
                    <i class="fas fa-phone"></i>
                    <span><?php echo $contact_number; ?></span>
                </div>
                <div class="contact-item">
                    <i class="fas fa-envelope"></i>
                    <span>hello@peachynails.com</span>
                </div>
                <div class="contact-item">
                    <i class="fab fa-viber"></i>
                    <span>Viber: <?php echo $contact_number; ?></span>
                </div>
                <div class="contact-item">
                    <i class="fab fa-instagram"></i>
                    <span>@peachynails</span>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Set minimum date for booking to today
const dateInput = document.getElementById('date');
if (dateInput) {
    const today = new Date().toISOString().split('T')[0];
    dateInput.setAttribute('min', today);
    
    // Set max date to 30 days from now
    const nextMonth = new Date();
    nextMonth.setDate(nextMonth.getDate() + 30);
    const maxDate = nextMonth.toISOString().split('T')[0];
    dateInput.setAttribute('max', maxDate);
}

// Service preview functionality
const serviceSelect = document.getElementById('service');
const servicePreview = document.getElementById('servicePreview');
const previewServiceName = document.getElementById('previewServiceName');
const previewServicePrice = document.getElementById('previewServicePrice');
const previewServiceDuration = document.getElementById('previewServiceDuration');

// Service data from PHP (you'll need to pass this)
const services = <?php
$services_data = [];
$service_options = $db->prepare("SELECT * FROM services");
$service_options->execute();
while ($s = $service_options->fetch(PDO::FETCH_ASSOC)) {
    $services_data[] = $s;
}
echo json_encode($services_data);
?>;

serviceSelect.addEventListener('change', function() {
    const selectedId = parseInt(this.value);
    const service = services.find(s => s.service_id === selectedId);
    
    if (service) {
        previewServiceName.textContent = service.service_name;
        previewServicePrice.textContent = '₱' + Number(service.price).toLocaleString();
        
        // Set duration based on category
        let duration = '60 minutes';
        switch(service.category) {
            case 'extensions':
                duration = '90 minutes';
                break;
            case 'art':
                duration = '75 minutes';
                break;
        }
        previewServiceDuration.innerHTML = `<i class="fas fa-clock"></i> <span>${duration}</span>`;
        
        servicePreview.style.display = 'block';
    } else {
        servicePreview.style.display = 'none';
    }
});

// If service is pre-selected from URL, trigger the change event
if (<?php echo $selected_service; ?> > 0) {
    setTimeout(() => {
        serviceSelect.dispatchEvent(new Event('change'));
    }, 100);
}

// Booking Form Submission
const bookingForm = document.getElementById('booking-form');
if (bookingForm) {
    bookingForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Show loading state
        const submitBtn = this.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
        submitBtn.disabled = true;
        
        // Get form values
        const name = document.getElementById('full-name').value;
        const phone = document.getElementById('phone').value;
        const email = document.getElementById('email').value;
        const serviceSelect = document.getElementById('service');
        const service = serviceSelect.value;
        const serviceText = serviceSelect.options[serviceSelect.selectedIndex].text;
        const date = document.getElementById('date').value;
        const time = document.getElementById('time').value;
        const notes = document.getElementById('notes').value;
        
        // Validate date (not in past)
        const selectedDate = new Date(date);
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        
        if (selectedDate < today) {
            alert('Please select a future date');
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
            return;
        }
        
        // Send to server via AJAX
        fetch('includes/submit_booking.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                name: name,
                phone: phone,
                email: email,
                service: service,
                service_text: serviceText,
                date: date,
                time: time,
                notes: notes
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Hide form, show success message
                document.querySelector('.booking-form-wrapper').style.display = 'none';
                const successMsg = document.getElementById('success-message');
                successMsg.style.display = 'block';
                
                // Add appointment ID to success message if available
                if (data.appointment_id) {
                    const p = document.createElement('p');
                    p.innerHTML = `<small>Reference #: APP-${data.appointment_id}</small>`;
                    p.style.marginTop = '1rem';
                    p.style.color = 'var(--light-text)';
                    successMsg.insertBefore(p, successMsg.querySelector('.btn'));
                }
                
                bookingForm.reset();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred. Please check your connection and try again.');
        })
        .finally(() => {
            // Restore button state
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        });
    });
}
</script>

<?php
include 'includes/footer.php';
?>