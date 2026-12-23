<?php include 'config/constants.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <?php include 'meta.php'; ?>
    <title>Login | HostelBolt</title>
</head>

<body>
    <svg width="0" height="0" style="position:absolute;">
        <defs>
            <clipPath id="loginImageCurve" clipPathUnits="objectBoundingBox">
                <path d="
                M 0,0
                H 0.80
                C 0.98,0.02 1.02,0.25 0.99,0.43
                C 0.96,0.65 0.90,0.88 0.85,1
                H 0
                Z
            " />
            </clipPath>
        </defs>
    </svg>
    <!-- LOGIN SECTION -->
    <section class="login-page">

        <!-- LEFT IMAGE PANEL -->
        <div class="login-left">

            <div class="login-left-overlay"></div>
            <div class="login-left-image">
                <img src="<?php echo $websiteUrl; ?>/all-images/body-pix/hostelbolt white logo.png"
                    alt="HostelBolt Logo">
            </div>
            <div class="login-left-content">

                <h1>
                    Welcome Back to <br>
                    <span>HostelBolt</span>
                </h1>

                <div class="login-orange-line"></div>

                <p class="login-description">
                    Log in to continue finding, booking
                    and managing your hostel stay
                    with ease.
                </p>

                <!-- FEATURE 1 -->
                <div class="login-features">

                    <div class="login-feature">
                        <div class="login-feature-icon">
                            <i class="bi bi-search"></i>
                        </div>

                        <div class="login-feature-text">
                            <h3>Find Verified Hostels</h3>
                            <span>
                                Discover safe and comfortable hostels
                                close to your school.
                            </span>
                        </div>
                    </div>

                    <!-- FEATURE 2 -->
                    <div class="login-feature">
                        <div class="login-feature-icon">
                            <i class="bi bi-bookmark"></i>
                        </div>

                        <div class="login-feature-text">
                            <h3>Save Your Favourites</h3>
                            <span>
                                Keep track of hostels you love.
                            </span>
                        </div>
                    </div>

                    <!-- FEATURE 3 -->
                    <div class="login-feature">
                        <div class="login-feature-icon">
                            <i class="bi bi-calendar2-check"></i>
                        </div>

                        <div class="login-feature-text">
                            <h3>Book with Confidence</h3>
                            <span>
                                Manage your hostel bookings easily
                                from your account.
                            </span>
                        </div>
                    </div>

                </div>

            </div>

        </div>


        <!-- RIGHT LOGIN PANEL -->
        <section class="role-right-panel">

            <div class="role-selection-card">

                <div class="role-card-heading">

                    <div class="role-main-icon">
                        <i class="bi bi-people"></i>
                    </div>

                    <h2>Choose Your Account Type</h2>

                    <p>Select the option that best describes you.</p>

                </div>


                <!-- STUDENT -->
                <div class="role-option">

                    <div class="role-option-icon student-icon">
                        <i class="bi bi-mortarboard"></i>
                    </div>

                    <div class="role-option-details">
                        <h3>Student</h3>
                        <p>
                            Find, compare and book verified
                            hostels near your school.
                        </p>
                    </div>

                    <a href="<?= $websiteUrl ?>/sign-up"
                        class="role-continue-btn <?= ($websiteAutoUrl == $websiteUrl . '/sign-up') ? 'active' : ''; ?>"
                        id="loginBtn" title="Login">
                        Continue as Student
                        <i class="bi bi-arrow-right"></i>
                    </a>

                </div>


                <!-- LANDLORD -->
                <div class="role-option">

                    <div class="role-option-icon landlord-icon">
                        <i class="bi bi-buildings"></i>
                    </div>

                    <div class="role-option-details">
                        <h3>Landlord</h3>
                        <p>
                            List your hostels, manage rooms,
                            and handle booking requests.
                        </p>
                    </div>

                    <a href="<?= $websiteUrl ?>/sign-up"
                        class="role-continue-btn <?= ($websiteAutoUrl == $websiteUrl . '/sign-up') ? 'active' : ''; ?>"
                        id="loginBtn" title="Login">
                        Continue as Landlord
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>


                <!-- ADMIN -->
                <!-- <div class="role-option">

                    <div class="role-option-icon admin-icon">
                        <i class="bi bi-shield-check"></i>
                    </div>

                    <div class="role-option-details">
                        <h3>Administrator</h3>
                        <p>
                            Access the platform dashboard,
                            manage users, hostels and bookings.
                        </p>
                    </div>

                    <a href="<?= $websiteUrl ?>/sign-up"
                        class="role-continue-btn <?= ($websiteAutoUrl == $websiteUrl . '/sign-up') ? 'active' : ''; ?>"
                        id="loginBtn" title="Login">
                        Continue as Landlord
                        <i class="bi bi-arrow-right"></i>
                    </a>

                </div> -->


                <!-- LOGIN LINK -->
                <div class="role-login-link">
                    <span></span>

                    <p>
                        Already have an account?
                        <a href="<?= $websiteUrl ?>/login-option">Log In</a>
                    </p>

                    <span></span>
                </div>

            </div>

        </section>
    </section>


    <?php include 'bottom-scripts.php'; ?>

</body>

</html>