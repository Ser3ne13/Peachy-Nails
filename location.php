<?php
// location.php - Location Page (PURE PEACHY PINK - NO LAVENDER)
require_once 'config/database.php';
require_once 'includes/functions.php';

$page_title = 'Location - Peachy Nails Studio';
$db = getDB();

// Get studio settings
$studio_name = getSetting('studio_name') ?: 'Peachy Nails Studio';
$contact_number = getSetting('contact_number') ?: '09XX-XXX-XXXX';
$email = getSetting('email') ?: 'hello@peachynails.com';
$address = getSetting('address') ?: 'Near SM North EDSA, Quezon City';
$instagram = getSetting('instagram') ?: '@peachynails';
$facebook = getSetting('facebook') ?: 'Peachy Nails Studio';
$viber = getSetting('viber') ?: '09XX-XXX-XXXX';
$business_hours = getSetting('business_hours') ?: "Monday–Friday: 10:00 AM – 7:00 PM\nSaturday: 10:00 AM – 6:00 PM\nSunday: Closed";

include 'includes/header.php';
?>

<style>
/* Location Page Styles - PURE PEACHY PINK ONLY */
.location-hero {
    background: linear-gradient(135deg, var(--pink) 0%, var(--light-pink) 100%);
    padding: 5rem 1.5rem;
    text-align: center;
    position: relative;
    overflow: hidden;
}

.location-hero::before {
    content: '';
    position: absolute;
    width: 400px;
    height: 400px;
    background: rgba(255, 255, 255, 0.15);
    border-radius: 50%;
    top: -200px;
    right: -200px;
}

.location-hero::after {
    content: '';
    position: absolute;
    width: 300px;
    height: 300px;
    background: rgba(255, 255, 255, 0.15);
    border-radius: 50%;
    bottom: -150px;
    left: -150px;
}

.location-hero h1 {
    font-size: 4rem;
    color: white;
    margin-bottom: 1rem;
    position: relative;
    z-index: 1;
    text-shadow: 0 2px 15px rgba(255, 154, 162, 0.3);
    font-family: 'Playfair Display', serif;
}

.location-hero p {
    font-size: 1.3rem;
    color: rgba(255, 255, 255, 0.95);
    max-width: 700px;
    margin: 0 auto;
    position: relative;
    z-index: 1;
}

/* Location Container */
.location-container-modern {
    max-width: 1200px;
    margin: 4rem auto;
    padding: 0 1.5rem;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 3rem;
}

/* Map Card */
.map-card {
    background: white;
    border-radius: 40px;
    padding: 2rem;
    box-shadow: 0 20px 40px rgba(255, 154, 162, 0.1);
    border: 1px solid rgba(255, 154, 162, 0.1);
}

