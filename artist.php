<?php
// artist.php - Artist Page (PEACHY COLORS)
require_once 'config/database.php';
require_once 'includes/functions.php';

$page_title = 'Our Artist - Peachy Nails Studio';

// Get business hours for footer
$business_hours = getSetting('business_hours') ?: "Monday–Friday: 10:00 AM – 7:00 PM\nSaturday: 10:00 AM – 6:00 PM\nSunday: Closed";
$contact_number = getSetting('contact_number') ?: '09XX-XXX-XXXX';

include 'includes/header.php';
?>

<style>
/* Artist Page Styles - PURE PEACHY COLORS */
.artist-hero {
    background: linear-gradient(135deg, var(--peach) 0%, var(--light-pink) 100%);
    padding: 5rem 1.5rem;
    text-align: center;
    position: relative;
    overflow: hidden;
}

.artist-hero::before {
    content: '';
    position: absolute;
    width: 400px;
    height: 400px;
    background: rgba(255, 255, 255, 0.15);
    border-radius: 50%;
    top: -200px;
    right: -200px;
}

.artist-hero::after {
    content: '';
    position: absolute;
    width: 300px;
    height: 300px;
    background: rgba(255, 255, 255, 0.15);
    border-radius: 50%;
    bottom: -150px;
    left: -150px;
}

.artist-hero h1 {
    font-size: 4rem;
    color: white;
    margin-bottom: 1rem;
    position: relative;
    z-index: 1;
    text-shadow: 0 2px 15px rgba(255, 154, 162, 0.3);
    font-family: 'Playfair Display', serif;
}

.artist-hero p {
    font-size: 1.3rem;
    color: rgba(255, 255, 255, 0.95);
    max-width: 700px;
    margin: 0 auto;
    position: relative;
    z-index: 1;
}

/* Artist Container */
.artist-container-modern {
    max-width: 1200px;
    margin: 4rem auto;
    padding: 0 1.5rem;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 4rem;
    align-items: center;
}

/* Artist Image */
.artist-image-wrapper {
    position: relative;
}

.artist-image-main {
    position: relative;
    border-radius: 40px;
    overflow: hidden;
    box-shadow: 0 30px 50px rgba(255, 154, 162, 0.2);
    border: 5px solid white;
}

.artist-image-main img {
    width: 100%;
    height: auto;
    display: block;
    transition: transform 0.5s ease;
}

.artist-image-main:hover img {
    transform: scale(1.05);
}

.experience-badge {
    position: absolute;
    bottom: -20px;
    right: -20px;
    background: linear-gradient(135deg, var(--pink) 0%, var(--light-pink) 100%);
    color: white;
    padding: 1.5rem;
    border-radius: 50%;
    width: 120px;
    height: 120px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    box-shadow: 0 10px 30px rgba(255, 154, 162, 0.3);
    border: 4px solid white;
    z-index: 2;
}

.experience-badge .exp-number {
    font-size: 2.2rem;
    font-weight: 700;
    line-height: 1;
    margin-bottom: 0.2rem;
}

.experience-badge .exp-text {
    font-size: 0.9rem;
    text-align: center;
    font-weight: 500;
    opacity: 0.95;
}

.artist-quote {
    position: absolute;
    top: -20px;
    left: -20px;
    background: white;
    color: var(--pink);
    padding: 1rem;
    border-radius: 50%;
    width: 80px;
    height: 80px;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 10px 30px rgba(255, 154, 162, 0.2);
    border: 3px solid var(--peach);
    z-index: 2;
}

.artist-quote i {
    font-size: 2.5rem;
}

/* Artist Content */
.artist-content {
    padding: 2rem;
}

.artist-name {
    font-size: 3.5rem;
    color: #5a5a5a;
    margin-bottom: 0.5rem;
    font-family: 'Playfair Display', serif;
    line-height: 1.2;
}

