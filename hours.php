<?php
// hours.php - Hours Page (PEACHY COLORS ONLY)
require_once 'config/database.php';
require_once 'includes/functions.php';

$page_title = 'Business Hours - Peachy Nails Studio';

// Get business hours from settings
$business_hours = getSetting('business_hours') ?: "Monday–Friday: 10:00 AM – 7:00 PM\nSaturday: 10:00 AM – 6:00 PM\nSunday: Closed";
$contact_number = getSetting('contact_number') ?: '09XX-XXX-XXXX';

include 'includes/header.php';
?>

<style>
/* Hours Page Styles - PURE PEACHY COLORS */
.hours-hero {
    background: linear-gradient(135deg, var(--peach) 0%, var(--light-pink) 100%);
    padding: 5rem 1.5rem;
    text-align: center;
    position: relative;
    overflow: hidden;
}

.hours-hero::before {
    content: '';
    position: absolute;
    width: 400px;
    height: 400px;
    background: rgba(255, 255, 255, 0.15);
    border-radius: 50%;
    top: -200px;
    right: -200px;
}

.hours-hero::after {
    content: '';
    position: absolute;
    width: 300px;
    height: 300px;
    background: rgba(255, 255, 255, 0.15);
    border-radius: 50%;
    bottom: -150px;
    left: -150px;
}

.hours-hero h1 {
    font-size: 4rem;
    color: white;
    margin-bottom: 1rem;
    position: relative;
    z-index: 1;
    text-shadow: 0 2px 15px rgba(255, 154, 162, 0.3);
    font-family: 'Playfair Display', serif;
}

.hours-hero p {
    font-size: 1.3rem;
    color: rgba(255, 255, 255, 0.95);
    max-width: 700px;
    margin: 0 auto;
    position: relative;
    z-index: 1;
}

/* Hours Container */
.hours-container-modern {
    max-width: 1000px;
    margin: 4rem auto;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 2.5rem;
    padding: 0 1.5rem;
}

.hours-card {
    background: white;
    border-radius: 40px;
    padding: 3rem 2.5rem;
    box-shadow: 0 20px 40px rgba(255, 154, 162, 0.1);
    transition: all 0.3s ease;
    border: 1px solid rgba(255, 154, 162, 0.1);
}

.hours-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 30px 60px rgba(255, 154, 162, 0.15);
    border-color: var(--pink);
}

.hours-card-header {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 2.5rem;
    padding-bottom: 1.5rem;
    border-bottom: 2px dashed #f0f0f0;
}

.hours-card-header i {
    font-size: 2.5rem;
    color: var(--pink);
    background: rgba(255, 154, 162, 0.1);
    padding: 1rem;
    border-radius: 20px;
}

.hours-card-header h2 {
    font-size: 2rem;
    color: #5a5a5a;
    font-family: 'Playfair Display', serif;
    margin: 0;
}

.hours-list-modern {
    list-style: none;
}

.hours-list-modern li {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1.2rem 0;
    border-bottom: 1px solid #f5f5f5;
    font-size: 1.1rem;
}

.hours-list-modern li:last-child {
    border-bottom: none;
}

.hours-day {
    font-weight: 600;
    color: #5a5a5a;
    display: flex;
    align-items: center;
    gap: 0.8rem;
}

.hours-day i {
    color: var(--pink);
    font-size: 1rem;
}

.hours-time {
    color: var(--light-text);
    font-weight: 500;
}

.hours-time.closed {
    color: #dc3545;
    background: rgba(220, 53, 69, 0.1);
    padding: 0.3rem 1rem;
    border-radius: 50px;
    font-size: 0.9rem;
}

/* Special Notes Section */
.notes-section {
    background: linear-gradient(135deg, var(--peach) 0%, var(--lavender) 100%);
    border-radius: 40px;
    padding: 3rem;
    margin: 3rem auto;
    max-width: 1000px;
    position: relative;
    overflow: hidden;
}

.notes-section::before {
    content: '⏰';
    position: absolute;
    bottom: -50px;
    right: -50px;
    font-size: 15rem;
    opacity: 0.1;
    color: white;
    transform: rotate(-15deg);
}

.notes-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 2rem;
    position: relative;
    z-index: 1;
}

.note-item {
    display: flex;
    align-items: center;
    gap: 1.5rem;
    color: white;
}

.note-item i {
    font-size: 2.5rem;
    opacity: 0.9;
    color: white;
}

.note-content h3 {
    font-size: 1.2rem;
    margin-bottom: 0.3rem;
    font-weight: 600;
    color: white;
}

.note-content p {
    opacity: 0.9;
    font-size: 0.95rem;
    margin: 0;
    color: white;
}

