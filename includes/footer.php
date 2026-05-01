<?php
// includes/footer.php
?>
</main>

<footer class="footer">
    <div class="container">
        <div class="footer-content">
            <div class="footer-section">
                <h3>🦊 Urban Wildlife Project</h3>
                <p>Working together to protect and preserve urban wildlife for future generations.</p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
            
            <div class="footer-section">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="contact.php">Contact</a></li>
                    <li><a href="gallery.php">Gallery</a></li>
                    <li><a href="stats.php">Statistics</a></li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h3>Resources</h3>
                <ul>
                    <li><a href="case-studies.php">Case Studies</a></li>
                    <li><a href="solutions.php">Solutions</a></li>
                    <li><a href="impacts.php">Impact Reports</a></li>
                    <li><a href="blog.php">Blog</a></li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h3>Contact Us</h3>
                <ul>
                    <li><i class="fas fa-envelope"></i> <?php echo SITE_EMAIL; ?></li>
                    <li><i class="fas fa-phone"></i> +1 234 567 890</li>
                    <li><i class="fas fa-map-marker-alt"></i> Urban Conservation Center</li>
                </ul>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> Urban Wildlife Project. All rights reserved.</p>
        </div>
    </div>
</footer>

<script src="js/main.js"></script>
<?php if (isset($extra_js)): ?>
    <script src="<?php echo $extra_js; ?>"></script>
<?php endif; ?>
</body>
</html>