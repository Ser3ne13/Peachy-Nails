<?php
// policies.php - Policies Page (PEACHY COLORS)
require_once 'config/database.php';
require_once 'includes/functions.php';

$page_title = 'Policies - Peachy Nails Studio';

// Get studio settings
$studio_name = getSetting('studio_name') ?: 'Peachy Nails Studio';
$contact_number = getSetting('contact_number') ?: '09XX-XXX-XXXX';
$business_hours = getSetting('business_hours') ?: "Monday–Friday: 10:00 AM – 7:00 PM\nSaturday: 10:00 AM – 6:00 PM\nSunday: Closed";
$email = getSetting('email') ?: 'hello@peachynails.com';
$address = getSetting('address') ?: 'Near SM North EDSA, Quezon City';

include 'includes/header.php';
?>

<style>
/* Policies Page Styles - PURE PEACHY COLORS */
.policies-hero {
    background: linear-gradient(135deg, var(--pink) 0%, var(--light-pink) 100%);
    padding: 5rem 1.5rem;
    text-align: center;
    position: relative;
    overflow: hidden;
}

.policies-hero::before {
    content: '';
    position: absolute;
    width: 400px;
    height: 400px;
    background: rgba(255, 255, 255, 0.15);
    border-radius: 50%;
    top: -200px;
    right: -200px;
}

.policies-hero::after {
    content: '';
    position: absolute;
    width: 300px;
    height: 300px;
    background: rgba(255, 255, 255, 0.15);
    border-radius: 50%;
    bottom: -150px;
    left: -150px;
}

.policies-hero h1 {
    font-size: 4rem;
    color: white;
    margin-bottom: 1rem;
    position: relative;
    z-index: 1;
    text-shadow: 0 2px 15px rgba(255, 154, 162, 0.3);
    font-family: 'Playfair Display', serif;
}

.policies-hero p {
    font-size: 1.3rem;
    color: rgba(255, 255, 255, 0.95);
    max-width: 700px;
    margin: 0 auto;
    position: relative;
    z-index: 1;
}

/* Quick Summary Cards */
.policy-summary {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1.5rem;
    max-width: 1200px;
    margin: -3rem auto 3rem;
    padding: 0 1.5rem;
    position: relative;
    z-index: 10;
}

.summary-card {
    background: white;
    border-radius: 30px;
    padding: 1.5rem;
    text-align: center;
    box-shadow: 0 20px 40px rgba(255, 154, 162, 0.15);
    border: 1px solid rgba(255, 154, 162, 0.1);
    transition: all 0.3s;
}

.summary-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 25px 50px rgba(255, 154, 162, 0.2);
    border-color: var(--pink);
}

.summary-icon {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, var(--peach) 0%, var(--light-pink) 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1rem;
}

.summary-icon i {
    font-size: 1.8rem;
    color: white;
}

.summary-card h3 {
    font-size: 1.1rem;
    color: #5a5a5a;
    margin-bottom: 0.3rem;
}

.summary-card p {
    color: var(--light-text);
    font-size: 0.9rem;
}

/* Policies Container */
.policies-container-modern {
    max-width: 1200px;
    margin: 3rem auto;
    padding: 0 1.5rem;
}

.policy-section {
    background: white;
    border-radius: 40px;
    padding: 3rem;
    margin-bottom: 2.5rem;
    box-shadow: 0 20px 40px rgba(255, 154, 162, 0.05);
    border: 1px solid rgba(255, 154, 162, 0.1);
    transition: all 0.3s;
}

.policy-section:hover {
    border-color: var(--pink);
    box-shadow: 0 25px 50px rgba(255, 154, 162, 0.1);
}

.policy-header {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 2rem;
    padding-bottom: 1rem;
    border-bottom: 2px dashed #f0f0f0;
}

.policy-header i {
    font-size: 2.5rem;
    color: var(--pink);
    background: rgba(255, 154, 162, 0.1);
    padding: 1rem;
    border-radius: 20px;
}

.policy-header h2 {
    font-size: 2rem;
    color: #5a5a5a;
    margin: 0;
    font-family: 'Playfair Display', serif;
}

.policy-content {
    padding: 0 1rem;
}

.policy-list {
    list-style: none;
}

.policy-list li {
    display: flex;
    align-items: flex-start;
    gap: 1.2rem;
    padding: 1.2rem 0;
    border-bottom: 1px solid #f5f5f5;
}

.policy-list li:last-child {
    border-bottom: none;
}

.policy-list li i {
    color: var(--pink);
    font-size: 1.2rem;
    margin-top: 0.2rem;
    min-width: 25px;
}

.policy-list li span {
    color: var(--light-text);
    line-height: 1.6;
    font-size: 1rem;
}

.policy-list li strong {
    color: #5a5a5a;
    font-weight: 600;
}

