<?php
// gallery.php - Gallery Page (PEACHY COLORS ONLY)
require_once 'config/database.php';
require_once 'includes/functions.php';

$page_title = 'Gallery - Peachy Nails Studio';

include 'includes/header.php';
?>

<style>
/* Gallery Page Styles - PURE PEACHY COLORS */
.gallery-hero {
    background: linear-gradient(135deg, var(--pink) 0%, var(--light-pink) 100%);
    padding: 5rem 1.5rem;
    text-align: center;
    position: relative;
    overflow: hidden;
}

.gallery-hero::before {
    content: '';
    position: absolute;
    width: 400px;
    height: 400px;
    background: rgba(255, 255, 255, 0.15);
    border-radius: 50%;
    top: -200px;
    right: -200px;
}

.gallery-hero::after {
    content: '';
    position: absolute;
    width: 300px;
    height: 300px;
    background: rgba(255, 255, 255, 0.15);
    border-radius: 50%;
    bottom: -150px;
    left: -150px;
}

.gallery-hero h1 {
    font-size: 4rem;
    color: white;
    margin-bottom: 1rem;
    position: relative;
    z-index: 1;
    text-shadow: 0 2px 15px rgba(255, 154, 162, 0.3);
    font-family: 'Playfair Display', serif;
}

.gallery-hero p {
    font-size: 1.3rem;
    color: rgba(255, 255, 255, 0.95);
    max-width: 700px;
    margin: 0 auto;
    position: relative;
    z-index: 1;
}

/* Gallery Filters */
.gallery-filters {
    display: flex;
    justify-content: center;
    gap: 1rem;
    flex-wrap: wrap;
    margin: 3rem 0 2rem;
}

.gallery-filter-btn {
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

.gallery-filter-btn:hover,
.gallery-filter-btn.active {
    background: var(--pink);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(255, 154, 162, 0.3);
}

/* Masonry Gallery Grid */
.gallery-masonry {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
    grid-auto-rows: 10px;
    gap: 1.5rem;
    padding: 1.5rem;
    max-width: 1400px;
    margin: 0 auto;
}

.gallery-item {
    grid-row-end: span 30;
    position: relative;
    border-radius: 25px;
    overflow: hidden;
    cursor: pointer;
    box-shadow: 0 15px 35px rgba(255, 154, 162, 0.15);
    transition: all 0.4s ease;
}

.gallery-item.large {
    grid-row-end: span 45;
}

.gallery-item.medium {
    grid-row-end: span 35;
}

.gallery-item:hover {
    transform: translateY(-10px);
    box-shadow: 0 25px 50px rgba(255, 154, 162, 0.25);
}

.gallery-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.6s ease;
}

.gallery-item:hover img {
    transform: scale(1.1);
}

.gallery-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: linear-gradient(to top, rgba(255, 154, 162, 0.95), rgba(255, 215, 215, 0.8), transparent);
    color: white;
    padding: 2rem 1.5rem 1.5rem;
    transform: translateY(100%);
    transition: transform 0.4s ease;
}

.gallery-item:hover .gallery-overlay {
    transform: translateY(0);
}

.gallery-overlay h3 {
    color: white;
    font-size: 1.5rem;
    margin-bottom: 0.3rem;
    font-family: 'Playfair Display', serif;
    font-weight: 600;
}

.gallery-overlay p {
    color: rgba(255,255,255,0.95);
    font-size: 1rem;
    margin-bottom: 0.8rem;
    line-height: 1.5;
}

.gallery-tags {
    display: flex;
    gap: 0.5rem;
    flex-wrap: wrap;
}

.gallery-tag {
    background: var(--light-pink);
    color: white;
    padding: 0.3rem 1rem;
    border-radius: 50px;
    font-size: 0.8rem;
    font-weight: 600;
    letter-spacing: 0.5px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

/* Lightbox Modal */
.lightbox {
    display: none;
    position: fixed;
    z-index: 10000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.95);
    animation: fadeIn 0.3s ease;
}

.lightbox.active {
    display: flex;
    align-items: center;
    justify-content: center;
}