.map-card h2 {
    font-size: 1.8rem;
    color: #5a5a5a;
    margin-bottom: 1.5rem;
    font-family: 'Playfair Display', serif;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.map-card h2 i {
    color: var(--pink);
}

.map-container {
    width: 100%;
    height: 350px;
    border-radius: 30px;
    overflow: hidden;
    margin-bottom: 1.5rem;
    border: 3px solid var(--peach);
}

.map-container iframe {
    width: 100%;
    height: 100%;
    border: 0;
}

.map-address {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem;
    background: #fff9f4;
    border-radius: 20px;
    border: 1px solid rgba(255, 154, 162, 0.1);
}

.map-address i {
    font-size: 1.5rem;
    color: var(--pink);
}

.map-address span {
    color: #5a5a5a;
    font-weight: 500;
}

/* Info Cards */
.info-card-location {
    background: white;
    border-radius: 40px;
    padding: 2rem;
    margin-bottom: 2rem;
    box-shadow: 0 20px 40px rgba(255, 154, 162, 0.1);
    border: 1px solid rgba(255, 154, 162, 0.1);
}

.info-card-location:last-child {
    margin-bottom: 0;
}

.info-card-location h2 {
    font-size: 1.8rem;
    color: #5a5a5a;
    margin-bottom: 1.5rem;
    font-family: 'Playfair Display', serif;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.info-card-location h2 i {
    color: var(--pink);
}

/* Contact Details */
.contact-details-location {
    display: flex;
    flex-direction: column;
    gap: 1.2rem;
}

.contact-item-location {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem;
    background: #fff9f4;
    border-radius: 20px;
    transition: all 0.3s;
    border: 1px solid rgba(255, 154, 162, 0.1);
    text-decoration: none;
    color: inherit;
}

.contact-item-location:hover {
    transform: translateX(5px);
    border-color: var(--pink);
    background: white;
    box-shadow: 0 5px 15px rgba(255, 154, 162, 0.1);
}

.contact-item-location i {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, var(--peach) 0%, var(--light-pink) 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.2rem;
}

.contact-item-location .contact-text {
    flex: 1;
}

.contact-item-location .contact-text strong {
    display: block;
    color: #5a5a5a;
    font-size: 1rem;
    margin-bottom: 0.2rem;
}

.contact-item-location .contact-text span {
    color: var(--light-text);
    font-size: 0.9rem;
}

.contact-item-location .arrow {
    color: var(--pink);
    opacity: 0;
    transition: all 0.3s;
}

.contact-item-location:hover .arrow {
    opacity: 1;
    transform: translateX(5px);
}

/* Hours List */
.hours-list-location {
    list-style: none;
}

.hours-list-location li {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1rem 0;
    border-bottom: 1px solid #f5f5f5;
}

.hours-list-location li:last-child {
    border-bottom: none;
}

.hours-day {
    display: flex;
    align-items: center;
    gap: 0.8rem;
    color: #5a5a5a;
    font-weight: 500;
}

.hours-day i {
    color: var(--pink);
    width: 20px;
}

.hours-time {
    color: var(--light-text);
    font-weight: 500;
}

.hours-time.closed {
    color: #dc3545;
    background: rgba(220, 53, 69, 0.1);
    padding: 0.2rem 1rem;
    border-radius: 50px;
    font-size: 0.9rem;
}

/* Directions Section */
.directions-section {
    background: white;
    border-radius: 40px;
    padding: 3rem;
    margin: 3rem auto;
    max-width: 1200px;
    box-shadow: 0 20px 40px rgba(255, 154, 162, 0.1);
    border: 1px solid rgba(255, 154, 162, 0.1);
}

.directions-section h2 {
    font-size: 2rem;
    color: #5a5a5a;
    margin-bottom: 2rem;
    font-family: 'Playfair Display', serif;
    text-align: center;
}

.directions-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 2rem;
}

.direction-card {
    padding: 1.5rem;
    background: #fff9f4;
    border-radius: 30px;
    border: 1px solid rgba(255, 154, 162, 0.1);
    transition: all 0.3s;
}

.direction-card:hover {
    transform: translateY(-5px);
    border-color: var(--pink);
    box-shadow: 0 10px 25px rgba(255, 154, 162, 0.1);
}

.direction-icon {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, var(--pink) 0%, var(--light-pink) 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 1rem;
}

.direction-icon i {
    font-size: 1.8rem;
    color: white;
}

.direction-card h3 {
    font-size: 1.3rem;
    color: #5a5a5a;
    margin-bottom: 0.5rem;
}

.direction-card p {
    color: var(--light-text);
    line-height: 1.6;
    font-size: 0.95rem;
}

.direction-card .travel-time {
    display: inline-block;
    margin-top: 1rem;
    padding: 0.3rem 1rem;
    background: rgba(255, 154, 162, 0.1);
    color: var(--pink);
    border-radius: 50px;
    font-size: 0.85rem;
    font-weight: 500;
}

/* Nearby Places */
.nearby-section {
    max-width: 1200px;
    margin: 3rem auto;
    padding: 0 1.5rem;
}

.nearby-title {
    font-size: 2rem;
    color: #5a5a5a;
    margin-bottom: 2rem;
    font-family: 'Playfair Display', serif;
    text-align: center;
}

.nearby-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1.5rem;
}

.nearby-item {
    background: white;
    border-radius: 30px;
    padding: 1.5rem;
    text-align: center;
    box-shadow: 0 15px 30px rgba(255, 154, 162, 0.05);
    border: 1px solid rgba(255, 154, 162, 0.1);
    transition: all 0.3s;
}

.nearby-item:hover {
    transform: translateY(-5px);
    border-color: var(--pink);
}

.nearby-item i {
    font-size: 2rem;
    color: var(--pink);
    margin-bottom: 1rem;
}

.nearby-item h4 {
    font-size: 1.1rem;
    color: #5a5a5a;
    margin-bottom: 0.3rem;
}

.nearby-item p {
    color: var(--light-text);
    font-size: 0.9rem;
}

/* Social Cards */
.social-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 1rem;
    margin-top: 1.5rem;
}

.social-card {
    display: flex;
    align-items: center;
    gap: 0.8rem;
    padding: 1rem;
    background: #fff9f4;
    border-radius: 20px;
    text-decoration: none;
    color: inherit;
    border: 1px solid rgba(255, 154, 162, 0.1);
    transition: all 0.3s;
}

