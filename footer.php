<footer class="footer-section" data-aos="fade-up" data-aos-duration="900">
    <div class="footer-div">
        <div class="footer-div-in">

            <div class="footer-content">

                <!-- LOGO AND SOCIAL LINKS -->
                <div class="footer-about">
                    <div class="footer-logo">
                        <img src="<?php echo $websiteUrl; ?>/all-images/body-pix/hostelbolt white logo.png"
                            alt="HostelBolt Logo">
                    </div>
                    <span>HostelBolt is a platform that connects people with verified hostels, ensuring a seamless and
                        secure booking experience. Our mission is to provide travelers with the best hostel options
                        without the hassle of dealing with agents.</span>
                    <div class="footer-social">
                        <a href="#"><i class="bi bi-facebook"></i></a>
                        <a href="#"><i class="bi bi-twitter-x"></i></a>
                        <a href="#"><i class="bi bi-instagram"></i></a>
                        <a href="#"><i class="bi bi-youtube"></i></a>
                    </div>
                </div>

                <!-- QUICK LINKS -->
                <div class="footer-links">
                    <h4>Quick Links</h4>
                    <ul>
                        <li <?php if (($websiteAutoUrl=="$websiteUrl/index")||($websiteAutoUrl=="$websiteUrl/")||($websiteAutoUrl=="$websiteUrl")) { ?>class="active"
                            <?php } ?>><a href="<?php echo $websiteUrl; ?>/">Home</a></li>
                        <li <?php if ($websiteAutoUrl=="$websiteUrl/hostels")  ?>><a
                                href="<?php echo $websiteUrl; ?>/hostels" title="Hostels">Hostels</a></li>
                        <li> <?php if ($websiteAutoUrl=="$websiteUrl/about-us")?><a
                                href="<?php echo $websiteUrl; ?>/about-us" title="About Us">About Us</a></li>
                        <li> <?php if ($websiteAutoUrl=="$websiteUrl/our-services")?><a
                                href="<?php echo $websiteUrl; ?>/our-services" title="Services">Services</a></li>
                        <li><?php if ($websiteAutoUrl=="$websiteUrl/review")?><a
                                href="<?php echo $websiteUrl; ?>/review" title="Reviews">Reviews</a></li>
                        <li><?php if ($websiteAutoUrl=="$websiteUrl/faq") ?><a href="<?php echo $websiteUrl; ?>/faq"
                                title="FAQ">FAQ</a></li>
                        <li><?php if ($websiteAutoUrl=="$websiteUrl/contact-us")?><a
                                href="<?php echo $websiteUrl; ?>/contact-us" title="Contact">Contact</a></li>
                    </ul>
                </div>

                <!-- SUPPORT -->
                <div class="footer-links">
                    <h4>Support</h4>
                    <ul>
                        <li><a href="#">Help Center</a></li>
                        <li><a href="#">Terms of Service</a></li>
                        <li><a href="#">Privacy Policy</a></li>
                        <li><?php if ($websiteAutoUrl=="$websiteUrl/faq") { ?> class="active" <?php } ?>><a
                                href="#">FAQs</a></li>
                    </ul>
                </div>

                <!-- NEWSLETTER -->
                <div class="footer-newsletter">
                    <h4>Subscribe to Our Newsletter</h4>
                    <span>Get the latest hostels, updates and tips.</span>

                    <div class="newsletter-form">
                        <input type="email" placeholder="Enter your email address">

                        <button type="button">
                            <i class="bi bi-arrow-right"></i>
                        </button>
                    </div>
                </div>

            </div>

            <!-- FOOTER BOTTOM -->
            <div class="footer-bottom">
                <p>© 2026 HostelBolt. All rights reserved.</p>

                <span>No Agents. Just Hostels.</span>
            </div>

        </div>
    </div>
</footer>