.artist-title {
    display: inline-block;
    padding: 0.5rem 1.5rem;
    background: rgba(255, 154, 162, 0.1);
    color: var(--pink);
    border-radius: 50px;
    font-size: 1rem;
    font-weight: 600;
    margin-bottom: 2rem;
    letter-spacing: 1px;
}

.artist-bio {
    color: var(--light-text);
    font-size: 1.1rem;
    line-height: 1.9;
    margin-bottom: 1.5rem;
}

/* Artist Stats */
.artist-stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1.5rem;
    margin: 2.5rem 0;
}

.stat-item {
    text-align: center;
    padding: 1.5rem;
    background: #fff9f4;
    border-radius: 20px;
    border: 1px solid rgba(255, 154, 162, 0.1);
    transition: all 0.3s;
}

.stat-item:hover {
    transform: translateY(-5px);
    border-color: var(--pink);
    box-shadow: 0 10px 25px rgba(255, 154, 162, 0.1);
}

.stat-number {
    display: block;
    font-size: 2rem;
    font-weight: 700;
    color: var(--pink);
    margin-bottom: 0.3rem;
}

.stat-label {
    font-size: 0.9rem;
    color: var(--light-text);
}

/* Specialties Section */
.specialties-section {
    background: linear-gradient(135deg, #fff9f4 0%, white 100%);
    border-radius: 40px;
    padding: 4rem 2rem;
    margin: 4rem auto;
    max-width: 1200px;
}

.specialties-title {
    text-align: center;
    font-size: 2.5rem;
    color: #5a5a5a;
    margin-bottom: 3rem;
    font-family: 'Playfair Display', serif;
    position: relative;
    padding-bottom: 1rem;
}

.specialties-title::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 80px;
    height: 4px;
    background: linear-gradient(to right, var(--pink), var(--light-pink));
    border-radius: 2px;
}

.specialties-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 2rem;
    padding: 1rem;
}

.specialty-card {
    background: white;
    border-radius: 30px;
    padding: 2rem;
    text-align: center;
    box-shadow: 0 15px 30px rgba(255, 154, 162, 0.05);
    border: 1px solid rgba(255, 154, 162, 0.1);
    transition: all 0.3s;
}

.specialty-card:hover {
    transform: translateY(-10px);
    border-color: var(--pink);
    box-shadow: 0 20px 40px rgba(255, 154, 162, 0.15);
}

.specialty-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, var(--peach) 0%, var(--light-pink) 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1.5rem;
}

.specialty-icon i {
    font-size: 2.5rem;
    color: white;
}

.specialty-card h3 {
    font-size: 1.3rem;
    color: #5a5a5a;
    margin-bottom: 0.8rem;
}

.specialty-card p {
    color: var(--light-text);
    font-size: 0.95rem;
    line-height: 1.6;
}

/* Training & Experience */
.training-section {
    max-width: 1200px;
    margin: 4rem auto;
    padding: 0 1.5rem;
}

.training-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 2rem;
}

.training-card {
    background: white;
    border-radius: 30px;
    padding: 2.5rem;
    box-shadow: 0 15px 30px rgba(255, 154, 162, 0.05);
    border: 1px solid rgba(255, 154, 162, 0.1);
}

.training-card h3 {
    font-size: 1.5rem;
    color: #5a5a5a;
    margin-bottom: 1.5rem;
    font-family: 'Playfair Display', serif;
    display: flex;
    align-items: center;
    gap: 0.8rem;
}

.training-card h3 i {
    color: var(--pink);
}

.training-list {
    list-style: none;
}

.training-list li {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem 0;
    border-bottom: 1px solid #f5f5f5;
}

.training-list li:last-child {
    border-bottom: none;
}

.training-list li i {
    color: var(--pink);
    font-size: 1.2rem;
}

.training-list li span {
    color: var(--light-text);
    font-size: 1rem;
}

.training-list li strong {
    color: #5a5a5a;
    margin-left: auto;
}

/* Certification Badges */
.cert-badges {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
    margin-top: 1.5rem;
}