.social-card:hover {
    transform: translateY(-3px);
    border-color: var(--pink);
    background: white;
    box-shadow: 0 5px 15px rgba(255, 154, 162, 0.1);
}

.social-card i {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, var(--pink) 0%, var(--light-pink) 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.2rem;
}

.social-card span {
    font-size: 0.9rem;
    font-weight: 500;
    color: #5a5a5a;
}

/* CTA Banner */
.location-cta {
    background: linear-gradient(135deg, var(--pink) 0%, var(--light-pink) 100%);
    border-radius: 60px;
    padding: 4rem;
    margin: 4rem auto;
    max-width: 1000px;
    text-align: center;
    color: white;
    position: relative;
    overflow: hidden;
}

.location-cta::before {
    content: '📍';
    position: absolute;
    bottom: -50px;
    right: -50px;
    font-size: 15rem;
    opacity: 0.1;
    color: white;
    transform: rotate(-15deg);
}

.location-cta h2 {
    font-size: 2.5rem;
    margin-bottom: 1rem;
    font-family: 'Playfair Display', serif;
    position: relative;
    z-index: 1;
}

.location-cta p {
    font-size: 1.2rem;
    margin-bottom: 2rem;
    opacity: 0.95;
    position: relative;
    z-index: 1;
}

.location-cta .btn {
    background: white;
    color: var(--pink);
    padding: 1rem 3rem;
    border-radius: 60px;
    font-weight: 600;
    text-decoration: none;
    display: inline-block;
    transition: all 0.3s;
    position: relative;
    z-index: 1;
}

.location-cta .btn:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
}

/* Responsive */
@media (max-width: 768px) {
    .location-hero h1 {
        font-size: 2.8rem;
    }
    
    .location-container-modern {
        grid-template-columns: 1fr;
    }
    
    .directions-section {
        padding: 2rem;
    }
    
    .social-grid {
        grid-template-columns: 1fr;
    }
    
    .location-cta {
        padding: 2rem;
    }
    
    .location-cta h2 {
        font-size: 2rem;
    }
}

@media (max-width: 480px) {
    .location-hero h1 {
        font-size: 2.2rem;
    }
    
    .contact-item-location {
        flex-wrap: wrap;
    }
    
    .contact-item-location .arrow {
        display: none;
    }
    
    .hours-list-location li {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.5rem;
    }
}
</style>

<!-- Hero Section -->
<section class="location-hero">
    <h1>Visit Our Studio</h1>
    <p>We're conveniently located near SM North EDSA. Come visit us for your next nail pampering session!</p>
</section>

<!-- Main Location Container -->
<div class="location-container-modern">
    <!-- Map Card -->
    <div class="map-card">
        <h2><i class="fas fa-map-marked-alt"></i> Find Us Here</h2>
        <div class="map-container">
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d30878.09324567292!2d121.0272973743164!3d14.656082!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3397b7689b9b1f6d%3A0x2f8b2e6e9a1d3f4a!2sSM%20North%20EDSA%2C%20Quezon%20City%2C%20Metro%20Manila!5e0!3m2!1sen!2sph!4v1710000000000!5m2!1sen!2sph" 
                allowfullscreen="" 
                loading="lazy">
            </iframe>
        </div>
        <div class="map-address">
            <i class="fas fa-map-pin"></i>
            <span><?php echo htmlspecialchars($address); ?></span>
        </div>
    </div>
    
    <!-- Right Column -->
    <div>
        <!-- Contact Card -->
        <div class="info-card-location">
            <h2><i class="fas fa-phone-alt"></i> Contact Us</h2>
            <div class="contact-details-location">
                <a href="tel:<?php echo $contact_number; ?>" class="contact-item-location">
                    <i class="fas fa-phone"></i>
                    <div class="contact-text">
                        <strong>Call Us</strong>
                        <span><?php echo $contact_number; ?></span>
                    </div>
                    <i class="fas fa-arrow-right arrow"></i>
                </a>
                
                <a href="mailto:<?php echo $email; ?>" class="contact-item-location">
                    <i class="fas fa-envelope"></i>
                    <div class="contact-text">
                        <strong>Email Us</strong>
                        <span><?php echo $email; ?></span>
                    </div>
                    <i class="fas fa-arrow-right arrow"></i>
                </a>
                
                <a href="#" class="contact-item-location">
                    <i class="fab fa-viber"></i>
                    <div class="contact-text">
                        <strong>Viber</strong>
                        <span><?php echo $viber; ?></span>
                    </div>
                    <i class="fas fa-arrow-right arrow"></i>
                </a>
            </div>
        </div>
        
        <!-- Hours Card -->
        <div class="info-card-location">
            <h2><i class="fas fa-clock"></i> Studio Hours</h2>
            <ul class="hours-list-location">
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
                <li style="border-bottom: none; padding-top: 1rem; color: var(--light-text); font-style: italic;">
                    <i class="fas fa-info-circle" style="color: var(--pink);"></i>
                    <span>By appointment only</span>
                </li>
            </ul>
        </div>
    </div>
