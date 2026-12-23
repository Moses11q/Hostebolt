<?php include 'config/constants.php'; ?>
<!DOCTYPE html
    PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http: //www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html lang="en" xmlns="http://www.w3.org/1999/xhtml">

<head>
    <?php include 'meta.php' ?>
    <title><?php echo $appName ?> | Find & Book Verified Hostels Online</title>
    <meta name="keywords"
        content="<?php echo $appName ?>, HostelBolt, hostel booking, verified hostels, student accommodation, hostel finder, hostel rentals, campus hostels, affordable hostels, off-campus housing, student housing Nigeria, hostel near me, direct hostel booking, hostel listing platform, university hostels, private hostels, hostel owners, accommodation booking, room rentals, no agent hostel booking, verified accommodation" />
    <meta name="description"
        content="Find and book verified hostels directly from trusted hostel owners with HostelBolt. Compare prices, locations, facilities, and secure comfortable student accommodation without paying agent fees." />
    <meta property="og:title" content="<?php echo $appName ?> | Find & Book Verified Hostels Online" />
    <meta property="og:image" content="<?php echo $websiteUrl ?>/all-images/plugin-pix/hostelbolt-preview.jpg" />
    <meta property="og:description"
        content="Discover verified hostels near your school, compare prices and facilities, and book directly with hostel owners. Fast, secure, and completely agent-free." />
    <meta property="og:type" content="website" />
    <meta property="og:url" content="<?php echo $websiteUrl ?>" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="<?php echo $appName ?> | Find & Book Verified Hostels Online" />
    <meta name="twitter:image" content="<?php echo $websiteUrl ?>/all-images/plugin-pix/hostelbolt-preview.jpeg" />
    <meta name="twitter:description"
        content="Search verified hostels, compare prices, and book directly with hostel owners using HostelBolt. No agents, no hidden fees—just trusted student accommodation." />
</head>