.lightbox-content {
    max-width: 90%;
    max-height: 90%;
    position: relative;
    animation: zoomIn 0.4s ease;
}

@keyframes zoomIn {
    from {
        transform: scale(0.8);
        opacity: 0;
    }
    to {
        transform: scale(1);
        opacity: 1;
    }
}

.lightbox-content img {
    width: 100%;
    height: auto;
    max-height: 80vh;
    object-fit: contain;
    border-radius: 20px;
    box-shadow: 0 30px 70px rgba(255, 154, 162, 0.3);
}

.lightbox-close {
    position: absolute;
    top: -40px;
    right: 0;
    color: white;
    font-size: 3rem;
    cursor: pointer;
    transition: color 0.3s;
    width: 50px;
    height: 50px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(255, 154, 162, 0.2);
    border-radius: 50%;
}

.lightbox-close:hover {
    color: white;
    background: var(--pink);
}

.lightbox-nav {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    color: white;
    font-size: 3rem;
    cursor: pointer;
    padding: 1rem;
    background: rgba(255, 154, 162, 0.2);
    border-radius: 50%;
    width: 60px;
    height: 60px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s;
}

.lightbox-nav:hover {
    background: var(--pink);
    color: white;
}

.lightbox-prev {
    left: 10px;
}

.lightbox-next {
    right: 10px;
}

.lightbox-caption {
    position: absolute;
    bottom: -40px;
    left: 0;
    right: 0;
    text-align: center;
    color: white;
    font-size: 1.1rem;
}

/* Instagram CTA */
.instagram-cta {
    text-align: center;
    margin: 4rem auto;
    padding: 3rem;
    background: linear-gradient(135deg, var(--peach) 0%, var(--lavender) 100%);
    border-radius: 60px;
    max-width: 800px;
}

.instagram-cta h3 {
    font-size: 2rem;
    color: white;
    margin-bottom: 1rem;
    font-family: 'Playfair Display', serif;
}

.instagram-cta p {
    color: rgba(255,255,255,0.9);
    font-size: 1.1rem;
    margin-bottom: 2rem;
}

.instagram-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.8rem;
    background: white;
    color: var(--pink);
    padding: 1rem 3rem;
    border-radius: 60px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s;
}

.instagram-btn:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 30px rgba(255, 154, 162, 0.3);
}

.instagram-btn i {
    font-size: 1.5rem;
    color: var(--pink);
}

/* Responsive */
@media (max-width: 768px) {
    .gallery-hero h1 {
        font-size: 2.8rem;
    }
    
    .gallery-masonry {
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    }
    
    .lightbox-prev {
        left: 10px;
    }
    
    .lightbox-next {
        right: 10px;
    }
}

@media (max-width: 480px) {
    .gallery-hero h1 {
        font-size: 2.2rem;
    }
    
    .gallery-masonry {
        grid-template-columns: 1fr;
    }
}
</style>

<!-- Hero Section -->
<section class="gallery-hero">
    <h1>Our Work</h1>
    <p>Browse through our latest nail designs and get inspired for your next visit.</p>
</section>

<!-- Gallery Filters -->
<div class="gallery-filters">
    <button class="gallery-filter-btn active" onclick="filterGallery('all')">All</button>
    <button class="gallery-filter-btn" onclick="filterGallery('pastel')">Pastel</button>
    <button class="gallery-filter-btn" onclick="filterGallery('floral')">Floral</button>
    <button class="gallery-filter-btn" onclick="filterGallery('french')">French Tip</button>
    <button class="gallery-filter-btn" onclick="filterGallery('glitter')">Glitter</button>
    <button class="gallery-filter-btn" onclick="filterGallery('marble')">Marble</button>
</div>

