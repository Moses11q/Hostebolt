<?php include 'alert.php' ?>

<header data-aos="fade-down" data-aos-duration="900">
    <div class="top-header">
        <div class="top-header-in">
            <div class="logo-li-div">

                <div class="logo-div">
                    <img src="<?php echo $websiteUrl; ?>/all-images/images/logo.png" alt="logo">
                </div>

                <!-- MOBILE MENU BUTTON -->
                <button class="menu-toggle" id="menuToggle" aria-label="Open navigation" aria-expanded="false">
                    <i class="bi bi-list"></i>
                </button>

                <!-- NAVIGATION SIDEBAR -->
                <div class="nav-wrapper" id="navWrapper">

                    <nav>
                        <ul>
                            <li <?php if (($websiteAutoUrl=="$websiteUrl/index")||($websiteAutoUrl=="$websiteUrl/")||($websiteAutoUrl=="$websiteUrl")) { ?>class="active"
                                <?php } ?>>
                                <a href="<?php echo $websiteUrl; ?>" title="Home Page">Home</a>
                            </li>

                            <li <?php if ($websiteAutoUrl=="$websiteUrl/hostels") { ?> class="active" <?php } ?>>
                                <a href="<?php echo $websiteUrl; ?>/hostels" title="Hostels">Hostels</a>
                            </li>

                            <li <?php if ($websiteAutoUrl=="$websiteUrl/about-us") { ?> class="active" <?php } ?>>
                                <a href="<?php echo $websiteUrl; ?>/about-us" title="About Us">About Us</a>
                            </li>

                            <li <?php if ($websiteAutoUrl=="$websiteUrl/our-services") { ?> class="active" <?php } ?>>
                                <a href="<?php echo $websiteUrl; ?>/our-services" title="Services">Services</a>
                            </li>

                            <li <?php if ($websiteAutoUrl=="$websiteUrl/review") { ?> class="active" <?php } ?>>
                                <a href="<?php echo $websiteUrl; ?>/review" title="Reviews">Reviews</a>
                            </li>

                            <li <?php if ($websiteAutoUrl=="$websiteUrl/faq") { ?> class="active" <?php } ?>>
                                <a href="<?php echo $websiteUrl; ?>/faq" title="FAQ">FAQ</a>
                            </li>

                            <li <?php if ($websiteAutoUrl=="$websiteUrl/contact-us") { ?> class="active" <?php } ?>>
                                <a href="<?php echo $websiteUrl; ?>/contact-us" title="Contact Us">Contact Us</a>
                            </li>
                        </ul>
                    </nav>

                    <!-- ACCOUNT BUTTONS -->
                    <div class="button-div">
                        <button class="btn" id="fetchUserBtn" title="Search">
                            <i class="bi bi-search"></i>
                        </button>

                        <a href="<?= $websiteUrl ?>/login-option"
                            class="loginBtn <?= ($websiteAutoUrl == $websiteUrl . '/logi-option') ? 'active' : ''; ?>"
                            id="loginBtn" title="Login">
                            Login
                        </a>


                        <a href="<?= $websiteUrl ?>/sign-up-options"
                            class="signUpBtn <?= ($websiteAutoUrl == $websiteUrl . '/sign-up-options') ? 'active' : ''; ?>"
                            id="signUpBtn" title="Sign-Up">
                            Sign Up
                        </a>
                        <!-- <button class="signUpBtn" id="signUpBtn" title="Sign Up">
                            Sign Up
                        </button> -->
                    </div>

                </div>
            </div>
        </div>
    </div>
</header>

<!-- MOBILE SIDEBAR OVERLAY -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>