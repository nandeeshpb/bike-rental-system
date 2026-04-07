</main>

<!-- Footer -->
<footer class="footer glass-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <a href="<?php echo SITE_URL; ?>/index.php" class="nav-logo">
                    <span class="logo-icon">&#128690;</span>
                    <span class="logo-text">Ride<span class="logo-accent">X</span></span>
                </a>
                <p>Premium bike rental service. Sports bikes, electric motorcycles, and scooters at your fingertips. Ride your dream today.</p>
                <div class="footer-social">
                    <a href="#" title="Facebook">&#128101;</a>
                    <a href="#" title="Twitter">&#128038;</a>
                    <a href="#" title="Instagram">&#128247;</a>
                    <a href="#" title="YouTube">&#127909;</a>
                </div>
            </div>
            <div>
                <h4 class="footer-title">Quick Links</h4>
                <ul class="footer-links">
                    <li><a href="<?php echo SITE_URL; ?>/index.php">Home</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/bikes.php">All Bikes</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/bikes.php?category=sports">Sports</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/bikes.php?category=electric">Electric</a></li>
                </ul>
            </div>
            <div>
                <h4 class="footer-title">Support</h4>
                <ul class="footer-links">
                    <li><a href="#">Help Center</a></li>
                    <li><a href="#">Safety Info</a></li>
                    <li><a href="#">Terms of Service</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                    <li style="margin-top:12px;padding-top:12px;border-top:1px solid var(--border);">
                        <a href="<?php echo SITE_URL; ?>/admin/login.php" style="color:var(--primary);font-weight:600;font-size:0.85rem;">
                            &#128274; Admin Login
                        </a>
                    </li>
                </ul>
            </div>
            <div>
                <h4 class="footer-title">Contact</h4>
                <ul class="footer-links">
                    <li>&#128205; 123 MG Road, Bangalore</li>
                    <li>&#128222; +91 98765 43210</li>
                    <li>&#9993; support@ridex.com</li>
                    <li>&#128336; 24/7 Support Available</li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> RideX - Premium Bike Rental. All rights reserved.</p>
        </div>
    </div>
</footer>

<!-- Scroll to Top -->
<button class="scroll-top" id="scrollTopBtn" title="Scroll to top">&#8593;</button>

<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<!-- Flatpickr JS -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<!-- Main JS -->
<script src="<?php echo SITE_URL; ?>/js/main.js"></script>
<?php if (isset($extraJS)) echo $extraJS; ?>

</body>
</html>