<!-- Masonry Gallery Grid -->
<div class="gallery-masonry" id="galleryGrid">
    <!-- Gallery Item 1 -->
    <div class="gallery-item large" data-category="pastel" onclick="openLightbox(0)">
        <img src="https://images.unsplash.com/photo-1604654894610-df63bc536371?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Pastel nail design">
        <div class="gallery-overlay">
            <h3>Pastel Dreams</h3>
            <p>Soft pastel gradient with delicate flowers</p>
            <div class="gallery-tags">
                <span class="gallery-tag">Pastel</span>
                <span class="gallery-tag">Floral</span>
            </div>
        </div>
    </div>
    
    <!-- Gallery Item 2 -->
    <div class="gallery-item" data-category="floral" onclick="openLightbox(1)">
        <img src="https://images.unsplash.com/photo-1604654894610-df63bc536371?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Floral nail art">
        <div class="gallery-overlay">
            <h3>Garden Party</h3>
            <p>Hand-painted roses and leaves</p>
            <div class="gallery-tags">
                <span class="gallery-tag">Floral</span>
                <span class="gallery-tag">Art</span>
            </div>
        </div>
    </div>
    
    <!-- Gallery Item 3 -->
    <div class="gallery-item medium" data-category="french" onclick="openLightbox(2)">
        <img src="https://images.unsplash.com/photo-1519014816548-bf5fe059798b?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="French tip design">
        <div class="gallery-overlay">
            <h3>Modern French</h3>
            <p>Classic french with a colorful twist</p>
            <div class="gallery-tags">
                <span class="gallery-tag">French</span>
                <span class="gallery-tag">Elegant</span>
            </div>
        </div>
    </div>
    
    <!-- Gallery Item 4 -->
    <div class="gallery-item" data-category="glitter" onclick="openLightbox(3)">
        <img src="https://images.unsplash.com/photo-1607779097381-6b0b7d6fc9b6?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Glitter nails">
        <div class="gallery-overlay">
            <h3>Sparkle Queen</h3>
            <p>Shimmering glitter gradient</p>
            <div class="gallery-tags">
                <span class="gallery-tag">Glitter</span>
                <span class="gallery-tag">Party</span>
            </div>
        </div>
    </div>
    
    <!-- Gallery Item 5 -->
    <div class="gallery-item medium" data-category="marble" onclick="openLightbox(4)">
        <img src="https://images.unsplash.com/photo-1604654894610-df63bc536371?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Marble design">
        <div class="gallery-overlay">
            <h3>Marble Elegance</h3>
            <p>White marble with gold accents</p>
            <div class="gallery-tags">
                <span class="gallery-tag">Marble</span>
                <span class="gallery-tag">Luxury</span>
            </div>
        </div>
    </div>
    
    <!-- Gallery Item 6 -->
    <div class="gallery-item" data-category="pastel" onclick="openLightbox(5)">
        <img src="https://images.unsplash.com/photo-1607779097381-6b0b7d6fc9b6?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Minimalist nails">
        <div class="gallery-overlay">
            <h3>Minimalist Chic</h3>
            <p>Simple lines and negative space</p>
            <div class="gallery-tags">
                <span class="gallery-tag">Minimalist</span>
                <span class="gallery-tag">Modern</span>
            </div>
        </div>
    </div>
    
    <!-- Gallery Item 7 -->
    <div class="gallery-item" data-category="floral" onclick="openLightbox(6)">
        <img src="https://images.unsplash.com/photo-1604654894610-df63bc536371?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Cherry blossom nails">
        <div class="gallery-overlay">
            <h3>Cherry Blossom</h3>
            <p>Delicate pink cherry blossoms on soft base</p>
            <div class="gallery-tags">
                <span class="gallery-tag">Floral</span>
                <span class="gallery-tag">Japanese</span>
            </div>
        </div>
    </div>
    
    <!-- Gallery Item 8 -->
    <div class="gallery-item medium" data-category="glitter" onclick="openLightbox(7)">
        <img src="https://images.unsplash.com/photo-1607779097381-6b0b7d6fc9b6?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Holographic nails">
        <div class="gallery-overlay">
            <h3>Holographic Dream</h3>
            <p>Iridescent shimmer that changes with light</p>
            <div class="gallery-tags">
                <span class="gallery-tag">Glitter</span>
                <span class="gallery-tag">Holographic</span>
            </div>
        </div>
    </div>
</div>

