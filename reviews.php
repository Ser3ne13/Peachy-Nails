<?php
// reviews.php - Reviews Page (PEACHY COLORS)
require_once 'config/database.php';
require_once 'includes/functions.php';

$page_title = 'Client Reviews - Peachy Nails Studio';

// Get business hours for footer
$business_hours = getSetting('business_hours') ?: "Monday–Friday: 10:00 AM – 7:00 PM\nSaturday: 10:00 AM – 6:00 PM\nSunday: Closed";
$contact_number = getSetting('contact_number') ?: '09XX-XXX-XXXX';

include 'includes/header.php';
?>

<style>
/* Reviews Page Styles - PURE PEACHY COLORS */
.reviews-hero {
    background: linear-gradient(135deg, var(--light-pink) 0%, var(--pink) 100%);
    padding: 5rem 1.5rem;
    text-align: center;
    position: relative;
    overflow: hidden;
}

.reviews-hero::before {
    content: '';
    position: absolute;
    width: 400px;
    height: 400px;
    background: rgba(255, 255, 255, 0.15);
    border-radius: 50%;
    top: -200px;
    right: -200px;
}

.reviews-hero::after {
    content: '';
    position: absolute;
    width: 300px;
    height: 300px;
    background: rgba(255, 255, 255, 0.15);
    border-radius: 50%;
    bottom: -150px;
    left: -150px;
}

.reviews-hero h1 {
    font-size: 4rem;
    color: white;
    margin-bottom: 1rem;
    position: relative;
    z-index: 1;
    text-shadow: 0 2px 15px rgba(255, 154, 162, 0.3);
    font-family: 'Playfair Display', serif;
}

.reviews-hero p {
    font-size: 1.3rem;
    color: rgba(255, 255, 255, 0.95);
    max-width: 700px;
    margin: 0 auto;
    position: relative;
    z-index: 1;
}

/* Rating Summary */
.rating-summary {
    max-width: 1000px;
    margin: 3rem auto;
    padding: 2rem;
    background: white;
    border-radius: 40px;
    box-shadow: 0 20px 40px rgba(255, 154, 162, 0.1);
    border: 1px solid rgba(255, 154, 162, 0.1);
    display: grid;
    grid-template-columns: auto 1fr;
    gap: 3rem;
    align-items: center;
}

.average-rating {
    text-align: center;
    padding: 1.5rem;
    background: linear-gradient(135deg, var(--peach) 0%, var(--light-pink) 100%);
    border-radius: 30px;
    color: white;
    min-width: 200px;
}

.average-rating .big-number {
    font-size: 4rem;
    font-weight: 700;
    line-height: 1;
    margin-bottom: 0.3rem;
}

.average-rating .stars {
    font-size: 1.3rem;
    margin-bottom: 0.5rem;
    color: #FFD700;
}

.average-rating .total-count {
    font-size: 0.95rem;
    opacity: 0.9;
}

.rating-bars {
    flex: 1;
}

.rating-bar-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 1rem;
}

.rating-bar-item .stars-label {
    width: 60px;
    font-weight: 600;
    color: #5a5a5a;
}

.rating-bar-item .bar {
    flex: 1;
    height: 10px;
    background: #f0f0f0;
    border-radius: 10px;
    overflow: hidden;
}

.rating-bar-item .fill {
    height: 100%;
    background: linear-gradient(to right, var(--pink), var(--light-pink));
    border-radius: 10px;
}

.rating-bar-item .percentage {
    width: 50px;
    text-align: right;
    color: var(--light-text);
    font-weight: 500;
}

/* Filters */
.reviews-filter {
    display: flex;
    justify-content: space-between;
    align-items: center;
    max-width: 1200px;
    margin: 2rem auto;
    padding: 0 1.5rem;
    flex-wrap: wrap;
    gap: 1rem;
}

.filter-buttons {
    display: flex;
    gap: 0.8rem;
    flex-wrap: wrap;
}

.filter-btn {
    padding: 0.6rem 1.5rem;
    border: 2px solid var(--pink);
    background: transparent;
    color: var(--pink);
    border-radius: 50px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s;
    font-size: 0.95rem;
}