</div>

<!-- Directions Section -->
<div class="directions-section">
    <h2>How to Get Here</h2>
    <div class="directions-grid">
        <div class="direction-card">
            <div class="direction-icon">
                <i class="fas fa-car"></i>
            </div>
            <h3>By Car</h3>
            <p>From EDSA, turn onto North Avenue. We're located beside SM North EDSA. Street parking is available, or you can park at SM North EDSA.</p>
            <span class="travel-time">5 min drive from EDSA</span>
        </div>
        
        <div class="direction-card">
            <div class="direction-icon">
                <i class="fas fa-train"></i>
            </div>
            <h3>By MRT</h3>
            <p>Take the MRT to North Avenue Station. From there, you can take a tricycle or walk (about 10 minutes).</p>
            <span class="travel-time">10 min walk from station</span>
        </div>
        
        <div class="direction-card">
            <div class="direction-icon">
                <i class="fas fa-motorcycle"></i>
            </div>
            <h3>By Tricycle</h3>
            <p>Tell the driver to drop you off at "SM North EDSA" or "Trinoma." We're just a short walk away.</p>
            <span class="travel-time">5 min from SM North</span>
        </div>
        
        <div class="direction-card">
            <div class="direction-icon">
                <i class="fas fa-walking"></i>
            </div>
            <h3>Walking</h3>
            <p>If you're near SM North EDSA or Trinoma, we're just a 5-10 minute walk away. Look for the Beauty Building.</p>
            <span class="travel-time">5-10 min walk</span>
        </div>
    </div>
</div>

<!-- Nearby Places -->
<div class="nearby-section">
    <h2 class="nearby-title">Nearby Landmarks</h2>
    <div class="nearby-grid">
        <div class="nearby-item">
            <i class="fas fa-store"></i>
            <h4>SM North EDSA</h4>
            <p>5-minute walk</p>
        </div>
        <div class="nearby-item">
            <i class="fas fa-train"></i>
            <h4>MRT North Avenue</h4>
            <p>10-minute walk</p>
        </div>
        <div class="nearby-item">
            <i class="fas fa-building"></i>
            <h4>Trinoma Mall</h4>
            <p>15-minute walk</p>
        </div>
        <div class="nearby-item">
            <i class="fas fa-hotel"></i>
            <h4>Vista Mall</h4>
            <p>10-minute drive</p>
        </div>
        <div class="nearby-item">
            <i class="fas fa-university"></i>
            <h4>Vertis North</h4>
            <p>10-minute walk</p>
        </div>
        <div class="nearby-item">
            <i class="fas fa-hospital"></i>
            <h4>St. Luke's QC</h4>
            <p>15-minute drive</p>
        </div>
    </div>
</div>

<!-- Social Media Card -->
<div class="info-card-location" style="max-width: 1200px; margin: 0 auto 3rem;">
    <h2><i class="fas fa-hashtag"></i> Connect With Us</h2>
    <p style="color: var(--light-text); margin-bottom: 1.5rem;">Follow us on social media for updates, promos, and daily nail inspiration!</p>
    
    <div class="social-grid">
        <a href="https://instagram.com/peachynails" class="social-card" target="_blank">
            <i class="fab fa-instagram"></i>
            <span><?php echo $instagram; ?></span>
        </a>
        <a href="https://facebook.com/peachynailsstudio" class="social-card" target="_blank">
            <i class="fab fa-facebook"></i>
            <span><?php echo $facebook; ?></span>
        </a>
        <a href="#" class="social-card">
            <i class="fab fa-viber"></i>
            <span>Viber: <?php echo $viber; ?></span>
        </a>
        <a href="#" class="social-card">
            <i class="fab fa-tiktok"></i>
            <span>@peachynails</span>
        </a>
    </div>
</div>

<!-- CTA Banner -->
<div class="location-cta">
    <h2>Ready for Your Visit?</h2>
    <p>Book your appointment now and experience authentic Korean nail artistry.</p>
    <a href="booking.php" class="btn">📅 Book Your Appointment</a>
</div>

<?php
include 'includes/footer.php';
?>