<!-- Instagram CTA -->
<div class="instagram-cta">
    <h3>Follow Our Journey</h3>
    <p>See more of our work and daily inspiration on Instagram</p>
    <a href="https://instagram.com/peachynails" class="instagram-btn" target="_blank">
        <i class="fab fa-instagram"></i>
        @peachynails
    </a>
</div>

<!-- Lightbox Modal -->
<div id="lightbox" class="lightbox">
    <span class="lightbox-close" onclick="closeLightbox()">&times;</span>
    <span class="lightbox-nav lightbox-prev" onclick="changeImage(-1)">&#10094;</span>
    <span class="lightbox-nav lightbox-next" onclick="changeImage(1)">&#10095;</span>
    <div class="lightbox-content">
        <img id="lightbox-img" src="" alt="">
        <div id="lightbox-caption" class="lightbox-caption"></div>
    </div>
</div>

<script>
// Gallery data with names
const galleryImages = [
    {
        src: 'https://images.unsplash.com/photo-1604654894610-df63bc536371?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80',
        name: 'Pastel Dreams',
        caption: 'Pastel Dreams - Soft pastel gradient with delicate flowers'
    },
    {
        src: 'https://images.unsplash.com/photo-1607779097381-6b0b7d6fc9b6?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80',
        name: 'Garden Party',
        caption: 'Garden Party - Hand-painted roses and leaves'
    },
    {
        src: 'https://images.unsplash.com/photo-1519014816548-bf5fe059798b?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80',
        name: 'Modern French',
        caption: 'Modern French - Classic french with a colorful twist'
    },
    {
        src: 'https://images.unsplash.com/photo-1607779097381-6b0b7d6fc9b6?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80',
        name: 'Sparkle Queen',
        caption: 'Sparkle Queen - Shimmering glitter gradient'
    },
    {
        src: 'https://images.unsplash.com/photo-1604654894610-df63bc536371?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80',
        name: 'Marble Elegance',
        caption: 'Marble Elegance - White marble with gold accents'
    },
    {
        src: 'https://images.unsplash.com/photo-1607779097381-6b0b7d6fc9b6?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80',
        name: 'Minimalist Chic',
        caption: 'Minimalist Chic - Simple lines and negative space'
    },
    {
        src: 'https://images.unsplash.com/photo-1604654894610-df63bc536371?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80',
        name: 'Cherry Blossom',
        caption: 'Cherry Blossom - Delicate pink cherry blossoms on soft base'
    },
    {
        src: 'https://images.unsplash.com/photo-1607779097381-6b0b7d6fc9b6?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80',
        name: 'Holographic Dream',
        caption: 'Holographic Dream - Iridescent shimmer that changes with light'
    }
];

let currentImageIndex = 0;

function filterGallery(category) {
    const items = document.querySelectorAll('.gallery-item');
    const buttons = document.querySelectorAll('.gallery-filter-btn');
    
    buttons.forEach(btn => {
        btn.classList.remove('active');
        if (btn.textContent.toLowerCase().includes(category) || 
            (category === 'all' && btn.textContent === 'All')) {
            btn.classList.add('active');
        }
    });
    
    items.forEach(item => {
        if (category === 'all' || item.dataset.category === category) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });
}

function openLightbox(index) {
    currentImageIndex = index;
    const lightbox = document.getElementById('lightbox');
    const img = document.getElementById('lightbox-img');
    const caption = document.getElementById('lightbox-caption');
    
    img.src = galleryImages[index].src;
    caption.textContent = galleryImages[index].caption;
    lightbox.classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeLightbox() {
    document.getElementById('lightbox').classList.remove('active');
    document.body.style.overflow = 'auto';
}

function changeImage(direction) {
    currentImageIndex += direction;
    if (currentImageIndex < 0) {
        currentImageIndex = galleryImages.length - 1;
    } else if (currentImageIndex >= galleryImages.length) {
        currentImageIndex = 0;
    }
    
    const img = document.getElementById('lightbox-img');
    const caption = document.getElementById('lightbox-caption');
    
    img.src = galleryImages[currentImageIndex].src;
    caption.textContent = galleryImages[currentImageIndex].caption;
}

// Close lightbox with Escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeLightbox();
    }
});
</script>

<?php
include 'includes/footer.php';
?>