.filter-btn:hover,
.filter-btn.active {
    background: var(--pink);
    color: white;
}

.sort-select {
    padding: 0.6rem 1.5rem;
    border: 2px solid #f0f0f0;
    border-radius: 50px;
    font-family: 'Poppins', sans-serif;
    color: #5a5a5a;
    cursor: pointer;
    outline: none;
}

.sort-select:focus {
    border-color: var(--pink);
}

/* Reviews Grid */
.reviews-grid-modern {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
    gap: 2rem;
    max-width: 1200px;
    margin: 3rem auto;
    padding: 0 1.5rem;
}

.review-card-modern {
    background: white;
    border-radius: 30px;
    padding: 2rem;
    box-shadow: 0 15px 30px rgba(255, 154, 162, 0.05);
    border: 1px solid rgba(255, 154, 162, 0.1);
    transition: all 0.3s;
    position: relative;
}

.review-card-modern:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 40px rgba(255, 154, 162, 0.15);
    border-color: var(--pink);
}

.review-card-modern::before {
    content: '"';
    position: absolute;
    top: 1rem;
    right: 1.5rem;
    font-size: 6rem;
    color: var(--peach);
    opacity: 0.2;
    font-family: serif;
    line-height: 1;
}

.review-header {
    display: flex;
    justify-content: space-between;
    align-items: start;
    margin-bottom: 1.2rem;
}

.reviewer-info {
    display: flex;
    gap: 1rem;
    align-items: center;
}

.reviewer-avatar {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, var(--peach) 0%, var(--light-pink) 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.5rem;
    font-weight: 600;
    border: 3px solid white;
    box-shadow: 0 5px 15px rgba(255, 154, 162, 0.2);
}

.reviewer-name h4 {
    font-size: 1.2rem;
    color: #5a5a5a;
    margin-bottom: 0.2rem;
}

.reviewer-name .review-date {
    font-size: 0.85rem;
    color: var(--light-text);
}

.review-rating {
    color: #FFD700;
    font-size: 1rem;
    letter-spacing: 2px;
}

.review-content {
    margin: 1.5rem 0;
}

.review-text {
    color: var(--light-text);
    line-height: 1.8;
    font-size: 0.95rem;
    font-style: italic;
}

.review-service {
    margin-top: 1rem;
    display: inline-block;
    padding: 0.3rem 1rem;
    background: rgba(255, 154, 162, 0.1);
    color: var(--pink);
    border-radius: 50px;
    font-size: 0.85rem;
    font-weight: 500;
}

.review-footer {
    margin-top: 1.5rem;
    padding-top: 1rem;
    border-top: 1px solid #f0f0f0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.review-helpful {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.helpful-btn {
    display: flex;
    align-items: center;
    gap: 0.3rem;
    padding: 0.3rem 1rem;
    border: 1px solid #f0f0f0;
    border-radius: 50px;
    background: white;
    color: var(--light-text);
    cursor: pointer;
    transition: all 0.3s;
    font-size: 0.85rem;
}

.helpful-btn:hover {
    border-color: var(--pink);
    color: var(--pink);
}

.helpful-btn i {
    font-size: 0.9rem;
}

.helpful-count {
    color: var(--light-text);
    font-size: 0.85rem;
}

/* Write Review Section */
.write-review-section {
    background: linear-gradient(135deg, var(--peach) 0%, var(--lavender) 100%);
    border-radius: 60px;
    padding: 4rem;
    margin: 4rem auto;
    max-width: 1000px;
    text-align: center;
    position: relative;
    overflow: hidden;
}

.write-review-section::before {
    content: '✍️';
    position: absolute;
    bottom: -50px;
    right: -50px;
    font-size: 15rem;
    opacity: 0.1;
    color: white;
    transform: rotate(-15deg);
}

.write-review-section h2 {
    font-size: 2.5rem;
    color: white;
    margin-bottom: 1rem;
    font-family: 'Playfair Display', serif;
    position: relative;
    z-index: 1;
}

