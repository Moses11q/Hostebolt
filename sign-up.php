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
                    Create Your <br>
                    <span>HostelBolt Account</span>
                </h1>

                <div class="login-orange-line"></div>

                <p class="login-description">
                    Join HostelBolt today to find, book, and manage verified hostels near your school with ease.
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

            <div class="signup-card">

                <!-- USER ICON -->

                <div class="login-user-icon">
                    <i class="bi bi-person-add"></i>
                </div>

                <!-- HEADING -->
                <div class="login-heading">
                    <h2>Create Your Account</h2>
                    <p>
                        It only takes a few seconds to get started.
                    </p>
                </div>


                <form action="" method="POST" id="signupForm">

                    <!-- FIRST NAME AND LAST NAME -->
                    <div class="signup-name-group">

                        <div class="login-input-group">
                            <label for="firstName">First Name</label>

                            <div class="login-input-box">
                                <i class="bi bi-person"></i>

                                <input type="text" name="firstName" id="firstName" placeholder="Enter your first name"
                                    autocomplete="given-name" required>
                            </div>
                        </div>

                        <div class="login-input-group">
                            <label for="lastName">Last Name</label>

                            <div class="login-input-box">
                                <i class="bi bi-person"></i>

                                <input type="text" name="lastName" id="lastName" placeholder="Enter your last name"
                                    autocomplete="family-name" required>
                            </div>
                        </div>

                    </div>


                    <!-- EMAIL -->
                    <div class="login-input-group">

                        <label for="signupEmail">Email Address</label>

                        <div class="login-input-box">
                            <i class="bi bi-envelope"></i>

                            <input type="email" name="email" id="signupEmail" placeholder="Enter your email address"
                                autocomplete="email" required>
                        </div>

                    </div>


                    <!-- PASSWORD -->
                    <div class="signup-password-group">
                        <div class="login-input-group">

                            <label for="signupPassword">Password</label>

                            <div class="login-input-box">
                                <i class="bi bi-lock"></i>

                                <input type="password" name="password" id="signupPassword"
                                    placeholder="Create a password" autocomplete="new-password" required>

                                <i class="bi bi-eye-slash password-toggle" id="toggleSignupPassword"></i>
                            </div>

                        </div>


                        <!-- CONFIRM PASSWORD -->
                        <div class="login-input-group">

                            <label for="confirmPassword">Confirm Password</label>

                            <div class="login-input-box">
                                <i class="bi bi-lock"></i>

                                <input type="password" name="confirmPassword" id="confirmPassword"
                                    placeholder="Confirm your password" autocomplete="new-password" required>

                                <i class="bi bi-eye-slash password-toggle" id="toggleConfirmPassword"></i>
                            </div>

                        </div>
                    </div>

                    <!-- SIGN UP BUTTON -->
                    <button type="submit" name="signup" class="login-button">
                        Create Account
                    </button>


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
                            <span>Continue with Google</span>
                        </button>

                        <button type="button" class="social-button">
                            <i class="bi bi-apple"></i>
                            <span>Continue with Apple</span>
                        </button>

                    </div>


                    <!-- SIGN UP -->
                    <div class="login-signup">
                        <p>
                            Already have an account?
                            <a href="<?= $websiteUrl ?>/login-options">Log In</a>
                        </p>
                    </div>

                </form>

            </div>

        </div>

    </section>


    <?php include 'bottom-scripts.php'; ?>



    <script>
    // SIGNUP PASSWORD TOGGLE
    const toggleSignupPassword = document.getElementById('toggleSignupPassword');
    const signupPassword = document.getElementById('signupPassword');

    toggleSignupPassword.addEventListener('click', function() {

        if (signupPassword.type === 'password') {
            signupPassword.type = 'text';
            this.classList.replace('bi-eye-slash', 'bi-eye');
        } else {
            signupPassword.type = 'password';
            this.classList.replace('bi-eye', 'bi-eye-slash');
        }

    });


    // CONFIRM PASSWORD TOGGLE
    const toggleConfirmPassword = document.getElementById('toggleConfirmPassword');
    const confirmPassword = document.getElementById('confirmPassword');

    toggleConfirmPassword.addEventListener('click', function() {

        if (confirmPassword.type === 'password') {
            confirmPassword.type = 'text';
            this.classList.replace('bi-eye-slash', 'bi-eye');
        } else {
            confirmPassword.type = 'password';
            this.classList.replace('bi-eye', 'bi-eye-slash');
        }

    });
    </script>

</body>

</html>