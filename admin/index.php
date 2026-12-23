<?php include '../config/constants.php'; ?>
<?php include 'config/functions.php'; ?>
<!DOCTYPE html
    PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http: //www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html lang="en" xmlns="http://www.w3.org/1999/xhtml">

<head>
    <?php include 'meta.php' ?>
    <title><?php echo $appName ?> | Admin Portal</title>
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
                    <h2>Log In to Your Account</h2>
                    <p>
                        Please enter your details to continue.
                    </p>
                </div>


                <form action="" method="POST" id="loginForm">

                    <!-- EMAIL -->
                    <div class="login-input-group">

                        <label for="loginEmail">Email Address</label>

                        <div class="login-input-box">
                            <i class="bi bi-envelope"></i>

                            <input type="email" name="email" id="loginEmail" placeholder="Enter your email"
                                autocomplete="email">
                        </div>

                    </div>


                    <!-- PASSWORD -->
                    <div class="login-input-group">

                        <label for="loginPassword">Password</label>

                        <div class="login-input-box">
                            <i class="bi bi-lock"></i>

                            <input type="password" name="password" id="loginPassword" placeholder="Enter your password"
                                autocomplete="current-password">

                            <i class="bi bi-eye-slash password-toggle" id="togglePassword"></i>
                        </div>

                    </div>


                    <!-- FORGOT PASSWORD -->
                    <div class="login-forgot">
                        <a href="<?php echo $websiteUrl; ?>/admin/reset-password" title="Reset Password">
                            Forgot Password?
                        </a>
                    </div>


                    <!-- LOGIN BUTTON -->
                    <!-- <button type="submit" name="login" class="login-button">
                        Log In
                    </button> -->

                    <a href="<?= $websiteUrl ?>/admin/admin-dashboard"
                        class="login-button <?= ($websiteAutoUrl == $websiteUrl . '/admin/admin-dashboard') ? 'active' : ''; ?>"
                        id="loginButton" title="Log In">
                        Log In
                    </a>


                    <!-- DIVIDER -->
                    <div class="login-divider">
                        <span></span>
                        <p>Or Continue With</p>
                        <span></span>
                    </div>


                    <!-- SOCIAL LOGIN -->
                    <div class="login-social">

                        <button type="button" class="social-button">
                            <i class="bi bi-google"></i>
                            <span>Log in with Google</span>
                        </button>

                        <button type="button" class="social-button">
                            <i class="bi bi-apple"></i>
                            <span>Log in with Apple</span>
                        </button>

                    </div>


                    <!-- SIGN UP -->
                    <div class="login-signup">
                        <p>
                            Don't have an account?
                            <a href="<?= $websiteUrl ?>/sign-up-options">Sign Up</a>
                        </p>
                    </div>

                </form>

            </div>

        </div>

    </section>


    <?php include 'bottom-scripts.php'; ?>


    <script>
    const togglePassword = document.getElementById('togglePassword');
    const loginPassword = document.getElementById('loginPassword');

    togglePassword.addEventListener('click', function() {

        if (loginPassword.type === 'password') {
            loginPassword.type = 'text';
            this.classList.replace('bi-eye-slash', 'bi-eye');
        } else {
            loginPassword.type = 'password';
            this.classList.replace('bi-eye', 'bi-eye-slash');
        }

    });
    </script>

</body>

</html>