.write-review-section p {
    font-size: 1.2rem;
    color: rgba(255, 255, 255, 0.95);
    margin-bottom: 2rem;
    position: relative;
    z-index: 1;
}

.write-review-btn {
    display: inline-block;
    padding: 1rem 3rem;
    background: white;
    color: var(--pink);
    border-radius: 60px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s;
    position: relative;
    z-index: 1;
}

.write-review-btn:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
}

.write-review-btn i {
    margin-right: 0.5rem;
}

/* Pagination */
.pagination {
    display: flex;
    justify-content: center;
    gap: 0.5rem;
    margin: 3rem 0;
}

.page-link {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 2px solid #f0f0f0;
    border-radius: 10px;
    color: #5a5a5a;
    text-decoration: none;
    transition: all 0.3s;
}

.page-link:hover,
.page-link.active {
    background: var(--pink);
    border-color: var(--pink);
    color: white;
}

/* Responsive */
@media (max-width: 768px) {
    .reviews-hero h1 {
        font-size: 2.8rem;
    }
    
    .rating-summary {
        grid-template-columns: 1fr;
        gap: 1.5rem;
        text-align: center;
    }
    
    .average-rating {
        margin: 0 auto;
    }
    
    .reviews-filter {
        flex-direction: column;
        align-items: stretch;
    }
    
    .filter-buttons {
        justify-content: center;
    }
    
    .write-review-section {
        padding: 2rem;
    }
    
    .write-review-section h2 {
        font-size: 2rem;
    }
}

@media (max-width: 480px) {
    .reviews-hero h1 {
        font-size: 2.2rem;
    }
    
    .reviews-grid-modern {
        grid-template-columns: 1fr;
    }
    
    .review-header {
        flex-direction: column;
        gap: 0.5rem;
    }
    
    .write-review-section h2 {
        font-size: 1.6rem;
    }
}
</style>

<!-- Hero Section -->
<section class="reviews-hero">
    <h1>What Our Clients Say</h1>
    <p>Don't just take our word for it. Here's what our clients have to say.</p>
</section>

<!-- Rating Summary -->
<div class="rating-summary">
    <div class="average-rating">
        <div class="big-number">4.9</div>
        <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
        </div>
        <div class="total-count">Based on 128 reviews</div>
    </div>
    
    <div class="rating-bars">
        <div class="rating-bar-item">
            <span class="stars-label">5 stars</span>
            <div class="bar">
                <div class="fill" style="width: 85%"></div>
            </div>
            <span class="percentage">85%</span>
        </div>
        <div class="rating-bar-item">
            <span class="stars-label">4 stars</span>
            <div class="bar">
                <div class="fill" style="width: 12%"></div>
            </div>
            <span class="percentage">12%</span>
        </div>
        <div class="rating-bar-item">
            <span class="stars-label">3 stars</span>
            <div class="bar">
                <div class="fill" style="width: 2%"></div>
            </div>
            <span class="percentage">2%</span>
        </div>
        <div class="rating-bar-item">
            <span class="stars-label">2 stars</span>
            <div class="bar">
                <div class="fill" style="width: 1%"></div>
            </div>
            <span class="percentage">1%</span>
        </div>
        <div class="rating-bar-item">
            <span class="stars-label">1 star</span>
            <div class="bar">
                <div class="fill" style="width: 0%"></div>
            </div>
            <span class="percentage">0%</span>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="reviews-filter">
    <div class="filter-buttons">
        <button class="filter-btn active">All Reviews</button>
        <button class="filter-btn">5 Stars</button>
        <button class="filter-btn">4 Stars</button>
        <button class="filter-btn">With Photos</button>
        <button class="filter-btn">Most Recent</button>
    </div>
    
    <select class="sort-select">
        <option>Most Recent</option>
        <option>Highest Rated</option>
        <option>Lowest Rated</option>
        <option>Most Helpful</option>
    </select>
</div>

