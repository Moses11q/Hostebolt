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
                        <span>Reviews</span>
                    </div>

                    <!-- <div class="tag-div">
                        <i class="bi bi-house-check-fill"></i>
                        <span>100% Verified Hostels</span>
                    </div> -->

                    <h1>
                        Reviews of Hostels on
                        <span>HostelBolt</span>
                    </h1>

                    <p>
                        Read about how our platform has made hostel hunting easier, helped students find safe and
                        affordable places to stay, and provided a smooth, stress-free booking experience.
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

    <section class="reviews-content-div">


        <!-- REVIEWS STATISTICS SECTION -->
        <section class="review-stats-section" data-aos="fade-up" data-aos-duration="900">
            <div class="review-stats-container">

                <div class="review-stat-card">
                    <div class="review-stat-icon">
                        <i class="bi bi-star-fill"></i>
                    </div>
                    <div class="review-stat-info">
                        <h2>4.8/5</h2>
                        <p>Average Rating</p>
                    </div>
                </div>

                <div class="review-stat-card">
                    <div class="review-stat-icon">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <div class="review-stat-info">
                        <h2>1,200+</h2>
                        <p>Student Reviews</p>
                    </div>
                </div>

                <div class="review-stat-card">
                    <div class="review-stat-icon">
                        <i class="bi bi-buildings-fill"></i>
                    </div>
                    <div class="review-stat-info">
                        <h2>500+</h2>
                        <p>Verified Hostels</p>
                    </div>
                </div>

                <div class="review-stat-card">
                    <div class="review-stat-icon">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <div class="review-stat-info">
                        <h2>98%</h2>
                        <p>Student Satisfaction</p>
                    </div>
                </div>

            </div>
        </section>

        <!-- WHAT OUR STUDENTS SAY SECTION -->
        <section class="student-reviews-section">
            <div class="student-reviews-container">

                <div class="student-reviews-heading">
                    <h2>What Our <span>Students Say</span></h2>
                    <div class="heading-line"></div>
                    <p>
                        Real reviews from students who have found and booked
                        hostels through HostelBolt.
                    </p>
                </div>

                <div class="student-reviews-grid">

                    <!-- REVIEW 1 -->
                    <div class="student-review-card">
                        <div class="student-review-profile">
                            <img src="all-images/body-pix/student1.png" alt="Adebayo">
                            <div class="student-review-user">
                                <h3>Adebayo T.</h3>
                                <p>UNIOSUN</p>
                            </div>
                        </div>

                        <div class="student-review-stars">
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                        </div>

                        <div class="student-review-message">
                            <i class="bi bi-quote"></i>
                            <p>
                                HostelBolt made it so easy to find a clean and
                                affordable hostel near my school. The booking
                                process was smooth and stress-free.
                            </p>
                        </div>
                    </div>

                    <!-- REVIEW 2 -->
                    <div class="student-review-card">
                        <div class="student-review-profile">
                            <img src="all-images/body-pix/student2.png" alt="Tosin">
                            <div class="student-review-user">
                                <h3>Tosin A.</h3>
                                <p>OAU</p>
                            </div>
                        </div>

                        <div class="student-review-stars">
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                        </div>

                        <div class="student-review-message">
                            <i class="bi bi-quote"></i>
                            <p>
                                I love how the hostels are verified. The place I
                                booked was exactly as shown on the platform.
                                Highly recommend!
                            </p>
                        </div>
                    </div>

                    <!-- REVIEW 3 -->
                    <div class="student-review-card">
                        <div class="student-review-profile">
                            <img src="all-images/body-pix/student3.png" alt="Daniel">
                            <div class="student-review-user">
                                <h3>Daniel O.</h3>
                                <p>FUTA</p>
                            </div>
                        </div>

                        <div class="student-review-stars">
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                        </div>

                        <div class="student-review-message">
                            <i class="bi bi-quote"></i>
                            <p>
                                The platform is simple, fast, and very
                                student-friendly. I got a great hostel within
                                my budget in no time.
                            </p>
                        </div>
                    </div>

                    <!-- REVIEW 4 -->
                    <div class="student-review-card">
                        <div class="student-review-profile">
                            <img src="all-images/body-pix/student4.png" alt="Blessing">
                            <div class="student-review-user">
                                <h3>Blessing E.</h3>
                                <p>OAU</p>
                            </div>
                        </div>

                        <div class="student-review-stars">
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                        </div>

                        <div class="student-review-message">
                            <i class="bi bi-quote"></i>
                            <p>
                                Customer support was super helpful when I had
                                a question about my booking. HostelBolt really
                                cares about students.
                            </p>
                        </div>
                    </div>

                    <!-- REVIEW 5 -->
                    <div class="student-review-card">
                        <div class="student-review-profile">
                            <img src="all-images/body-pix/student5.png" alt="Ibrahim">
                            <div class="student-review-user">
                                <h3>Ibrahim K.</h3>
                                <p>UNILAG</p>
                            </div>
                        </div>

                        <div class="student-review-stars">
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                        </div>

                        <div class="student-review-message">
                            <i class="bi bi-quote"></i>
                            <p>
                                I was able to compare different hostels, check
                                their features, and book the one that fit my
                                needs. Great experience!
                            </p>
                        </div>
                    </div>

                    <!-- REVIEW 6 -->
                    <div class="student-review-card">
                        <div class="student-review-profile">
                            <img src="all-images/body-pix/student.png" alt="Mercy">
                            <div class="student-review-user">
                                <h3>Mercy D.</h3>
                                <p>LAUTECH</p>
                            </div>
                        </div>

                        <div class="student-review-stars">
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                        </div>

                        <div class="student-review-message">
                            <i class="bi bi-quote"></i>
                            <p>
                                A reliable and trustworthy platform for students.
                                The hostel was safe, comfortable, and closer to
                                my faculty than I expected.
                            </p>
                        </div>
                    </div>

                </div>

                <div class="load-more-reviews">
                    <button type="button">
                        Load More Reviews
                        <i class="bi bi-chevron-down"></i>
                    </button>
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
                        <h3>Have a HostelBolt Experience?</h3>
                        <span>Share your story and help others find their perfect accommodation.</span>
                    </div>

                    <button class="get-started-btn">
                        Write a Review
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