.cert-badge {
    background: rgba(255, 154, 162, 0.1);
    color: var(--pink);
    padding: 0.5rem 1.2rem;
    border-radius: 50px;
    font-size: 0.9rem;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.cert-badge i {
    font-size: 1rem;
}

/* CTA Section */
.artist-cta {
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

.artist-cta::before {
    content: '✨';
    position: absolute;
    bottom: -50px;
    right: -50px;
    font-size: 15rem;
    opacity: 0.1;
    color: white;
    transform: rotate(-15deg);
}

.artist-cta h2 {
    font-size: 2.5rem;
    margin-bottom: 1rem;
    font-family: 'Playfair Display', serif;
    position: relative;
    z-index: 1;
}

.artist-cta p {
    font-size: 1.2rem;
    margin-bottom: 2rem;
    opacity: 0.95;
    position: relative;
    z-index: 1;
}

.artist-cta .btn {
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

.artist-cta .btn:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
}

/* Responsive */
@media (max-width: 768px) {
    .artist-hero h1 {
        font-size: 2.8rem;
    }
    
    .artist-container-modern {
        grid-template-columns: 1fr;
        gap: 2rem;
    }
    
    .artist-name {
        font-size: 2.8rem;
    }
    
    .training-grid {
        grid-template-columns: 1fr;
    }
    
    .experience-badge {
        width: 100px;
        height: 100px;
        padding: 1rem;
    }
    
    .experience-badge .exp-number {
        font-size: 1.8rem;
    }
}

@media (max-width: 480px) {
    .artist-hero h1 {
        font-size: 2.2rem;
    }
    
    .artist-name {
        font-size: 2.2rem;
    }
    
    .artist-stats {
        grid-template-columns: 1fr;
    }
    
    .specialties-grid {
        grid-template-columns: 1fr;
    }
    
    .artist-cta {
        padding: 2rem;
    }
    
    .artist-cta h2 {
        font-size: 1.8rem;
    }
}
</style>

<!-- Hero Section -->
<section class="artist-hero">
    <h1>Meet Your Nail Artist</h1>
    <p>Korean-trained expert dedicated to beautiful, healthy nails</p>
</section>

<!-- Artist Main Section -->
<div class="artist-container-modern">
    <!-- Artist Image -->
    <div class="artist-image-wrapper">
        <div class="artist-quote">
            <i class="fas fa-quote-right"></i>
        </div>
        <div class="artist-image-main">
            <img src="https://images.unsplash.com/photo-1604654894610-df63bc536371?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Mina Park - Nail Artist">
        </div>
        <div class="experience-badge">
            <span class="exp-number">8+</span>
            <span class="exp-text">Years Experience</span>
        </div>
    </div>
    
    <!-- Artist Info -->
    <div class="artist-content">
        <h1 class="artist-name">Mina Park</h1>
        <div class="artist-title">Korean Nail Art Specialist</div>
        
        <p class="artist-bio">Born and trained in Seoul, Mina brings authentic Korean nail artistry to the Philippines. With over 8 years of experience, she specializes in creating delicate, beautiful designs that prioritize nail health and longevity.</p>
        
        <p class="artist-bio">Before moving to Manila, Mina worked at prestigious nail salons in Gangnam, Seoul, where she honed her skills in Korean-style nail art and gel extensions. She continues to attend workshops and training sessions to stay updated with the latest trends and techniques.</p>
        
        <!-- Artist Stats -->
        <div class="artist-stats">
            <div class="stat-item">
                <span class="stat-number">8+</span>
                <span class="stat-label">Years Experience</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">1000+</span>
                <span class="stat-label">Happy Clients</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">50+</span>
                <span class="stat-label">Designs</span>
            </div>
        </div>
        
        <!-- Certifications -->
        <div class="cert-badges">
            <span class="cert-badge"><i class="fas fa-certificate"></i> Korean Nail Art Certified</span>
            <span class="cert-badge"><i class="fas fa-certificate"></i> Gel Extension Expert</span>
            <span class="cert-badge"><i class="fas fa-certificate"></i> Nail Health Specialist</span>
        </div>
    </div>
</div>

<!-- Specialties Section -->
<div class="specialties-section">
    <h2 class="specialties-title">Specialties & Expertise</h2>
    
    <div class="specialties-grid">
        <div class="specialty-card">
            <div class="specialty-icon">
                <i class="fas fa-hand-sparkles"></i>
            </div>
            <h3>Korean Gel Nails</h3>
            <p>Authentic Korean gel techniques for long-lasting, glossy finishes that protect natural nails.</p>
        </div>
        
        <div class="specialty-card">
            <div class="specialty-icon">
                <i class="fas fa-palette"></i>
            </div>
            <h3>Minimalist Nail Art</h3>
            <p>Delicate, understated designs inspired by Korean fashion trends.</p>
        </div>
        
        <div class="specialty-card">
            <div class="specialty-icon">
                <i class="fas fa-feather-alt"></i>
            </div>
            <h3>Soft Gel Extensions</h3>
            <p>Lightweight, natural-looking extensions that strengthen and protect.</p>
        </div>
        
        <div class="specialty-card">
            <div class="specialty-icon">
                <i class="fas fa-heart"></i>
            </div>
            <h3>Nail Health & Recovery</h3>
            <p>Specialized treatments for damaged nails and overall nail wellness.</p>
        </div>
    </div>
</div>

<!-- Training & Experience Section -->
<div class="training-section">
    <div class="training-grid">
        <!-- Training Card -->
        <div class="training-card">
            <h3><i class="fas fa-graduation-cap"></i> Education & Training</h3>
            <ul class="training-list">
                <li>
                    <i class="fas fa-check-circle"></i>
                    <span>Seoul Nail Academy</span>
                    <strong>2015-2017</strong>
                </li>
                <li>
                    <i class="fas fa-check-circle"></i>
                    <span>Gangnam Beauty Institute</span>
                    <strong>2017-2018</strong>
                </li>
                <li>
                    <i class="fas fa-check-circle"></i>
                    <span>Korean Nail Art Certification</span>
                    <strong>2018</strong>
                </li>
                <li>
                    <i class="fas fa-check-circle"></i>
                    <span>Advanced Gel Extension Workshop</span>
                    <strong>2020</strong>
                </li>
                <li>
                    <i class="fas fa-check-circle"></i>
                    <span>Nail Health & Wellness Course</span>
                    <strong>2022</strong>
                </li>
            </ul>
        </div>
        
        <!-- Experience Card -->
        <div class="training-card">
            <h3><i class="fas fa-briefcase"></i> Work Experience</h3>
            <ul class="training-list">
                <li>
                    <i class="fas fa-check-circle"></i>
                    <span>Nail Artist at Seoul Nail Lab</span>
                    <strong>2017-2019</strong>
                </li>
                <li>
                    <i class="fas fa-check-circle"></i>
                    <span>Senior Artist at Gangnam Style Nails</span>
                    <strong>2019-2021</strong>
                </li>
                <li>
                    <i class="fas fa-check-circle"></i>
                    <span>Founded Peachy Nails Studio</span>
                    <strong>2021-Present</strong>
                </li>
                <li>
                    <i class="fas fa-check-circle"></i>
                    <span>Guest Artist at Manila Nail Expo</span>
                    <strong>2022</strong>
                </li>
                <li>
                    <i class="fas fa-check-circle"></i>
                    <span>Korean Nail Art Workshop Instructor</span>
                    <strong>2023</strong>
                </li>
            </ul>
        </div>
    </div>
</div>

<!-- CTA Section -->
<div class="artist-cta">
    <h2>Ready for a Peachy Treat?</h2>
    <p>Book your appointment with Mina and experience authentic Korean nail artistry.</p>
    <a href="booking.php" class="btn">Book Your Session</a>
</div>

<?php
include 'includes/footer.php';
?>