<?php
// includes/footer.php
// Get settings if not already loaded
if (!isset($contact_number) || !isset($business_hours)) {
    // Only include database if needed
    if (!function_exists('getDB')) {
        require_once 'config/database.php';
        require_once 'includes/functions.php';
    }
    
    // Get settings with defaults
    $contact_number = getSetting('contact_number') ?: '09XX-XXX-XXXX';
    $business_hours = getSetting('business_hours') ?: "Monday–Friday: 10:00 AM – 7:00 PM\nSaturday: 10:00 AM – 6:00 PM\nSunday: Closed";
}
?>
    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div class="footer-col">
                <h3>Peachy Nails Studio</h3>
                <p>Korean-inspired nail salon in Quezon City specializing in gentle, beautiful nail art that enhances your natural beauty.</p>
                <div class="social-links">
                    <a href="https://instagram.com/peachynails" class="social-link" target="_blank">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="https://facebook.com/peachynailsstudio" class="social-link" target="_blank">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="social-link" target="_blank">
                        <i class="fab fa-tiktok"></i>
                    </a>
                    <a href="#" class="social-link" target="_blank">
                        <i class="fab fa-pinterest-p"></i>
                    </a>
                </div>
            </div>
            
            <div class="footer-col">
                <h3>Quick Links</h3>
                <ul class="footer-contact">
                    <li><a href="services.php" style="color: #ddd; text-decoration: none;">Services</a></li>
                    <li><a href="pricing.php" style="color: #ddd; text-decoration: none;">Pricing</a></li>
                    <li><a href="booking.php" style="color: #ddd; text-decoration: none;">Book Appointment</a></li>
                    <li><a href="gallery.php" style="color: #ddd; text-decoration: none;">Gallery</a></li>
                </ul>
            </div>
            
            <div class="footer-col">
                <h3>Contact Info</h3>
                <ul class="footer-contact">
                    <li>
                        <i class="fas fa-map-marker-alt"></i>
                        <span>Quezon City, Philippines</span>
                    </li>
                    <li>
                        <i class="fas fa-phone"></i>
                        <span><?php echo $contact_number; ?></span>
                    </li>
                    <li>
                        <i class="fas fa-envelope"></i>
                        <span>hello@peachynails.com</span>
                    </li>
                </ul>
            </div>
            
            <div class="footer-col">
                <h3>Business Hours</h3>
                <ul class="footer-contact">
                    <?php
                    // Ensure $business_hours is a string
                    $hours_display = is_string($business_hours) ? $business_hours : '';
                    $hours_list = explode("\n", $hours_display);
                    foreach ($hours_list as $hour_line):
                        if (trim($hour_line)):
                    ?>
                    <li><span><?php echo htmlspecialchars(trim($hour_line)); ?></span></li>
                    <?php
                        endif;
                    endforeach;
                    ?>
                </ul>
            </div>
        </div>
        
        <div class="copyright">
            <p>&copy; <?php echo date('Y'); ?> Peachy Nails Studio. All rights reserved.</p>
        </div>
    </footer>

    <script src="js/main.js"></script>
</body>
</html>