<?php include 'config/constants.php'; ?>
<?php include 'config/functions.php'; ?>

<!DOCTYPE html
    PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http: //www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html lang="en" xmlns="http://www.w3.org/1999/xhtml">

<head>
    <?php include 'meta.php' ?>
    <title><?php echo $appName ?> | Contact Us - Professional Maintenance Services</title>
    <meta name="keywords"
        content="<?php echo $appName ?> contact, BowCares contact, maintenance services contact, property maintenance USA, home maintenance contact, commercial maintenance contact, industrial maintenance contact, corporate maintenance contact, request maintenance service, maintenance quote, repair services contact, property care company, handyman services USA" />
    <meta name="description"
        content="Contact <?php echo $appName ?> for reliable maintenance and repair services. Request a free quote, schedule a service, or speak with our team about your corporate, commercial, industrial, or residential maintenance needs." />
    <!-- Open Graph -->
    <meta property="og:title" content="<?php echo $appName ?> | Contact Us - Professional Maintenance Services" />
    <meta property="og:image" content="<?php echo $websiteUrl ?>/all-images/plugin-pix/bowcares.jpg" />
    <meta property="og:description"
        content="Get in touch with <?php echo $appName ?> for dependable maintenance and repair solutions. Our team is ready to help with corporate, commercial, industrial, and residential property maintenance." />
    <!-- Twitter -->
    <meta name="twitter:title" content="<?php echo $appName ?> | Contact Us - Professional Maintenance Services" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:image" content="<?php echo $websiteUrl ?>/all-images/plugin-pix/bowcares.jpg" />
    <meta name="twitter:description"
        content="Contact <?php echo $appName ?> today to request maintenance services, schedule repairs, or get a free quote for your property maintenance needs." />
</head>

<body>
    <?php include 'header.php' ?>
    <section class="slide-section hostels-slide-section" data-aos="fade-up" data-aos-duration="900">
        <div class="slide-div hostels-slide-div">

            <div class="content-wrapper">
                <div class="content-div">

                    <div class="hostels-breadcrumb">
                        <a href="<?php echo $websiteUrl; ?>">
                            <i class="bi bi-house-door"></i> Home
                        </a>
                        <i class="bi bi-chevron-right"></i>
                        <span>Contact Us</span>
                    </div>

                    <!-- <div class="tag-div">
                        <i class="bi bi-house-check-fill"></i>
                        <span>100% Verified Hostels</span>
                    </div> -->

                    <h1>
                        Get in Touch with <br>
                        <span><?php echo $appName ?></span>
                    </h1>

                    <p>
                        Have questions or need assistance? Our dedicated support team is here to help. Reach out to us
                        for inquiries about our services, hostel listings, bookings, or any other concerns you may have.
                    </p>

                    <div class="hostels-hero-info">
                        <div class="info-item">
                            <i class="bi bi-shield-check"></i>
                            <span>Verified Listings</span>
                        </div>

                        <div class="info-item">
                            <i class="bi bi-cash-coin"></i>
                            <span>No Agent Fees</span>
                        </div>

                        <div class="info-item">
                            <i class="bi bi-telephone"></i>
                            <span>Direct Contact</span>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </section>

    <section class="contact-content-section">

        <!-- CONTACT INFORMATION SECTION -->
        <section class="contact-info-section" data-aos="fade-up" data-aos-duration="900">
            <div class="contact-info-container">

                <!-- LEFT: CONTACT DETAILS -->
                <div class="contact-details">

                    <div class="contact-section-heading">
                        <h2>Get <span>in Touch</span></h2>
                        <div class="contact-heading-line"></div>
                        <p>
                            Reach out to us through any of the channels below.
                            Our team is always ready to assist you.
                        </p>
                    </div>

                    <div class="contact-details-list">

                        <div class="contact-detail-card">
                            <div class="contact-detail-icon">
                                <i class="bi bi-envelope-fill"></i>
                            </div>
                            <div class="contact-detail-text">
                                <h3>Email Us</h3>
                                <p>support@hostelbolt.com</p>
                            </div>
                        </div>

                        <div class="contact-detail-card">
                            <div class="contact-detail-icon">
                                <i class="bi bi-telephone-fill"></i>
                            </div>
                            <div class="contact-detail-text">
                                <h3>Call / WhatsApp</h3>
                                <p>+234 7077410042</p>
                            </div>
                        </div>

                        <div class="contact-detail-card">
                            <div class="contact-detail-icon">
                                <i class="bi bi-geo-alt-fill"></i>
                            </div>
                            <div class="contact-detail-text">
                                <h3>Our Location</h3>
                                <p>Ogun State, Nigeria</p>
                            </div>
                        </div>

                        <div class="contact-detail-card">
                            <div class="contact-detail-icon">
                                <i class="bi bi-clock-fill"></i>
                            </div>
                            <div class="contact-detail-text">
                                <h3>Support Hours</h3>
                                <p>Mon – Sat, 9:00 AM – 6:00 PM</p>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- RIGHT: CONTACT FORM -->
                <div class="contact-form-card">

                    <div class="contact-form-heading">
                        <h2>Send Us a <span>Message</span></h2>
                        <p>
                            Fill in the form below and we'll get back to you
                            as soon as possible.
                        </p>
                    </div>

                    <form id="contactForm" method="POST" action="">

                        <div class="contact-form-inputs">

                            <div class="contact-input-group">
                                <i class="bi bi-person-fill"></i>
                                <input type="text" name="fullName" placeholder="Full Name" required>
                            </div>

                            <div class="contact-input-group">
                                <i class="bi bi-envelope-fill"></i>
                                <input type="email" name="email" placeholder="Email Address" required>
                            </div>

                            <div class="contact-input-group">
                                <i class="bi bi-telephone-fill"></i>
                                <input type="tel" name="phone" placeholder="Phone Number" required>
                            </div>

                            <div class="contact-input-group">
                                <i class="bi bi-list-task"></i>
                                <select name="inquiryType" required>
                                    <option value="" disabled selected>Inquiry Type</option>
                                    <option value="Booking Enquiry">Booking Enquiry</option>
                                    <option value="Hostel Listing">Hostel Listing</option>
                                    <option value="Payment Enquiry">Payment Enquiry</option>
                                    <option value="Technical Support">Technical Support</option>
                                    <option value="General Enquiry">General Enquiry</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>

                            <div class="contact-input-group textarea-group">
                                <i class="bi bi-chat-left-text-fill"></i>
                                <textarea name="message" placeholder="Your Message..." required></textarea>
                            </div>

                        </div>

                        <button type="submit" class="contact-submit-btn">
                            <i class="bi bi-send"></i>
                            Send Message
                        </button>

                    </form>

                </div>

            </div>
        </section>


        <section class="get-started-section" data-aos="fade-up" data-aos-duration="900">
            <div class="get-started-div">
                <div class="get-started-content">

                    <div class="get-started-icon">
                        <i class="bi bi-mortarboard-fill"></i>
                    </div>

                    <div class="get-started-text">
                        <h3>Need fast support?</h3>
                        <span>Chat with our support team for quick and real time assistance.</span>
                    </div>

                    <button class="get-started-btn">
                        Chat on Whatsapp
                        <i class="bi bi-arrow-right"></i>
                    </button>

                </div>
            </div>
        </section>
        <?php include 'footer.php'; ?>
    </section>
    <?php include 'bottom-scripts.php'; ?>

</body>

</html>