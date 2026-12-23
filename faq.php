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
                        <span>Frequently Asked Questions</span>
                    </div>

                    <!-- <div class="tag-div">
                        <i class="bi bi-house-check-fill"></i>
                        <span>100% Verified Hostels</span>
                    </div> -->

                    <h1>
                        Frequently Asked
                        <span>Questions</span>
                    </h1>

                    <p>
                        Have questions about HostelBolt? We've got you covered! Explore our frequently asked questions
                        to find clear and helpful answers about our platform.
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

    <section class="faq-content-div">



        <!-- FAQ CATEGORIES SECTION -->
        <section class="faq-categories-section">
            <div class="faq-categories-container" data-aos="fade-up" data-aos-duration="900">

                <a href="#booking-faq" class="faq-category-card">
                    <div class="faq-category-icon">
                        <i class="bi bi-house-door-fill"></i>
                    </div>
                    <h3>Booking & Reservations</h3>
                </a>

                <a href="#payment-faq" class="faq-category-card">
                    <div class="faq-category-icon">
                        <i class="bi bi-credit-card-fill"></i>
                    </div>
                    <h3>Payments & Refunds</h3>
                </a>

                <a href="#hostel-faq" class="faq-category-card">
                    <div class="faq-category-icon">
                        <i class="bi bi-buildings-fill"></i>
                    </div>
                    <h3>Hostel Listings</h3>
                </a>

                <a href="#account-faq" class="faq-category-card">
                    <div class="faq-category-icon">
                        <i class="bi bi-person-fill"></i>
                    </div>
                    <h3>Account & Support</h3>
                </a>

            </div>


            <!-- COMMON QUESTIONS SECTION -->
            <section class="common-faq-section" data-aos="fade-up" data-aos-duration="900">
                <div class="common-faq-container">

                    <!-- SECTION HEADING -->
                    <div class="common-faq-heading">
                        <h2>Common <span>Questions</span></h2>
                        <div class="faq-heading-line"></div>
                    </div>

                    <!-- FAQ ACCORDION -->
                    <div class="faq-accordion">

                        <!-- QUESTION 1 -->
                        <div class="faq-item" id="account-faq">
                            <button class="faq-question" type="button" aria-expanded="true">
                                <span>What is HostelBolt?</span>
                                <i class="bi bi-chevron-down"></i>
                            </button>

                            <div class="faq-answer">
                                <p>
                                    HostelBolt is a student accommodation platform that helps
                                    you find, compare, and book verified hostels near your school.
                                    Our goal is to make hostel hunting easier, safer, and more
                                    convenient for students.
                                </p>
                            </div>
                        </div>

                        <!-- QUESTION 2 -->
                        <div class="faq-item" id="booking-faq">
                            <button class="faq-question" type="button" aria-expanded="false">
                                <span>How do I book a hostel on HostelBolt?</span>
                                <i class="bi bi-chevron-down"></i>
                            </button>

                            <div class="faq-answer">
                                <p>
                                    Booking a hostel is simple. Browse the available hostels,
                                    select your preferred option, check its details and facilities,
                                    then follow the booking instructions to complete your reservation.
                                </p>
                            </div>
                        </div>

                        <!-- QUESTION 3 -->
                        <div class="faq-item" id="hostel-faq">
                            <button class="faq-question" type="button" aria-expanded="false">
                                <span>Are the hostels on HostelBolt verified?</span>
                                <i class="bi bi-chevron-down"></i>
                            </button>

                            <div class="faq-answer">
                                <p>
                                    We aim to provide students with reliable accommodation options.
                                    Hostel listings are reviewed as part of our verification process
                                    before being presented as verified on the platform.
                                </p>
                            </div>
                        </div>

                        <!-- QUESTION 4 -->
                        <div class="faq-item" id="payment-faq">
                            <button class="faq-question" type="button" aria-expanded="false">
                                <span>What payment methods can I use?</span>
                                <i class="bi bi-chevron-down"></i>
                            </button>

                            <div class="faq-answer">
                                <p>
                                    Available payment methods will be displayed during the booking
                                    process. Please follow the payment instructions provided for
                                    your selected hostel.
                                </p>
                            </div>
                        </div>

                        <!-- QUESTION 5 -->
                        <div class="faq-item">
                            <button class="faq-question" type="button" aria-expanded="false">
                                <span>Can I cancel or change my booking?</span>
                                <i class="bi bi-chevron-down"></i>
                            </button>

                            <div class="faq-answer">
                                <p>
                                    Cancellation and booking changes depend on the applicable
                                    booking terms. Contact our support team for assistance with
                                    a reservation you have already made.
                                </p>
                            </div>
                        </div>

                        <!-- QUESTION 6 -->
                        <div class="faq-item">
                            <button class="faq-question" type="button" aria-expanded="false">
                                <span>How can I list my hostel on HostelBolt?</span>
                                <i class="bi bi-chevron-down"></i>
                            </button>

                            <div class="faq-answer">
                                <p>
                                    Hostel owners and managers interested in listing their
                                    properties can contact our team to learn about the registration
                                    and verification process.
                                </p>
                            </div>
                        </div>

                        <!-- QUESTION 7 -->
                        <div class="faq-item">
                            <button class="faq-question" type="button" aria-expanded="false">
                                <span>How do I contact HostelBolt support?</span>
                                <i class="bi bi-chevron-down"></i>
                            </button>

                            <div class="faq-answer">
                                <p>
                                    You can reach our support team through the Contact Us page.
                                    We'll be happy to assist you with questions about bookings,
                                    hostel listings, accounts, and other enquiries.
                                </p>
                            </div>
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
                            <h3>Still have questions?</h3>
                            <span>Can't find the answer you're looking for? Get in touch with our support team.</span>
                        </div>

                        <button class="get-started-btn">
                            Contact Support
                            <i class="bi bi-arrow-right"></i>
                        </button>

                    </div>
                </div>
            </section>
            <?php include 'footer.php'; ?>
        </section>
    </section>
    <?php include 'bottom-scripts.php'; ?>

</body>

</html>