/* Highlight Box */
.highlight-box {
    background: linear-gradient(135deg, var(--peach) 0%, var(--light-pink) 100%);
    border-radius: 30px;
    padding: 2rem;
    margin: 2rem 0 1rem;
    color: white;
}

.highlight-box h4 {
    font-size: 1.3rem;
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.highlight-box h4 i {
    font-size: 1.5rem;
}

.highlight-box p {
    opacity: 0.95;
    line-height: 1.7;
    margin-bottom: 1rem;
}

.highlight-box ul {
    list-style: none;
}

.highlight-box li {
    display: flex;
    align-items: center;
    gap: 0.8rem;
    padding: 0.5rem 0;
}

.highlight-box li i {
    font-size: 1rem;
}

/* Policy Grid for Multi-column */
.policy-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 2rem;
    margin-top: 2rem;
}

.policy-card {
    background: #f9f9f9;
    border-radius: 20px;
    padding: 1.5rem;
    border: 1px solid rgba(255, 154, 162, 0.1);
}

.policy-card h4 {
    color: #5a5a5a;
    font-size: 1.2rem;
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.policy-card h4 i {
    color: var(--pink);
}

.policy-card p {
    color: var(--light-text);
    line-height: 1.6;
    font-size: 0.95rem;
}

/* Important Notice */
.important-notice {
    background: linear-gradient(135deg, #fff9f4 0%, #fff 100%);
    border-left: 5px solid var(--pink);
    border-radius: 20px;
    padding: 2rem;
    margin: 2rem 0;
    display: flex;
    align-items: center;
    gap: 1.5rem;
}

.important-notice i {
    font-size: 3rem;
    color: var(--pink);
}

.important-notice p {
    color: #5a5a5a;
    font-size: 1.1rem;
    line-height: 1.6;
    font-weight: 500;
}

/* FAQ Section within Policies */
.policy-faq {
    margin-top: 2rem;
}

.faq-item-mini {
    background: #f9f9f9;
    border-radius: 15px;
    padding: 1.2rem;
    margin-bottom: 1rem;
    cursor: pointer;
    transition: all 0.3s;
}

.faq-item-mini:hover {
    background: rgba(255, 154, 162, 0.05);
}

.faq-question-mini {
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: #5a5a5a;
    font-weight: 500;
}

.faq-question-mini i {
    color: var(--pink);
    transition: transform 0.3s;
}

.faq-item-mini.active .faq-question-mini i {
    transform: rotate(180deg);
}

.faq-answer-mini {
    display: none;
    padding-top: 1rem;
    margin-top: 1rem;
    border-top: 1px solid #f0f0f0;
    color: var(--light-text);
    line-height: 1.6;
}

.faq-item-mini.active .faq-answer-mini {
    display: block;
}

/* Contact Section */
.contact-section-policy {
    background: white;
    border-radius: 40px;
    padding: 3rem;
    margin-top: 3rem;
    text-align: center;
    box-shadow: 0 20px 40px rgba(255, 154, 162, 0.05);
    border: 1px solid rgba(255, 154, 162, 0.1);
}

.contact-section-policy h3 {
    font-size: 2rem;
    color: #5a5a5a;
    margin-bottom: 1rem;
    font-family: 'Playfair Display', serif;
}

.contact-section-policy p {
    color: var(--light-text);
    font-size: 1.1rem;
    max-width: 600px;
    margin: 0 auto 2rem;
}

.contact-buttons {
    display: flex;
    gap: 1rem;
    justify-content: center;
    flex-wrap: wrap;
}

.btn-policy {
    padding: 1rem 2.5rem;
    border-radius: 60px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
}

.btn-primary-policy {
    background: linear-gradient(to right, var(--pink), var(--light-pink));
    color: white;
}

.btn-primary-policy:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(255, 154, 162, 0.3);
}

.btn-outline-policy {
    background: transparent;
    border: 2px solid var(--pink);
    color: var(--pink);
}

.btn-outline-policy:hover {
    background: var(--pink);
    color: white;
    transform: translateY(-3px);
}

/* Responsive */
@media (max-width: 768px) {
    .policies-hero h1 {
        font-size: 2.8rem;
    }
    
    .policy-section {
        padding: 2rem;
    }
    
    .policy-header h2 {
        font-size: 1.6rem;
    }
    
    .policy-header i {
        font-size: 2rem;
        padding: 0.8rem;
    }
    
    .important-notice {
        flex-direction: column;
        text-align: center;
    }
    
    .policy-summary {
        margin-top: -2rem;
    }
}

@media (max-width: 480px) {
    .policies-hero h1 {
        font-size: 2.2rem;
    }
    
    .policy-list li {
        flex-direction: column;
        gap: 0.5rem;
    }
    
    .policy-list li i {
        margin-bottom: 0.3rem;
    }
    
    .contact-buttons {
        flex-direction: column;
    }
}
</style>

<!-- Hero Section -->
<section class="policies-hero">
    <h1>Studio Policies</h1>
    <p>To ensure the best experience for all our clients, please review our policies below.</p>
</section>

<!-- Quick Summary Cards -->
<div class="policy-summary">
    <div class="summary-card">
        <div class="summary-icon">
            <i class="fas fa-clock"></i>
        </div>
        <h3>24 Hours Notice</h3>
        <p>For cancellations</p>
    </div>
    <div class="summary-card">
        <div class="summary-icon">
            <i class="fas fa-credit-card"></i>
        </div>
        <h3>Multiple Payments</h3>
        <p>Cash, GCash, Maya, Bank</p>
    </div>
    <div class="summary-card">
        <div class="summary-icon">
            <i class="fas fa-shield-alt"></i>
        </div>
        <h3>Sterilized Tools</h3>
        <p>For your safety</p>
    </div>
    <div class="summary-card">
        <div class="summary-icon">
            <i class="fas fa-clock"></i>
        </div>
        <h3>15 Min Grace</h3>
        <p>Late arrival policy</p>
    </div>
</div>

<div class="policies-container-modern">
    <!-- Appointment Policy -->
    <div class="policy-section">
        <div class="policy-header">
            <i class="fas fa-calendar-check"></i>
            <h2>Appointment Policy</h2>
        </div>
        <div class="policy-content">
            <ul class="policy-list">
                <li>
                    <i class="fas fa-clock"></i>
                    <span><strong>Arrival Time:</strong> Please arrive on time for your scheduled appointment. Late arrivals beyond 15 minutes may result in appointment cancellation to avoid disrupting the next client's schedule.</span>
                </li>
                <li>
                    <i class="fas fa-calendar-times"></i>
                    <span><strong>Cancellations:</strong> If you need to cancel or reschedule, please notify us at least 24 hours in advance. Late cancellations (within 24 hours) may be subject to a 50% cancellation fee.</span>
                </li>
                <li>
                    <i class="fas fa-ban"></i>
                    <span><strong>No-Show Policy:</strong> No-show clients (failing to show up without notice) will be required to pay a 50% downpayment for future bookings.</span>
                </li>
                <li>
                    <i class="fas fa-hourglass-half"></i>
                    <span><strong>Session Duration:</strong> Each session typically lasts 60–90 minutes depending on the service. Please plan your schedule accordingly.</span>
                </li>
            </ul>
            
            <div class="important-notice">
                <i class="fas fa-exclamation-circle"></i>
                <p>We value your time and ours. Adhering to our appointment policy helps us serve all clients better.</p>
            </div>
        </div>
    </div>
    
    <!-- Payment Policy -->
    <div class="policy-section">
        <div class="policy-header">
            <i class="fas fa-money-bill-wave"></i>
            <h2>Payment Policy</h2>
        </div>
        <div class="policy-content">
            <div class="policy-grid">
                <div class="policy-card">
                    <h4><i class="fas fa-check-circle"></i> Accepted Methods</h4>
                    <p>We accept cash, GCash, Maya, and bank transfers. All major payment methods are welcome.</p>
                </div>
                <div class="policy-card">
                    <h4><i class="fas fa-clock"></i> Payment Time</h4>
                    <p>Payment is due at the time of service completion. We do not offer credit or payment plans.</p>
                </div>
                <div class="policy-card">
                    <h4><i class="fas fa-hand-holding-usd"></i> Downpayment</h4>
                    <p>For first-time clients or complex designs, a 20% downpayment may be required to secure your appointment.</p>
                </div>
                <div class="policy-card">
                    <h4><i class="fas fa-tag"></i> Price Adjustments</h4>
                    <p>Prices are subject to change based on design complexity and nail length. You will be informed before the service begins.</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Service Policy -->
    <div class="policy-section">
        <div class="policy-header">
            <i class="fas fa-hand-sparkles"></i>
            <h2>Service Policy</h2>
        </div>
        <div class="policy-content">
            <ul class="policy-list">
                <li>
                    <i class="fas fa-hand-paper"></i>
                    <span><strong>Preparation:</strong> Please come with bare, clean nails for faster service and better results. If you have existing polish, please remove it before your appointment.</span>
                </li>
                <li>
                    <i class="fas fa-images"></i>
                    <span><strong>Design References:</strong> Send design references in advance for complex nail art to ensure we have the right materials and colors available.</span>
                </li>
                <li>
                    <i class="fas fa-ban"></i>
                    <span><strong>Service Limitations:</strong> We do not service nail enhancements from other salons that show signs of infection, damage, or improper application.</span>
                </li>
                <li>
                    <i class="fas fa-heart"></i>
                    <span><strong>Health Concerns:</strong> Your health and safety are our priority. If you have any nail concerns, allergies, or medical conditions, please inform us before your appointment.</span>
                </li>
            </ul>
        </div>
    </div>
    
    <!-- Hygiene & Safety -->
    <div class="policy-section">
        <div class="policy-header">
            <i class="fas fa-shield-alt"></i>
            <h2>Hygiene & Safety</h2>
        </div>
        <div class="policy-content">
            <div class="highlight-box">
                <h4><i class="fas fa-star"></i> Our Commitment to Safety</h4>
                <p>We maintain the highest standards of cleanliness and sanitation for your protection.</p>
            </div>
            
            <ul class="policy-list">
                <li>
                    <i class="fas fa-stethoscope"></i>
                    <span>All tools and equipment are sterilized after each use following strict sanitation protocols.</span>
                </li>
                <li>
                    <i class="fas fa-hand-holding-heart"></i>
                    <span>Disposable gloves, masks, and liners are used for your protection.</span>
                </li>
                <li>
                    <i class="fas fa-temperature-high"></i>
                    <span>If you are feeling unwell, have a fever, or flu-like symptoms, please reschedule your appointment for the safety of our staff and other clients.</span>
                </li>
                <li>
                    <i class="fas fa-hand-sanitizer"></i>
                    <span>Hand sanitizer is available at the entrance. We encourage all clients to sanitize upon arrival.</span>
                </li>
            </ul>
        </div>
    </div>
    
    <!-- Refund Policy -->
    <div class="policy-section">
        <div class="policy-header">
            <i class="fas fa-undo-alt"></i>
            <h2>Refund Policy</h2>
        </div>
        <div class="policy-content">
            <ul class="policy-list">
                <li>
                    <i class="fas fa-info-circle"></i>
                    <span><strong>Non-Refundable Services:</strong> All services are non-refundable once completed. If you are unsatisfied with your service, please let us know within 24 hours, and we will work with you to make it right.</span>
                </li>
                <li>
                    <i class="fas fa-info-circle"></i>
                    <span><strong>Downpayments:</strong> Downpayments are non-refundable but can be applied to a rescheduled appointment if cancellation is made at least 24 hours in advance.</span>
                </li>
                <li>
                    <i class="fas fa-info-circle"></i>
                    <span><strong>Satisfaction Guarantee:</strong> If you experience issues with your nails within 7 days of your appointment (lifting, breakage), please contact us for a complimentary fix.</span>
                </li>
            </ul>
            
            <div class="policy-faq">
                <div class="faq-item-mini">
                    <div class="faq-question-mini">
                        <span>What if I'm not happy with my nails?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer-mini">
                        Please contact us within 24 hours. We'll schedule a complimentary touch-up or adjustment to ensure your satisfaction.
                    </div>
                </div>
                <div class="faq-item-mini">
                    <div class="faq-question-mini">
                        <span>Can I get a refund if I need to cancel?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer-mini">
                        Cancellations made at least 24 hours in advance can have their downpayment applied to a future appointment. Refunds are not issued.
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Contact Section -->
    <div class="contact-section-policy">
        <h3>Have Questions?</h3>
        <p>We're here to help! Contact us if you need clarification on any of our policies.</p>
        <div class="contact-buttons">
            <a href="booking.php" class="btn-policy btn-primary-policy">
                <i class="fas fa-calendar-check"></i>
                Book Appointment
            </a>
            <a href="location.php" class="btn-policy btn-outline-policy">
                <i class="fas fa-map-marker-alt"></i>
                Contact Us
            </a>
        </div>
        
        <div style="margin-top: 2rem; padding-top: 2rem; border-top: 1px solid #f0f0f0; display: flex; justify-content: center; gap: 2rem; flex-wrap: wrap;">
            <div style="display: flex; align-items: center; gap: 0.5rem;">
                <i class="fas fa-phone" style="color: var(--pink);"></i>
                <span><?php echo $contact_number; ?></span>
            </div>
            <div style="display: flex; align-items: center; gap: 0.5rem;">
                <i class="fas fa-envelope" style="color: var(--pink);"></i>
                <span><?php echo $email; ?></span>
            </div>
            <div style="display: flex; align-items: center; gap: 0.5rem;">
                <i class="fas fa-map-marker-alt" style="color: var(--pink);"></i>
                <span><?php echo $address; ?></span>
            </div>
        </div>
    </div>
</div>

<script>
// FAQ toggle for mini FAQ items
document.querySelectorAll('.faq-item-mini').forEach(item => {
    item.addEventListener('click', function() {
        this.classList.toggle('active');
    });
});
</script>

<?php
include 'includes/footer.php';
?>