/* Booking Card */
.booking-card {
    background: white;
    border-radius: 40px;
    padding: 3rem;
    max-width: 1000px;
    margin: 3rem auto;
    text-align: center;
    box-shadow: 0 20px 40px rgba(255, 154, 162, 0.1);
    border: 1px solid rgba(255, 154, 162, 0.1);
}

.booking-card h3 {
    font-size: 2rem;
    color: #5a5a5a;
    margin-bottom: 1rem;
    font-family: 'Playfair Display', serif;
}

.booking-card p {
    color: var(--light-text);
    font-size: 1.1rem;
    max-width: 600px;
    margin: 0 auto 2rem;
}

.booking-buttons {
    display: flex;
    gap: 1rem;
    justify-content: center;
    flex-wrap: wrap;
}

.btn-hours {
    padding: 1rem 2.5rem;
    border-radius: 60px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
}

.btn-primary-hours {
    background: linear-gradient(to right, var(--pink), var(--light-pink));
    color: white;
    border: none;
}

.btn-primary-hours:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(255, 154, 162, 0.3);
}

.btn-outline-hours {
    background: transparent;
    border: 2px solid var(--pink);
    color: var(--pink);
}

.btn-outline-hours:hover {
    background: var(--pink);
    color: white;
    transform: translateY(-3px);
}

/* FAQ Section */
.faq-section {
    max-width: 800px;
    margin: 4rem auto;
    padding: 0 1.5rem;
}

.faq-title {
    text-align: center;
    font-size: 2.2rem;
    color: #5a5a5a;
    margin-bottom: 2rem;
    font-family: 'Playfair Display', serif;
}

.faq-item {
    background: white;
    border-radius: 20px;
    padding: 1.5rem;
    margin-bottom: 1rem;
    box-shadow: 0 5px 15px rgba(255, 154, 162, 0.05);
    border: 1px solid rgba(255, 154, 162, 0.1);
    transition: all 0.3s;
}

.faq-item:hover {
    border-color: var(--pink);
    box-shadow: 0 10px 25px rgba(255, 154, 162, 0.1);
}

.faq-question {
    display: flex;
    justify-content: space-between;
    align-items: center;
    cursor: pointer;
}

.faq-question h4 {
    font-size: 1.1rem;
    color: #5a5a5a;
    margin: 0;
}

.faq-question i {
    color: var(--pink);
    transition: transform 0.3s;
}

.faq-item.active .faq-question i {
    transform: rotate(180deg);
}

.faq-answer {
    display: none;
    padding-top: 1rem;
    margin-top: 1rem;
    border-top: 1px solid #f0f0f0;
    color: var(--light-text);
    line-height: 1.6;
}

.faq-item.active .faq-answer {
    display: block;
}

/* Responsive */
@media (max-width: 768px) {
    .hours-hero h1 {
        font-size: 2.8rem;
    }
    
    .hours-container-modern {
        grid-template-columns: 1fr;
    }
    
    .hours-card {
        padding: 2rem;
    }
    
    .notes-section {
        padding: 2rem;
    }
    
    .notes-grid {
        grid-template-columns: 1fr;
    }
    
    .note-item {
        justify-content: center;
    }
}

@media (max-width: 480px) {
    .hours-hero h1 {
        font-size: 2.2rem;
    }
    
    .hours-card-header h2 {
        font-size: 1.6rem;
    }
    
    .hours-list-modern li {
        font-size: 1rem;
    }
    
    .booking-card {
        padding: 2rem;
    }
    
    .booking-buttons {
        flex-direction: column;
    }
}
</style>

<!-- Hero Section -->
<section class="hours-hero">
    <h1>Business Hours</h1>
    <p>We're here to serve you! Find the perfect time for your appointment.</p>
</section>