<!-- Reviews Grid -->
<div class="reviews-grid-modern">
    <!-- Review 1 -->
    <div class="review-card-modern">
        <div class="review-header">
            <div class="reviewer-info">
                <div class="reviewer-avatar">MS</div>
                <div class="reviewer-name">
                    <h4>Maria Santos</h4>
                    <div class="review-date">March 15, 2024</div>
                </div>
            </div>
            <div class="review-rating">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
            </div>
        </div>
        
        <div class="review-content">
            <p class="review-text">"Mina is incredibly attentive and meticulous. The gel application is flawless and lasts weeks. Easily the best nail care I've experienced in Quezon City. The studio is clean and relaxing, and she always makes sure I'm comfortable throughout the session."</p>
            <span class="review-service">Gel Manicure</span>
        </div>
        
        <div class="review-footer">
            <div class="review-helpful">
                <button class="helpful-btn">
                    <i class="far fa-thumbs-up"></i> Helpful
                </button>
                <span class="helpful-count">24 people found this helpful</span>
            </div>
        </div>
    </div>
    
    <!-- Review 2 -->
    <div class="review-card-modern">
        <div class="review-header">
            <div class="reviewer-info">
                <div class="reviewer-avatar">AL</div>
                <div class="reviewer-name">
                    <h4>Andrea Lopez</h4>
                    <div class="review-date">February 28, 2024</div>
                </div>
            </div>
            <div class="review-rating">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
            </div>
        </div>
        
        <div class="review-content">
            <p class="review-text">"A truly relaxing session. The Korean-style nail art exceeded my expectations—delicate, elegant, and long-lasting. I highly recommend Peachy Nails. Mina took the time to understand exactly what I wanted and delivered perfectly."</p>
            <span class="review-service">Korean Nail Art</span>
        </div>
        
        <div class="review-footer">
            <div class="review-helpful">
                <button class="helpful-btn">
                    <i class="far fa-thumbs-up"></i> Helpful
                </button>
                <span class="helpful-count">18 people found this helpful</span>
            </div>
        </div>
    </div>
    
    <!-- Review 3 -->
    <div class="review-card-modern">
        <div class="review-header">
            <div class="reviewer-info">
                <div class="reviewer-avatar">CR</div>
                <div class="reviewer-name">
                    <h4>Chloe Reyes</h4>
                    <div class="review-date">January 20, 2024</div>
                </div>
            </div>
            <div class="review-rating">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
            </div>
        </div>
        
        <div class="review-content">
            <p class="review-text">"The attention to nail health sets this salon apart. My nails have never looked healthier. A gem in Quezon City for minimalist, sophisticated nail art. I've been coming here for over a year and my natural nails have never been stronger."</p>
            <span class="review-service">Soft Gel Extensions</span>
        </div>
        
        <div class="review-footer">
            <div class="review-helpful">
                <button class="helpful-btn">
                    <i class="far fa-thumbs-up"></i> Helpful
                </button>
                <span class="helpful-count">31 people found this helpful</span>
            </div>
        </div>
    </div>
    
    <!-- Review 4 -->
    <div class="review-card-modern">
        <div class="review-header">
            <div class="reviewer-info">
                <div class="reviewer-avatar">CV</div>
                <div class="reviewer-name">
                    <h4>Camille Villanueva</h4>
                    <div class="review-date">January 5, 2024</div>
                </div>
            </div>
            <div class="review-rating">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
            </div>
        </div>
        
        <div class="review-content">
            <p class="review-text">"I've been coming to Peachy Nails for over a year now. Mina always remembers my preferences and delivers exactly what I want. The studio is clean and relaxing. She's very professional and hygienic, which I really appreciate."</p>
            <span class="review-service">Classic Manicure</span>
        </div>
        
        <div class="review-footer">
            <div class="review-helpful">
                <button class="helpful-btn">
                    <i class="far fa-thumbs-up"></i> Helpful
                </button>
                <span class="helpful-count">15 people found this helpful</span>
            </div>
        </div>
    </div>
    
    <!-- Review 5 -->
    <div class="review-card-modern">
        <div class="review-header">
            <div class="reviewer-info">
                <div class="reviewer-avatar">ST</div>
                <div class="reviewer-name">
                    <h4>Sophia Tan</h4>
                    <div class="review-date">December 12, 2023</div>
                </div>
            </div>
            <div class="review-rating">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
            </div>
        </div>
        
        <div class="review-content">
            <p class="review-text">"The soft gel extensions are amazing! They look so natural and have helped my natural nails grow stronger. Worth every peso! Mina is truly an artist and takes pride in her work. I always get compliments on my nails."</p>
            <span class="review-service">Soft Gel Extensions</span>
        </div>
        
        <div class="review-footer">
            <div class="review-helpful">
                <button class="helpful-btn">
                    <i class="far fa-thumbs-up"></i> Helpful
                </button>
                <span class="helpful-count">42 people found this helpful</span>
            </div>
        </div>
    </div>
    
    <!-- Review 6 -->
    <div class="review-card-modern">
        <div class="review-header">
            <div class="reviewer-info">
                <div class="reviewer-avatar">IC</div>
                <div class="reviewer-name">
                    <h4>Isabella Cruz</h4>
                    <div class="review-date">November 28, 2023</div>
                </div>
            </div>
            <div class="review-rating">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
            </div>
        </div>
        
        <div class="review-content">
            <p class="review-text">"Very professional and hygienic. Mina explains everything she's doing and makes sure you're comfortable. My new go-to nail salon! The Korean-style nail art is unlike anything I've tried before - so delicate and elegant."</p>
            <span class="review-service">Korean Nail Art</span>
        </div>
        
        <div class="review-footer">
            <div class="review-helpful">
                <button class="helpful-btn">
                    <i class="far fa-thumbs-up"></i> Helpful
                </button>
                <span class="helpful-count">22 people found this helpful</span>
            </div>
        </div>
    </div>
    
    <!-- Review 7 -->
    <div class="review-card-modern">
        <div class="review-header">
            <div class="reviewer-info">
                <div class="reviewer-avatar">PJ</div>
                <div class="reviewer-name">
                    <h4>Patricia Javier</h4>
                    <div class="review-date">November 10, 2023</div>
                </div>
            </div>
            <div class="review-rating">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
            </div>
        </div>
        
        <div class="review-content">
            <p class="review-text">"Finally found a nail artist who understands nail health! Mina doesn't just make your nails pretty, she actually cares about their condition. My brittle nails have improved so much since I started seeing her."</p>
            <span class="review-service">Nail Repair & Care</span>
        </div>
        
        <div class="review-footer">
            <div class="review-helpful">
                <button class="helpful-btn">
                    <i class="far fa-thumbs-up"></i> Helpful
                </button>
                <span class="helpful-count">19 people found this helpful</span>
            </div>
        </div>
    </div>
    
    <!-- Review 8 -->
    <div class="review-card-modern">
        <div class="review-header">
            <div class="reviewer-info">
                <div class="reviewer-avatar">KM</div>
                <div class="reviewer-name">
                    <h4>Katrina Morales</h4>
                    <div class="review-date">October 22, 2023</div>
                </div>
            </div>
            <div class="review-rating">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
            </div>
        </div>
        
        <div class="review-content">
            <p class="review-text">"The French tip design is perfection! Mina has such a steady hand and attention to detail. The studio is cozy and relaxing, and she always has nice music playing. Definitely my favorite self-care spot."</p>
            <span class="review-service">French Tip Design</span>
        </div>
        
        <div class="review-footer">
            <div class="review-helpful">
                <button class="helpful-btn">
                    <i class="far fa-thumbs-up"></i> Helpful
                </button>
                <span class="helpful-count">13 people found this helpful</span>
            </div>
        </div>
    </div>
