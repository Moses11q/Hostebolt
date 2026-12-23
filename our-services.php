<?php include 'config/constants.php'; ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Hostels | HostelBolt</title>
    <?php include 'meta.php' ?>
</head>

<body>

    <?php include 'header.php'; ?>
    <section class="slide-section hostels-slide-section" data-aos="fade-up" data-aos-duration="900">
        <div class="slide-div hostels-slide-div">

            <div class="content-wrapper">
                <div class="content-div">

                    <div class="hostels-breadcrumb">
                        <a href="<?php echo $websiteUrl; ?>">
                            <i class="bi bi-house-door"></i> Home
                        </a>
                        <i class="bi bi-chevron-right"></i>
                        <span>Our Services</span>
                    </div>

                    <!-- <div class="tag-div">
                        <i class="bi bi-house-check-fill"></i>
                        <span>100% Verified Hostels</span>
                    </div> -->

                    <h1>
                        Services we offer at
                        <span>HostelBolt</span>
                    </h1>

                    <p>
                        Finding your ideal student accommodation doesn't have to be stressful! Discover our range of
                        services designed to make exploring available hostels, comparing prices, checking facilities.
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

    <section class="our-services-content-div">
        <section class="services-offer-section" data-aos="fade-up" data-aos-duration="900">
            <div class="services-offer-container">

                <!-- SECTION HEADING -->
                <div class="services-offer-heading">
                    <h2>What <span>We Offer</span></h2>
                    <div class="services-underline"></div>

                    <p>
                        Everything you need to find, book, and manage your accommodation
                        <br>in one place.
                    </p>
                </div>


                <!-- SERVICE CARDS -->
                <div class="services-offer-grid">

                    <!-- HOSTEL LISTING -->
                    <div class="offer-card listing-card">

                        <div class="offer-icon">
                            <i class="bi bi-house-door"></i>
                        </div>

                        <h3>Hostel Listing</h3>

                        <p>
                            Discover verified hostels
                            near your school and
                            preferred location.
                        </p>

                        <a href="<?php echo $websiteUrl; ?>/Hostels" class="offer-btn">
                            Learn More <i class="bi bi-arrow-right"></i>
                        </a>

                    </div>


                    <!-- EASY BOOKING -->
                    <div class="offer-card booking-card">

                        <div class="offer-icon">
                            <i class="bi bi-calendar2-check"></i>
                        </div>

                        <h3>Easy Booking</h3>

                        <p>
                            Book your preferred
                            hostel online in a few
                            simple steps.
                        </p>

                        <a href="<?php echo $websiteUrl; ?>/Hostels" class="offer-btn">
                            Learn More <i class="bi bi-arrow-right"></i>
                        </a>

                    </div>


                    <!-- VERIFIED ACCOMMODATION -->
                    <div class="offer-card verified-card">

                        <div class="offer-icon">
                            <i class="bi bi-shield-check"></i>
                        </div>

                        <h3>Verified Accommodation</h3>

                        <p>
                            We inspect and verify
                            hostels to ensure safety,
                            comfort, and reliability.
                        </p>

                        <a href="<?php echo $websiteUrl; ?>/Hostels" class="offer-btn">
                            Learn More <i class="bi bi-arrow-right"></i>
                        </a>

                    </div>


                    <!-- STUDENT SUPPORT -->
                    <div class="offer-card support-card">

                        <div class="offer-icon">
                            <i class="bi bi-headset"></i>
                        </div>

                        <h3>Student Support</h3>

                        <p>
                            Get quick assistance
                            whenever you need help
                            with booking or your stay.
                        </p>

                        <a href="<?php echo $websiteUrl; ?>/contact-us" class="offer-btn">
                            Learn More <i class="bi bi-arrow-right"></i>
                        </a>

                    </div>

                </div>

            </div>
        </section>
        <section class="how-it-works-section" data-aos="fade-up" data-aos-duration="900">
            <div class="how-it-works-container">

                <!-- SECTION HEADING -->
                <div class="how-it-works-heading">
                    <h2>How <span>It Works</span></h2>
                    <div class="how-works-underline"></div>

                    <p>Find and book your next hostel in 3 simple steps.</p>
                </div>


                <!-- PROCESS STEPS -->
                <div class="how-works-steps">

                    <!-- STEP 1: SEARCH -->
                    <div class="how-step">

                        <div class="step-icon">
                            <i class="bi bi-search"></i>
                        </div>

                        <h3>1. Search</h3>

                        <p>
                            Browse hostels near
                            <br>your school.
                        </p>

                    </div>


                    <!-- ARROW 1 -->
                    <div class="step-arrow">
                        <span></span>
                        <i class="bi bi-arrow-right"></i>
                    </div>


                    <!-- STEP 2: BOOK -->
                    <div class="how-step">

                        <div class="step-icon">
                            <i class="bi bi-calendar2-check"></i>
                        </div>

                        <h3>2. Book</h3>

                        <p>
                            Select your preferred hostel
                            <br>and make a booking.
                        </p>

                    </div>


                    <!-- ARROW 2 -->
                    <div class="step-arrow">
                        <span></span>
                        <i class="bi bi-arrow-right"></i>
                    </div>


                    <!-- STEP 3: STAY -->
                    <div class="how-step">

                        <div class="step-icon">
                            <i class="bi bi-house-door"></i>
                        </div>

                        <h3>3. Stay</h3>

                        <p>
                            Move in and enjoy a
                            <br>comfortable stay.
                        </p>

                    </div>

                </div>

            </div>
        </section>


        <section class="why-services-section">
            <div class="why-services-container">

                <!-- SECTION HEADING -->
                <div class="why-services-heading">
                    <h2>Why Use <span>Our Services?</span></h2>
                    <div class="why-services-underline"></div>
                </div>


                <!-- SERVICE BENEFITS -->
                <div class="why-services-grid">

                    <!-- SAFE AND RELIABLE -->
                    <div class="why-service-item">

                        <div class="why-service-icon safe-icon">
                            <i class="bi bi-shield-check"></i>
                        </div>

                        <h3>Safe & Reliable</h3>

                        <p>
                            Only verified and
                            <br>trusted hostels.
                        </p>

                    </div>


                    <!-- FAST AND CONVENIENT -->
                    <div class="why-service-item">

                        <div class="why-service-icon fast-icon">
                            <i class="bi bi-lightning-fill"></i>
                        </div>

                        <h3>Fast & Convenient</h3>

                        <p>
                            Search, book, and
                            <br>manage your stay easily.
                        </p>

                    </div>


                    <!-- STUDENT FOCUSED -->
                    <div class="why-service-item">

                        <div class="why-service-icon student-icon">
                            <i class="bi bi-star"></i>
                        </div>

                        <h3>Student-Focused</h3>

                        <p>
                            Built with students'
                            <br>needs in mind.
                        </p>

                    </div>


                    <!-- ALWAYS AVAILABLE -->
                    <div class="why-service-item">

                        <div class="why-service-icon support-icon">
                            <i class="bi bi-people"></i>
                        </div>

                        <h3>Always Available</h3>

                        <p>
                            Get support whenever
                            <br>you need it.
                        </p>

                    </div>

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
                        <h3>Ready to Find Your Next Hostel?</h3>
                        <span>Join thousands of students and professionals already using HostelBolt.</span>
                    </div>

                    <button class="get-started-btn">
                        Browse Hostels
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