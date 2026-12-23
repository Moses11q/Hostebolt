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
        <div class="login-right">
            <div class="login-card">

                <!-- USER ICON -->

                <div class="login-user-icon">
                    <i class="bi bi-person"></i>
                </div>

                <!-- HEADING -->
                <div class="login-heading">
                    <h2>Enter OTP</h2>
                    <p>
                        Welcome back! Please enter the OTP sent to your email address.
                    </p>
                </div>


                <form action="" method="POST" id="loginForm">

                    <!-- EMAIL -->
                    <div class="login-input-group">

                        <label for="loginEmail">One-Time Password</label>

                        <div class="login-input-box">
                            <i class="bi bi-envelope"></i>

                            <input type="otp" name="otp" id="otp" placeholder="Enter the OTP sent to your email"
                                required>
                        </div>

                    </div>




                    <!-- LOGIN BUTTON -->
                    <a href="<?= $websiteUrl ?>/new-password"
                        class="login-button <?= ($websiteAutoUrl == $websiteUrl . '/new-password') ? 'active' : ''; ?>"
                        id="enterOtpBtn" title="enterOtp">
                        Confirm
                    </a>



                    <!-- SIGN UP -->
                    <div class="login-signup">
                        <p>
                            Don't have an account?
                            <a href="signup.php">Sign Up</a>
                        </p>
                    </div>

                </form>

            </div>

        </div>

    </section>


    <?php include 'bottom-scripts.php'; ?>



</body>

</html>