</div>

<!-- Pagination -->
<div class="pagination">
    <a href="#" class="page-link active">1</a>
    <a href="#" class="page-link">2</a>
    <a href="#" class="page-link">3</a>
    <a href="#" class="page-link">4</a>
    <a href="#" class="page-link">5</a>
    <a href="#" class="page-link">→</a>
</div>

<!-- Write Review Section -->
<div class="write-review-section">
    <h2>Share Your Experience</h2>
    <p>Had a peachy experience? We'd love to hear about it!</p>
    <a href="#" class="write-review-btn">
        <i class="fas fa-pen"></i>
        Write a Review
    </a>
</div>

<script>
// Filter functionality for reviews
document.addEventListener('DOMContentLoaded', function() {
    const filterButtons = document.querySelectorAll('.filter-btn');
    const sortSelect = document.querySelector('.sort-select');
    const reviewCards = document.querySelectorAll('.review-card-modern');
    
    // Sample review data for sorting/filtering (you can expand this)
    const reviewData = [
        { rating: 5, date: '2024-03-15', helpful: 24, service: 'Gel Manicure' },
        { rating: 5, date: '2024-02-28', helpful: 18, service: 'Korean Nail Art' },
        { rating: 5, date: '2024-01-20', helpful: 31, service: 'Soft Gel Extensions' },
        { rating: 5, date: '2024-01-05', helpful: 15, service: 'Classic Manicure' },
        { rating: 5, date: '2023-12-12', helpful: 42, service: 'Soft Gel Extensions' },
        { rating: 5, date: '2023-11-28', helpful: 22, service: 'Korean Nail Art' },
        { rating: 5, date: '2023-11-10', helpful: 19, service: 'Nail Repair & Care' },
        { rating: 5, date: '2023-10-22', helpful: 13, service: 'French Tip Design' }
    ];
    
    // Filter buttons
    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Remove active class from all buttons
            filterButtons.forEach(btn => btn.classList.remove('active'));
            
            // Add active class to clicked button
            this.classList.add('active');
            
            const filterValue = this.textContent.trim();
            
            // Filter logic
            reviewCards.forEach((card, index) => {
                let showCard = true;
                
                if (filterValue === '5 Stars') {
                    showCard = reviewData[index].rating === 5;
                } else if (filterValue === '4 Stars') {
                    showCard = reviewData[index].rating === 4;
                } else if (filterValue === 'With Photos') {
                    // For demo, randomly show some cards
                    showCard = index % 2 === 0;
                } else if (filterValue === 'Most Recent') {
                    showCard = true;
                } else {
                    showCard = true; // 'All Reviews'
                }
                
                card.style.display = showCard ? 'block' : 'none';
            });
        });
    });
    
    // Sort select
    sortSelect.addEventListener('change', function() {
        const sortValue = this.value;
        const cardsArray = Array.from(reviewCards);
        const container = document.querySelector('.reviews-grid-modern');
        
        // Create array of cards with their data
        const cardsWithData = cardsArray.map((card, index) => ({
            element: card,
            data: reviewData[index]
        }));
        
        // Sort based on selected option
        if (sortValue === 'Most Recent') {
            cardsWithData.sort((a, b) => new Date(b.data.date) - new Date(a.data.date));
        } else if (sortValue === 'Highest Rated') {
            cardsWithData.sort((a, b) => b.data.rating - a.data.rating);
        } else if (sortValue === 'Lowest Rated') {
            cardsWithData.sort((a, b) => a.data.rating - b.data.rating);
        } else if (sortValue === 'Most Helpful') {
            cardsWithData.sort((a, b) => b.data.helpful - a.data.helpful);
        }
        
        // Reorder cards in DOM
        cardsWithData.forEach(item => {
            container.appendChild(item.element);
        });
    });
    
    // Helpful button functionality
    document.querySelectorAll('.helpful-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const icon = this.querySelector('i');
            const countSpan = this.closest('.review-helpful').querySelector('.helpful-count');
            let count = parseInt(countSpan.textContent);
            
            if (this.classList.contains('liked')) {
                // Unlike
                icon.classList.remove('fas');
                icon.classList.add('far');
                count--;
                this.classList.remove('liked');
            } else {
                // Like
                icon.classList.remove('far');
                icon.classList.add('fas');
                count++;
                this.classList.add('liked');
            }
            
            countSpan.textContent = count + ' people found this helpful';
        });
    });
});
</script>

<?php
include 'includes/footer.php';
?>