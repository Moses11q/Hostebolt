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
                        <span>Hostels</span>
                    </div>

                    <!-- <div class="tag-div">
                        <i class="bi bi-house-check-fill"></i>
                        <span>100% Verified Hostels</span>
                    </div> -->

                    <h1>
                        Browse Verified Hostels
                        <span>Near You</span>
                    </h1>

                    <p>
                        Discover a wide range of comfortable, secure, and affordable hostels conveniently located around
                        your school, giving you the freedom to find accommodation that perfectly suits your needs and
                        budget.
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
    <section class="hostel-filter-section">
        <div class="hostel-filter-container">

            <form class="hostel-filter-form">

                <!-- School -->
                <div class="filter-item">
                    <div class="filter-icon">
                        <i class="bi bi-mortarboard-fill"></i>
                    </div>

                    <div class="filter-input">
                        <label for="filterSchool">School</label>
                        <select name="school" id="filterSchool">
                            <option value="">Select School</option>
                            <option>Gateway ICT Polytechnic</option>
                            <option>University of Lagos (UNILAG)</option>
                            <option>Lagos State University (LASU)</option>
                            <option>Olabisi Onabanjo University (OOU)</option>
                            <option>University of Ibadan (UI)</option>
                            <option>FUNAAB</option>
                            <option>Covenant University</option>
                            <option>Babcock University</option>
                        </select>
                    </div>
                </div>

                <!-- Location -->
                <div class="filter-item">
                    <div class="filter-icon">
                        <i class="bi bi-geo-alt-fill"></i>
                    </div>

                    <div class="filter-input">
                        <label for="filterLocation">Location</label>
                        <select name="location" id="filterLocation">
                            <option value="">Any Location</option>
                            <option>Main Gate</option>
                            <option>School Gate</option>
                            <option>Campus Road</option>
                            <option>Town</option>
                            <option>Hostel Area</option>
                            <option>Market Area</option>
                            <option>Agbero</option>
                            <option>Sango</option>
                        </select>
                    </div>
                </div>

                <!-- Price -->
                <div class="filter-item">
                    <div class="filter-icon">
                        <i class="bi bi-tag-fill"></i>
                    </div>

                    <div class="filter-input">
                        <label for="filterPrice">Price Range</label>
                        <select name="price" id="filterPrice">
                            <option value="">Any Price</option>
                            <option>₦30,000 - ₦50,000</option>
                            <option>₦50,000 - ₦80,000</option>
                            <option>₦80,000 - ₦100,000</option>
                            <option>₦100,000 - ₦150,000</option>
                            <option>₦150,000 - ₦200,000</option>
                            <option>₦200,000 - ₦300,000</option>
                            <option>₦300,000 - ₦500,000</option>
                            <option>Above ₦500,000</option>
                        </select>
                    </div>
                </div>

                <!-- Hostel Type -->
                <div class="filter-item">
                    <div class="filter-icon">
                        <i class="bi bi-building"></i>
                    </div>

                    <div class="filter-input">
                        <label for="filterType">Hostel Type</label>
                        <select name="hostelType" id="filterType">
                            <option value="">All Types</option>
                            <option>Self Contain</option>
                            <option>Single Room</option>
                            <option>Shared Apartment</option>
                            <option>Room and Parlour</option>
                        </select>
                    </div>
                </div>

                <!-- Gender -->
                <div class="filter-item">
                    <div class="filter-icon">
                        <i class="bi bi-people-fill"></i>
                    </div>

                    <div class="filter-input">
                        <label for="filterGender">Gender</label>
                        <select name="gender" id="filterGender">
                            <option value="">Any Gender</option>
                            <option>Male</option>
                            <option>Female</option>
                            <option>Mixed</option>
                        </select>
                    </div>
                </div>

                <!-- Search Button -->
                <button type="submit" class="hostel-filter-btn">
                    <i class="bi bi-search"></i>
                    Search
                </button>

            </form>

        </div>
    </section>

    <section class="hostel-content-div" data-aos="fade-up" data-aos-duration="900">
        <section class="hostel-results-section">
            <div class="hostel-results-container">

                <!-- RESULTS HEADER -->
                <div class="hostel-results-header">

                    <div class="results-total">
                        <h3>Showing 1 - 12 of 48 Hostels</h3>
                    </div>

                    <div class="results-controls">

                        <div class="sort-control">
                            <label for="sortHostels">Sort by:</label>
                            <select name="sort" id="sortHostels">
                                <option>Most Popular</option>
                                <option>Lowest Price</option>
                                <option>Highest Price</option>
                                <option>Highest Rated</option>
                            </select>
                        </div>

                        <div class="listing-view">
                            <button type="button" class="active" title="Grid View">
                                <i class="bi bi-grid-fill"></i>
                            </button>

                            <button type="button" title="List View">
                                <i class="bi bi-list-ul"></i>
                            </button>
                        </div>

                    </div>
                </div>


                <!-- HOSTEL CARDS -->
                <div class="hostel-cards-grid">

                    <!-- CARD 1 -->
                    <div class="hostel-list-card">
                        <div class="hostel-list-image">
                            <img src="all-images/body-pix/featured1.jpeg" alt="General Residence Hostel">

                            <span class="hostel-verified">
                                <i class="bi bi-patch-check-fill"></i> Verified
                            </span>

                            <button class="hostel-like" type="button">
                                <i class="bi bi-heart"></i>
                            </button>
                        </div>

                        <div class="hostel-list-content">
                            <div class="hostel-name-rating">
                                <h3>General Residence Hostel</h3>
                                <div class="hostel-rating">
                                    <i class="bi bi-star-fill"></i>
                                    <span>4.7 <small>(124)</small></span>
                                </div>
                            </div>

                            <div class="hostel-list-location">
                                <i class="bi bi-geo-alt-fill"></i>
                                <span>Gateway ICT Polytechnic, Sapaade</span>
                            </div>

                            <div class="hostel-list-facilities">
                                <!-- <span><i class="bi bi-wifi"></i> Wi-Fi</span> -->
                                <span><i class="bi bi-lightning-fill"></i> 24/7 Power</span>
                                <span><i class="bi bi-shield-check"></i> Security</span>
                                <span><i class="bi bi-car-front-fill"></i> Parking</span>
                            </div>

                            <div class="hostel-list-footer">
                                <div class="hostel-list-price">
                                    <strong>₦80,000</strong>
                                    <span>/session</span>
                                </div>
                                <a href="#" class="hostel-details-btn">
                                    View Details <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>


                    <!-- CARD 2 -->
                    <div class="hostel-list-card">
                        <div class="hostel-list-image">
                            <img src="all-images/body-pix/featured2.jpeg" alt="Riverside Hostel">

                            <span class="hostel-verified">
                                <i class="bi bi-patch-check-fill"></i> Verified
                            </span>

                            <button class="hostel-like" type="button">
                                <i class="bi bi-heart"></i>
                            </button>
                        </div>

                        <div class="hostel-list-content">
                            <div class="hostel-name-rating">
                                <h3>Riverside Hostel</h3>
                                <div class="hostel-rating">
                                    <i class="bi bi-star-fill"></i>
                                    <span>4.6 <small>(98)</small></span>
                                </div>
                            </div>

                            <div class="hostel-list-location">
                                <i class="bi bi-geo-alt-fill"></i>
                                <span>LASU, Ojo</span>
                            </div>

                            <div class="hostel-list-facilities">
                                <!-- <span><i class="bi bi-wifi"></i> Wi-Fi</span> -->
                                <span><i class="bi bi-snow"></i> AC</span>
                                <span><i class="bi bi-shield-check"></i> Security</span>
                                <span><i class="bi bi-car-front-fill"></i> Parking</span>
                            </div>

                            <div class="hostel-list-footer">
                                <div class="hostel-list-price">
                                    <strong>₦70,000</strong>
                                    <span>/session</span>
                                </div>
                                <a href="#" class="hostel-details-btn">
                                    View Details <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>


                    <!-- CARD 3 -->
                    <div class="hostel-list-card">
                        <div class="hostel-list-image">
                            <img src="all-images/body-pix/featured3.jpeg" alt="Green Valley Hostel">

                            <span class="hostel-verified">
                                <i class="bi bi-patch-check-fill"></i> Verified
                            </span>

                            <button class="hostel-like" type="button">
                                <i class="bi bi-heart"></i>
                            </button>
                        </div>

                        <div class="hostel-list-content">
                            <div class="hostel-name-rating">
                                <h3>Green Valley Hostel</h3>
                                <div class="hostel-rating">
                                    <i class="bi bi-star-fill"></i>
                                    <span>4.8 <small>(150)</small></span>
                                </div>
                            </div>

                            <div class="hostel-list-location">
                                <i class="bi bi-geo-alt-fill"></i>
                                <span>UNILAG, Yaba</span>
                            </div>

                            <div class="hostel-list-facilities">
                                <!-- <span><i class="bi bi-wifi"></i> Wi-Fi</span> -->
                                <span><i class="bi bi-snow"></i> AC</span>
                                <span><i class="bi bi-person-arms-up"></i> Borehole</span>
                                <span><i class="bi bi-shield-check"></i> Security</span>
                            </div>

                            <div class="hostel-list-footer">
                                <div class="hostel-list-price">
                                    <strong>₦100,000</strong>
                                    <span>/session</span>
                                </div>
                                <a href="#" class="hostel-details-btn">
                                    View Details <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>


                    <!-- CARD 4 -->
                    <div class="hostel-list-card">
                        <div class="hostel-list-image">
                            <img src="all-images/body-pix/featured4.jpeg" alt="Sunrise Hostel">

                            <span class="hostel-verified">
                                <i class="bi bi-patch-check-fill"></i> Verified
                            </span>

                            <button class="hostel-like" type="button">
                                <i class="bi bi-heart"></i>
                            </button>
                        </div>

                        <div class="hostel-list-content">
                            <div class="hostel-name-rating">
                                <h3>Sunrise Hostel</h3>
                                <div class="hostel-rating">
                                    <i class="bi bi-star-fill"></i>
                                    <span>4.5 <small>(87)</small></span>
                                </div>
                            </div>

                            <div class="hostel-list-location">
                                <i class="bi bi-geo-alt-fill"></i>
                                <span>OOU, Ago-Iwoye</span>
                            </div>

                            <div class="hostel-list-facilities">
                                <!-- <span><i class="bi bi-wifi"></i> Wi-Fi</span> -->
                                <span><i class="bi bi-shield-check"></i> Security</span>
                                <span><i class="bi bi-car-front-fill"></i> Parking</span>
                                <span><i class="bi bi-check-circle"></i> Good Environment</span>
                            </div>

                            <div class="hostel-list-footer">
                                <div class="hostel-list-price">
                                    <strong>₦60,000</strong>
                                    <span>/session</span>
                                </div>
                                <a href="#" class="hostel-details-btn">
                                    View Details <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>


                    <!-- CARD 5 -->
                    <div class="hostel-list-card">
                        <div class="hostel-list-image">
                            <img src="all-images/body-pix/featured1.jpeg" alt="Royal Heights Hostel">

                            <span class="hostel-verified">
                                <i class="bi bi-patch-check-fill"></i> Verified
                            </span>

                            <button class="hostel-like" type="button">
                                <i class="bi bi-heart"></i>
                            </button>
                        </div>

                        <div class="hostel-list-content">
                            <div class="hostel-name-rating">
                                <h3>Royal Heights Hostel</h3>
                                <div class="hostel-rating">
                                    <i class="bi bi-star-fill"></i>
                                    <span>4.7 <small>(112)</small></span>
                                </div>
                            </div>

                            <div class="hostel-list-location">
                                <i class="bi bi-geo-alt-fill"></i>
                                <span>FUNAAB, Abeokuta</span>
                            </div>

                            <div class="hostel-list-facilities">
                                <!-- <span><i class="bi bi-wifi"></i> Wi-Fi</span> -->
                                <span><i class="bi bi-snow"></i> AC</span>
                                <span><i class="bi bi-shield-check"></i> Security</span>
                                <span><i class="bi bi-car-front-fill"></i> Parking</span>
                            </div>

                            <div class="hostel-list-footer">
                                <div class="hostel-list-price">
                                    <strong>₦75,000</strong>
                                    <span>/session</span>
                                </div>
                                <a href="#" class="hostel-details-btn">
                                    View Details <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>


                    <!-- CARD 6 -->
                    <div class="hostel-list-card">
                        <div class="hostel-list-image">
                            <img src="all-images/body-pix/featured2.jpeg" alt="Campus Link Hostel">

                            <span class="hostel-verified">
                                <i class="bi bi-patch-check-fill"></i> Verified
                            </span>

                            <button class="hostel-like" type="button">
                                <i class="bi bi-heart"></i>
                            </button>
                        </div>

                        <div class="hostel-list-content">
                            <div class="hostel-name-rating">
                                <h3>Campus Link Hostel</h3>
                                <div class="hostel-rating">
                                    <i class="bi bi-star-fill"></i>
                                    <span>4.6 <small>(79)</small></span>
                                </div>
                            </div>

                            <div class="hostel-list-location">
                                <i class="bi bi-geo-alt-fill"></i>
                                <span>Babcock University, Ilishan</span>
                            </div>

                            <div class="hostel-list-facilities">
                                <!-- <span><i class="bi bi-wifi"></i> Wi-Fi</span> -->
                                <span><i class="bi bi-lightning-fill"></i> 24/7 Power</span>
                                <span><i class="bi bi-shield-check"></i> Security</span>
                                <span><i class="bi bi-car-front-fill"></i> Parking</span>
                            </div>

                            <div class="hostel-list-footer">
                                <div class="hostel-list-price">
                                    <strong>₦85,000</strong>
                                    <span>/session</span>
                                </div>
                                <a href="#" class="hostel-details-btn">
                                    View Details <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                </div>


                <!-- PAGINATION -->
                <div class="hostel-pagination">
                    <button class="active" type="button">1</button>
                    <button type="button">2</button>
                    <button type="button">3</button>
                    <button type="button">4</button>
                    <button type="button">
                        <i class="bi bi-chevron-right"></i>
                    </button>
                </div>

            </div>
        </section>
        <!-- READY TO FIND YOUR NEXT HOSTEL -->
        <section class="get-started-section" data-aos="fade-up" data-aos-duration="900">
            <div class="get-started-div">
                <div class="get-started-content">

                    <div class="get-started-icon">
                        <i class="bi bi-mortarboard-fill"></i>
                    </div>

                    <div class="get-started-text">
                        <h3>Can't Find What You Are looking For?</h3>
                        <span>Cantact Us and we'll help you find the perfect hostel.</span>
                    </div>

                    <button class="get-started-btn">
                        Contact Us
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