<div class="hours-container-modern">
    <!-- Regular Hours Card -->
    <div class="hours-card">
        <div class="hours-card-header">
            <i class="fas fa-clock"></i>
            <h2>Regular Hours</h2>
        </div>
        <ul class="hours-list-modern">
            <?php
            $hours = explode("\n", $business_hours);
            foreach ($hours as $hour):
                if (trim($hour)):
                    $parts = explode(':', $hour, 2);
                    $is_closed = strpos(strtolower($parts[1] ?? ''), 'closed') !== false;
            ?>
            <li>
                <span class="hours-day">
                    <i class="fas fa-calendar-day"></i>
                    <?php echo htmlspecialchars(trim($parts[0])); ?>
                </span>
                <?php if ($is_closed): ?>
                    <span class="hours-time closed">Closed</span>
                <?php else: ?>
                    <span class="hours-time"><?php echo htmlspecialchars(trim($parts[1] ?? '')); ?></span>
                <?php endif; ?>
            </li>
            <?php
                endif;
            endforeach;
            ?>
        </ul>
        <div style="margin-top: 2rem; padding-top: 1.5rem; border-top: 2px dashed #f0f0f0; text-align: center; color: var(--light-text);">
            <i class="fas fa-info-circle" style="color: var(--pink);"></i>
            <span style="margin-left: 0.5rem;">By appointment only</span>
        </div>
    </div>

    <!-- Holiday/Special Hours Card -->
    <div class="hours-card">
        <div class="hours-card-header">
            <i class="fas fa-star"></i>
            <h2>Special Hours</h2>
        </div>
        <ul class="hours-list-modern">
            <li>
                <span class="hours-day">
                    <i class="fas fa-gift"></i>
                    Holidays
                </span>
                <span class="hours-time">10:00 AM – 5:00 PM</span>
            </li>
            <li>
                <span class="hours-day">
                    <i class="fas fa-calendar-week"></i>
                    First Friday
                </span>
                <span class="hours-time">10:00 AM – 8:00 PM</span>
            </li>
            <li>
                <span class="hours-day">
                    <i class="fas fa-snowman"></i>
                    Christmas Eve
                </span>
                <span class="hours-time closed">Closed</span>
            </li>
            <li>
                <span class="hours-day">
                    <i class="fas fa-glass-cheers"></i>
                    New Year's Eve
                </span>
                <span class="hours-time closed">Closed</span>
            </li>
        </ul>
        <div style="margin-top: 2rem; padding-top: 1.5rem; border-top: 2px dashed #f0f0f0;">
            <p style="color: var(--light-text); font-size: 0.95rem; display: flex; align-items: center; gap: 0.5rem;">
                <i class="fas fa-phone-alt" style="color: var(--pink);"></i>
                Call us for holiday schedule: <strong style="color: var(--pink); margin-left: 0.3rem;"><?php echo $contact_number; ?></strong>
            </p>
        </div>
    </div>
</div>

<!-- Special Notes Section -->
<div class="notes-section">
    <div class="notes-grid">
        <div class="note-item">
            <i class="fas fa-clock"></i>
            <div class="note-content">
                <h3>Session Duration</h3>
                <p>60–90 minutes depending on service</p>
            </div>
        </div>
        <div class="note-item">
            <i class="fas fa-calendar-check"></i>
            <div class="note-content">
                <h3>Advance Booking</h3>
                <p>Recommended 2-3 days in advance</p>
            </div>
        </div>
        <div class="note-item">
            <i class="fas fa-bell"></i>
            <div class="note-content">
                <h3>Late Policy</h3>
                <p>15 mins grace period only</p>
            </div>
        </div>
    </div>
</div>

<!-- Booking Card -->
<div class="booking-card">
    <h3>Ready to Book?</h3>
    <p>Choose your preferred time and let us pamper you with our Korean-style nail artistry.</p>
    <div class="booking-buttons">
        <a href="booking.php" class="btn-hours btn-primary-hours">
            <i class="fas fa-calendar-check"></i>
            Book Appointment
        </a>
        <a href="services.php" class="btn-hours btn-outline-hours">
            <i class="fas fa-spa"></i>
            View Services
        </a>
    </div>
</div>

<!-- FAQ Section -->
<div class="faq-section">
    <h3 class="faq-title">Frequently Asked Questions</h3>
    
    <div class="faq-item">
        <div class="faq-question" onclick="toggleFaq(this)">
            <h4>Do I need to book in advance?</h4>
            <i class="fas fa-chevron-down"></i>
        </div>
        <div class="faq-answer">
            Yes, we highly recommend booking at least 2-3 days in advance to secure your preferred time slot. Walk-ins are accepted only if there's availability.
        </div>
    </div>
    
    <div class="faq-item">
        <div class="faq-question" onclick="toggleFaq(this)">
            <h4>What if I'm running late?</h4>
            <i class="fas fa-chevron-down"></i>
        </div>
        <div class="faq-answer">
            Please notify us immediately. Late arrivals beyond 15 minutes may result in appointment cancellation to avoid disrupting the next client's schedule.
        </div>
    </div>
    
    <div class="faq-item">
        <div class="faq-question" onclick="toggleFaq(this)">
            <h4>Do you accept walk-ins?</h4>
            <i class="fas fa-chevron-down"></i>
        </div>
        <div class="faq-answer">
            We do accept walk-ins if we have available slots, but priority is always given to clients with appointments. We recommend booking to guarantee your spot.
        </div>
    </div>
</div>

<script>
function toggleFaq(element) {
    const faqItem = element.parentElement;
    faqItem.classList.toggle('active');
}
</script>

<?php
include 'includes/footer.php';
?>