<body>
    <?php include 'header.php' ?>

    <section class="slide-section" data-aos="fade-up" data-aos-duration="900">
        <div class="slide-div">
            <div class="content-wrapper">
                <div class="content-div">
                    <div class="tag-div">
                        <i class="bi bi-house-door-fill"></i>
                        <span> Your Next Stay Awaits</span>
                    </div>
                    <h1>Find Verified Hostels <span>Without Agent</span></h1>
                    <p>Book directly with hostel owners and save money,
                        <br>time and stress. Your next hostel is just a few
                        click away.
                    </p>
                    <div class="search-div">
                        <div class="search">
                            <div class="icon-div">
                                <i class="bi bi-mortarboard-fill"></i>
                            </div>

                            <div class="text-div">
                                <h3>School</h3>

                                <select name="school" id="school">
                                    <option value="">Select School</option>
                                    <option>Gateway ICT Polytechnic</option>
                                    <option>University of Lagos (UNILAG)</option>
                                    <option>Lagos State University (LASU)</option>
                                    <option>Olabisi Onabanjo University (OOU)</option>
                                    <option>University of Ibadan (UI)</option>
                                    <option>Federal University of Agriculture Abeokuta (FUNAAB)</option>
                                    <option>Covenant University</option>
                                    <option>Babcock University</option>
                                </select>
                            </div>
                        </div>

                        <div class="search">
                            <div class="icon-div">
                                <i class="bi bi-geo-alt-fill"></i>
                            </div>

                            <div class="text-div">
                                <h3>Location</h3>

                                <select name="location" id="location">
                                    <option value="">Select Location</option>
                                    <option>Main Gate</option>
                                    <option>School Gate</option>
                                    <option>Campus Road</option>
                                    <option>Town</option>
                                    <option>Hostel Area</option>
                                    <option>Market Area</option>
                                    <option>Iyana Iyesi</option>
                                    <option>Sango</option>
                                </select>
                            </div>
                        </div>



                        <div class="search">
                            <div class="icon-div">
                                <i class="bi bi-tag-fill"></i>
                            </div>

                            <div class="text-div">
                                <h3>Price</h3>

                                <select name="price" id="price">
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



                        <button class="search search-btn">
                            <i class="bi bi-search"></i>
                            Search
                        </button>

                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="index-content-div">
        <div class="review-div" data-aos="fade-up" data-aos-duration="900">
            <div class="review-div-in">
                <div class="text-review">
                    <div class="icon-div"><i class="bi bi-shield-fill-check"></i></div>
                    <div class="text-review-in">
                        <h4>VERIFIED HOSTELS</h4>
                        <span>Only Trusted And Verified Hostels Are Listed</span>
                    </div>
                </div>
                <div class="text-review">
                    <div class="icon-div"><i class="bi bi-person-fill"></i></div>
                    <div class="text-review-in">
                        <h4>DIRECT CONTACT</h4>
                        <span>Talk To Owners Directly, No Middleman</span>
                    </div>
                </div>
                <div class="text-review">
                    <div class="icon-div"><i class="bi bi-dash-circle-fill"></i></div>
                    <div class="text-review-in">
                        <h4>NO EXTRA FEES</h4>
                        <span>Save Money And Book With Confidence</span>
                    </div>
                </div>
                <div class="text-review">
                    <div class="icon-div"><i class="bi bi-lock-fill"></i></div>
                    <div class="text-review-in">
                        <h4>SECURE BOOKING</h4>
                        <span>Your Safety And Privacy Are Our Priorities</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- FEATURED HOSTELS -->
        <section class="featured-section" data-aos="fade-up" data-aos-duration="900">
            <div class="body-div">
                <div class="body-div-in">
                    <div class="shop-text">
                        <h5><i class="bi bi-dash"></i> Featured Hostels</h5>
                        <span>Top-rated Hostels, Handpicked For You.</span>
                    </div>
                    <div class="shop-img-div">
                        <div class="shop-img-inner">
                            <img src="<?php echo $websiteUrl; ?>/all-images/body-pix/featured1.jpeg" alt="image"
                                title="Living Room" />
                            <div class="text-div">
                                <p>Moses Resident Hostel</p>
                                <span><i class="bi bi-geo-alt-fill"></i> Ode Remo, Ogun State</span>
                                <h5>₦150,000 <span>/session</span></h5>
                                <div class="house-details-icons">
                                    <!-- <div class="icon-details"><i class="bi bi-wifi"></i>WiFi</div> -->
                                    <div class="icon-details"><i class="bi bi-water"></i>Water</div>
                                    <div class="icon-details"><i class="bi bi-lightning-charge"></i>Power</div>
                                    <div class="icon-details"><i class="bi bi-shield-check"></i>Security</div>
                                </div>
                                <!-- <a href="<?= $websiteUrl ?>/view-hostel"
                                    class="view-details-btn <?= ($websiteAutoUrl == $websiteUrl . '/view-hostel') ? 'active' : ''; ?>"
                                    id="viewDetailsBtn" title="View Details">
                                    View Details <i class="bi bi-arrow-right"></i>
                                </a> -->

                                <a href="<?= $websiteUrl ?>/view-hostel"
                                    class="view-details-btn <?= ($websiteAutoUrl == $websiteUrl . '/view-hostel') ? 'active' : ''; ?>"
                                    id="viewDetailsBtn" title="View Details">
                                    View Details <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                        <div class="shop-img-inner">
                            <img src="<?php echo $websiteUrl; ?>/all-images/body-pix/featured2.jpeg" alt="image"
                                title="Bed Room" />
                            <div class="text-div">
                                <p>Daniel Hostel</p>
                                <span><i class="bi bi-geo-alt-fill"></i> Isara Remo, Ogun State</span>
                                <h5>₦120,000 <span>/session</span></h5>
                                <div class="house-details-icons">
                                    <!-- <div class="icon-details"><i class="bi bi-wifi"></i>WiFi</div> -->
                                    <div class="icon-details"><i class="bi bi-water"></i>Water</div>
                                    <div class="icon-details"><i class="bi bi-lightning-charge"></i>Power</div>
                                    <div class="icon-details"><i class="bi bi-shield-check"></i>Security</div>
                                </div>
                                <a href="<?= $websiteUrl ?>/view-hostel"
                                    class="view-details-btn <?= ($websiteAutoUrl == $websiteUrl . '/view-hostel') ? 'active' : ''; ?>"
                                    id="viewDetailsBtn" title="View Details">
                                    View Details <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                        <div class="shop-img-inner">
                            <img src="<?php echo $websiteUrl; ?>/all-images/body-pix/featured3.jpeg" alt="image"
                                title="Dinning Room" />
                            <div class="text-div">
                                <p>Tolu Hostel</p>
                                <span><i class="bi bi-geo-alt-fill"></i> Ipara Remo, Ogun State</span>
                                <h5>₦200,000 <span>/session</span></h5>
                                <div class="house-details-icons">
                                    <div class="icon-details"><i class="bi bi-crop"></i>CCTV</div>
                                    <div class="icon-details"><i class="bi bi-display"></i>AC</div>
                                    <!-- <div class="icon-details"><i class="bi bi-wifi"></i>WiFi</div> -->
                                    <div class="icon-details"><i class="bi bi-water"></i>Water</div>
                                    <div class="icon-details"><i class="bi bi-shield-check"></i>Security</div>
                                </div>
                                <a href="<?= $websiteUrl ?>/view-hostel"
                                    class="view-details-btn <?= ($websiteAutoUrl == $websiteUrl . '/view-hostel') ? 'active' : ''; ?>"
                                    id="viewDetailsBtn" title="View Details">
                                    View Details <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                        <div class="shop-img-inner">
                            <img src="<?php echo $websiteUrl; ?>/all-images/body-pix/featured4.jpeg" alt="image"
                                title="Dinning Room" />
                            <div class="text-div">
                                <p>Victory Hostel</p>
                                <span><i class="bi bi-geo-alt-fill"></i> Eposo Remo, Ogun State</span>
                                <h5>₦130,000 <span>/session</span></h5>
                                <div class="house-details-icons">
                                    <!-- <div class="icon-details"><i class="bi bi-wifi"></i>WiFi</div> -->
                                    <div class="icon-details"><i class="bi bi-water"></i>Water</div>
                                    <div class="icon-details"><i class="bi bi-lightning-charge"></i>Power</div>
                                    <div class="icon-details"><i class="bi bi-shield-check"></i>Security</div>
                                </div>
                                <a href="<?= $websiteUrl ?>/view-hostel"
                                    class="view-details-btn <?= ($websiteAutoUrl == $websiteUrl . '/view-hostel') ? 'active' : ''; ?>"
                                    id="viewDetailsBtn" title="View Details">
                                    View Details <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- LATEST HOSTELS -->
        <section class="latest-section" data-aos="fade-up" data-aos-duration="900">
            <div class="body-div">
                <div class="body-div-in">
                    <div class="shop-text">
                        <h5><i class="bi bi-dash"></i> Latest Hostels</h5>
                        <span>Newly Built Hostels, Just For You!</span>
                    </div>
                    <div class="shop-img-div">
                        <div class="shop-img-inner">
                            <img src="<?php echo $websiteUrl; ?>/all-images/body-pix/featured1.jpeg" alt="image"
                                title="Living Room" />
                            <div class="text-div">
                                <p>Moses Resident Hostel</p>
                                <span><i class="bi bi-geo-alt-fill"></i> Ode Remo, Ogun State</span>
                                <h5>₦150,000 <span>/session</span></h5>
                                <div class="house-details-icons">
                                    <!-- <div class="icon-details"><i class="bi bi-wifi"></i>WiFi</div> -->
                                    <div class="icon-details"><i class="bi bi-water"></i>Water</div>
                                    <div class="icon-details"><i class="bi bi-lightning-charge"></i>Power</div>
                                    <div class="icon-details"><i class="bi bi-shield-check"></i>Security</div>
                                </div>
                                <a href="<?= $websiteUrl ?>/view-hostel"
                                    class="view-details-btn <?= ($websiteAutoUrl == $websiteUrl . '/view-hostel') ? 'active' : ''; ?>"
                                    id="viewDetailsBtn" title="View Details">
                                    View Details <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                        <div class="shop-img-inner">
                            <img src="<?php echo $websiteUrl; ?>/all-images/body-pix/featured2.jpeg" alt="image"
                                title="Bed Room" />
                            <div class="text-div">
                                <p>Daniel Hostel</p>
                                <span><i class="bi bi-geo-alt-fill"></i> Isara Remo, Ogun State</span>
                                <h5>₦120,000 <span>/session</span></h5>
                                <div class="house-details-icons">
                                    <!-- <div class="icon-details"><i class="bi bi-wifi"></i>WiFi</div> -->
                                    <div class="icon-details"><i class="bi bi-water"></i>Water</div>
                                    <div class="icon-details"><i class="bi bi-lightning-charge"></i>Power</div>
                                    <div class="icon-details"><i class="bi bi-shield-check"></i>Security</div>
                                </div>
                                <a href="<?= $websiteUrl ?>/view-hostel"
                                    class="view-details-btn <?= ($websiteAutoUrl == $websiteUrl . '/view-hostel') ? 'active' : ''; ?>"
                                    id="viewDetailsBtn" title="View Details">
                                    View Details <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                        <div class="shop-img-inner">
                            <img src="<?php echo $websiteUrl; ?>/all-images/body-pix/featured3.jpeg" alt="image"
                                title="Dinning Room" />
                            <div class="text-div">
                                <p>Tolu Hostel</p>
                                <span><i class="bi bi-geo-alt-fill"></i> Ipara Remo, Ogun State</span>
                                <h5>₦200,000 <span>/session</span></h5>
                                <div class="house-details-icons">
                                    <div class="icon-details"><i class="bi bi-crop"></i>CCTV</div>
                                    <div class="icon-details"><i class="bi bi-display"></i>AC</div>
                                    <!-- <div class="icon-details"><i class="bi bi-wifi"></i>WiFi</div> -->
                                    <div class="icon-details"><i class="bi bi-water"></i>Water</div>
                                    <div class="icon-details"><i class="bi bi-shield-check"></i>Security</div>
                                </div>
                                <a href="<?= $websiteUrl ?>/view-hostel"
                                    class="view-details-btn <?= ($websiteAutoUrl == $websiteUrl . '/view-hostel') ? 'active' : ''; ?>"
                                    id="viewDetailsBtn" title="View Details">
                                    View Details <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                        <div class="shop-img-inner">
                            <img src="<?php echo $websiteUrl; ?>/all-images/body-pix/featured4.jpeg" alt="image"
                                title="Dinning Room" />
                            <div class="text-div">
                                <p>Victory Hostel</p>
                                <span><i class="bi bi-geo-alt-fill"></i> Eposo Remo, Ogun State</span>
                                <h5>₦130,000 <span>/session</span></h5>
                                <div class="house-details-icons">
                                    <!-- <div class="icon-details"><i class="bi bi-wifi"></i>WiFi</div> -->
                                    <div class="icon-details"><i class="bi bi-water"></i>Water</div>
                                    <div class="icon-details"><i class="bi bi-lightning-charge"></i>Power</div>
                                    <div class="icon-details"><i class="bi bi-shield-check"></i>Security</div>
                                </div>
                                <a href="<?= $websiteUrl ?>/view-hostel"
                                    class="view-details-btn <?= ($websiteAutoUrl == $websiteUrl . '/view-hostel') ? 'active' : ''; ?>"
                                    id="viewDetailsBtn" title="View Details">
                                    View Details <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- HOSTELS AROUND YOU -->
        <section class="featured-section" data-aos="fade-up" data-aos-duration="900">
            <div class="body-div">
                <div class="body-div-in">
                    <div class="shop-text">
                        <h5><i class="bi bi-dash"></i> Hostels Around You</h5>
                        <span>Top-rated Hostels, Handpicked For You.</span>
                    </div>
                    <div class="shop-img-div">
                        <div class="shop-img-inner">
                            <img src="<?php echo $websiteUrl; ?>/all-images/body-pix/featured1.jpeg" alt="image"
                                title="Living Room" />
                            <div class="text-div">
                                <p>Moses Resident Hostel</p>
                                <span><i class="bi bi-geo-alt-fill"></i> Ode Remo, Ogun State</span>
                                <h5>₦150,000 <span>/session</span></h5>
                                <div class="house-details-icons">
                                    <!-- <div class="icon-details"><i class="bi bi-wifi"></i>WiFi</div> -->
                                    <div class="icon-details"><i class="bi bi-water"></i>Water</div>
                                    <div class="icon-details"><i class="bi bi-lightning-charge"></i>Power</div>
                                    <div class="icon-details"><i class="bi bi-shield-check"></i>Security</div>
                                </div>
                                <a href="<?= $websiteUrl ?>/view-hostel"
                                    class="view-details-btn <?= ($websiteAutoUrl == $websiteUrl . '/view-hostel') ? 'active' : ''; ?>"
                                    id="viewDetailsBtn" title="View Details">
                                    View Details <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                        <div class="shop-img-inner">
                            <img src="<?php echo $websiteUrl; ?>/all-images/body-pix/featured2.jpeg" alt="image"
                                title="Bed Room" />
                            <div class="text-div">
                                <p>Daniel Hostel</p>
                                <span><i class="bi bi-geo-alt-fill"></i> Isara Remo, Ogun State</span>
                                <h5>₦120,000 <span>/session</span></h5>
                                <div class="house-details-icons">
                                    <!-- <div class="icon-details"><i class="bi bi-wifi"></i>WiFi</div> -->
                                    <div class="icon-details"><i class="bi bi-water"></i>Water</div>
                                    <div class="icon-details"><i class="bi bi-lightning-charge"></i>Power</div>
                                    <div class="icon-details"><i class="bi bi-shield-check"></i>Security</div>
                                </div>
                                <a href="<?= $websiteUrl ?>/view-hostel"
                                    class="view-details-btn <?= ($websiteAutoUrl == $websiteUrl . '/view-hostel') ? 'active' : ''; ?>"
                                    id="viewDetailsBtn" title="View Details">
                                    View Details <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                        <div class="shop-img-inner">
                            <img src="<?php echo $websiteUrl; ?>/all-images/body-pix/featured3.jpeg" alt="image"
                                title="Dinning Room" />
                            <div class="text-div">
                                <p>Tolu Hostel</p>
                                <span><i class="bi bi-geo-alt-fill"></i> Ipara Remo, Ogun State</span>
                                <h5>₦200,000 <span>/session</span></h5>
                                <div class="house-details-icons">
                                    <div class="icon-details"><i class="bi bi-crop"></i>CCTV</div>
                                    <div class="icon-details"><i class="bi bi-display"></i>AC</div>
                                    <!-- <div class="icon-details"><i class="bi bi-wifi"></i>WiFi</div> -->
                                    <div class="icon-details"><i class="bi bi-water"></i>Water</div>
                                    <div class="icon-details"><i class="bi bi-shield-check"></i>Security</div>
                                </div>
                                <a href="<?= $websiteUrl ?>/view-hostel"
                                    class="view-details-btn <?= ($websiteAutoUrl == $websiteUrl . '/view-hostel') ? 'active' : ''; ?>"
                                    id="viewDetailsBtn" title="View Details">
                                    View Details <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                        <div class="shop-img-inner">
                            <img src="<?php echo $websiteUrl; ?>/all-images/body-pix/featured4.jpeg" alt="image"
                                title="Dinning Room" />
                            <div class="text-div">
                                <p>Victory Hostel</p>
                                <span><i class="bi bi-geo-alt-fill"></i> Eposo Remo, Ogun State</span>
                                <h5>₦130,000 <span>/session</span></h5>
                                <div class="house-details-icons">
                                    <!-- <div class="icon-details"><i class="bi bi-wifi"></i>WiFi</div> -->
                                    <div class="icon-details"><i class="bi bi-water"></i>Water</div>
                                    <div class="icon-details"><i class="bi bi-lightning-charge"></i>Power</div>
                                    <div class="icon-details"><i class="bi bi-shield-check"></i>Security</div>
                                </div>
                                <a href="<?= $websiteUrl ?>/view-hostel"
                                    class="view-details-btn <?= ($websiteAutoUrl == $websiteUrl . '/view-hostel') ? 'active' : ''; ?>"
                                    id="viewDetailsBtn" title="View Details">
                                    View Details <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- OUR SERVICES -->
        <section class="service-section" data-aos="fade-up" data-aos-duration="900">
            <div class="body-div">
                <div class="body-div-in">
                    <div class="service-text">
                        <h5><i class="bi bi-dash"></i> Our Services</h5>
                        <span>Everything you need for a smooth hostel booking experience.</span>
                    </div>
                    <div class="service-card">
                        <div class="service-card-inner">
                            <div class="service-icon-text">
                                <div class="icon-div"><i class="bi bi-house-fill"></i></div>
                                <h4>Verified Hostels <span>We verify all hostels listed on our platform to ensure they
                                        meet our quality
                                        standards.</span></h4>
                            </div>
                        </div>
                        <div class="service-card-inner">
                            <div class="service-icon-text">
                                <div class="icon-div"><i class="bi bi-person-fill"></i></div>
                                <h4>Direct Contact <span>Communicate directly with hostel owners, eliminating the need
                                        for middlemen.</span></h4>
                            </div>
                        </div>
                        <div class="service-card-inner">
                            <div class="service-icon-text">
                                <div class="icon-div"><i class="bi bi-dash-circle-fill"></i></div>
                                <h4>No Extra Fees <span>Book with confidence knowing there are no hidden charges or
                                        extra fees.</span></h4>
                            </div>
                        </div>
                        <div class="service-card-inner">
                            <div class="service-icon-text">
                                <div class="icon-div"><i class="bi bi-headset"></i></i></div>
                                <h4>Customer Support <span>We're here to help you at every step.</span></h4>
                            </div>
                        </div>
                    </div>
        </section>
        <!-- CUSTOMER REVIEW -->
        <section class="review-section" data-aos="fade-up" data-aos-duration="900">
            <div class="body-div">
                <div class="body-div-in">
                    <div class="review-text">
                        <h5><i class="bi bi-dash"></i> Customer Reviews</h5>
                        <span>See what our customers are saying about their experience with us.</span>
                    </div>
                    <div class="review-card">
                        <div class="review-card-inner">
                            <div class="review-icon-text">
                                <div class="icon-div"><i class="bi bi-person-circle"></i></div>
                                <h4>
                                    <div class="star-icon"><i class="bi bi-star-fill"></i><i
                                            class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                            class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>John Doe
                                    <span>"I had a great experience booking my hostel through HostelBolt. The
                                        process was smooth and hassle-free."</span>
                                </h4>
                            </div>
                        </div>
                        <div class="review-card-inner">
                            <div class="review-icon-text">
                                <div class="icon-div"><i class="bi bi-person-circle"></i></div>

                                <h4>
                                    <div class="star-icon"><i class="bi bi-star-fill"></i><i
                                            class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                            class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>Jane Smith
                                    <span>"The verified hostels listed on HostelBolt gave me peace of mind. I
                                        highly recommend it!"</span>
                                </h4>
                            </div>
                        </div>
                        <div class="review-card-inner">
                            <div class="review-icon-text">
                                <div class="icon-div"><i class="bi bi-person-circle"></i></div>
                                <h4>
                                    <div class="star-icon"><i class="bi bi-star-fill"></i><i
                                            class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                            class="bi bi-star-fill"></i><i class="bi bi-star-half"></i></div>Mike
                                    Johnson <span>"Direct contact with hostel owners made my booking experience
                                        much easier. Thank you, HostelBolt!"</span>
                                </h4>
                            </div>
                        </div>
                        <!-- <div class="review-card-inner">
                            <div class="review-icon-text">
                                <div class="icon-div"><i class="bi bi-person-circle"></i></div>
                                <h4>
                                    <div class="star-icon"><i class="bi bi-star-fill"></i><i
                                            class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                            class="bi bi-star-fill"></i><i class="bi bi-star-half"></i></div>Mike
                                    Johnson <span>"Direct contact with hostel owners made my booking experience
                                        much easier. Thank you, HostelBolt!"</span>
                                </h4>
                            </div>
                        </div> -->
                    </div>
                </div>
            </div>
        </section>
        <!-- FREQUENTLY ASKED QUESTIONS -->
        <section class="faq-section" data-aos="fade-up" data-aos-duration="900">
            <div class="body-div">
                <div class="body-div-in">

                    <div class="review-text">
                        <h5><i class="bi bi-dash"></i> Frequently Asked Questions</h5>
                        <span>Quick answers to common questions.</span>
                    </div>

                    <div class="faq-questions">

                        <div class="questions">
                            <button class="question-btn">
                                How do I book a hostel on HostelBolt?
                                <i class="bi bi-plus"></i>
                            </button>
                            <div class="answer">
                                <p>Booking a hostel on HostelBolt is simple. Browse available hostels, select your
                                    preferred hostel, view its details and contact the hostel owner directly to proceed
                                    with your booking.</p>
                            </div>
                        </div>

                        <div class="questions">
                            <button class="question-btn">
                                Is there a fee for using the platform?
                                <i class="bi bi-plus"></i>
                            </button>
                            <div class="answer">
                                <p>No. HostelBolt allows students and other users to search and explore verified hostel
                                    listings without paying any extra platform or agent fees.</p>
                            </div>
                        </div>

                        <div class="questions">
                            <button class="question-btn">
                                How do I verify a hostel listing?
                                <i class="bi bi-plus"></i>
                            </button>
                            <div class="answer">
                                <p>HostelBolt displays verified hostel listings that have undergone our verification
                                    process. Look out for the verified badge when exploring available hostels.</p>
                            </div>
                        </div>

                        <div class="questions">
                            <button class="question-btn">
                                Can I contact the hostel owner directly?
                                <i class="bi bi-plus"></i>
                            </button>
                            <div class="answer">
                                <p>Yes. HostelBolt allows you to communicate directly with hostel owners so you can make
                                    enquiries and discuss booking arrangements without middlemen.</p>
                            </div>
                        </div>

                        <div class="questions">
                            <button class="question-btn">
                                What if I have an issue with my booking?
                                <i class="bi bi-plus"></i>
                            </button>
                            <div class="answer">
                                <p>If you experience any issues, you can reach out to our customer support team for
                                    assistance and guidance.</p>
                            </div>
                        </div>

                        <div class="questions">
                            <button class="question-btn">
                                Is HostelBolt available in all states?
                                <i class="bi bi-plus"></i>
                            </button>
                            <div class="answer">
                                <p>HostelBolt is working towards expanding its coverage to more locations, making it
                                    easier for students to find suitable accommodation across different states.</p>
                            </div>
                        </div>

                    </div>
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
                        <h3>Ready to Find Your Next Hostel?</h3>
                        <span>Join thousands of students and professionals already using HostelBolt.</span>
                    </div>

                    <button class="get-started-btn">
                        Get Started
                        <i class="bi bi-arrow-right"></i>
                    </button>

                </div>
            </div>
        </section>
        <?php include 'footer.php' ?>
    </section>


    <?php include 'bottom-scripts.php' ?>
</body>

</html>