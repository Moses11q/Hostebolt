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

    <div class="manage-students-wrapper">

        <!-- SIDEBAR -->
        <?php include 'sidebar.php'; ?>


        <!-- MAIN CONTENT -->
        <main class="register-admin-content">

            <!-- Page Heading -->
            <section class="register-admin-heading">
                <div class="register-admin-heading-left">
                    <div class="register-admin-heading-icon">
                        <i class="bi bi-person-fill-add"></i>
                    </div>

                    <div>
                        <h2>Register New Administrator</h2>
                        <p>Create a new admin account and assign role & permissions</p>
                    </div>
                </div>

                <div class="register-admin-notice">
                    <i class="bi bi-shield-check"></i>
                    <div>
                        <h4>Super Admin Authorization</h4>
                        <p>Only Super Admin can create new administrators.</p>
                    </div>
                </div>
            </section>


            <form action="" method="POST" class="register-admin-form">

                <div class="register-admin-layout">

                    <!-- LEFT COLUMN -->
                    <div class="register-admin-left">

                        <!-- Administrator Details -->
                        <section class="register-admin-card">

                            <div class="register-admin-card-header">
                                <h3>Administrator Details</h3>
                            </div>

                            <div class="register-admin-card-body">

                                <div class="register-admin-fields">

                                    <div class="register-admin-field">
                                        <label for="adminName">
                                            Full Name <span>*</span>
                                        </label>

                                        <div class="register-admin-input">
                                            <i class="bi bi-person"></i>
                                            <input type="text" id="adminName" name="full_name"
                                                placeholder="Enter administrator's full name" required>
                                        </div>
                                    </div>


                                    <div class="register-admin-field">
                                        <label for="adminEmail">
                                            Email Address <span>*</span>
                                        </label>

                                        <div class="register-admin-input">
                                            <i class="bi bi-envelope"></i>
                                            <input type="email" id="adminEmail" name="email"
                                                placeholder="Enter email address" required>
                                        </div>
                                    </div>


                                    <div class="register-admin-field">
                                        <label for="adminPhone">
                                            Phone Number <span>*</span>
                                        </label>

                                        <div class="register-admin-input">
                                            <i class="bi bi-telephone"></i>
                                            <input type="tel" id="adminPhone" name="phone"
                                                placeholder="Enter phone number" required>
                                        </div>
                                    </div>


                                    <div class="register-admin-field">
                                        <label for="adminPassword">
                                            Password <span>*</span>
                                        </label>

                                        <div class="register-admin-input">
                                            <i class="bi bi-lock"></i>
                                            <input type="password" id="adminPassword" name="password"
                                                placeholder="Create a strong password" required>

                                            <button type="button" class="register-admin-password-toggle"
                                                onclick="toggleAdminPassword()">
                                                <i class="bi bi-eye-slash" id="adminPasswordIcon"></i>
                                            </button>
                                        </div>
                                    </div>


                                    <div class="register-admin-field full-width">
                                        <label for="adminRole">
                                            Administrator Role <span>*</span>
                                        </label>

                                        <div class="register-admin-input">
                                            <i class="bi bi-briefcase"></i>

                                            <select name="role" id="adminRole" required>
                                                <option value="">Select Admin Role</option>
                                                <option value="super">Super Admin</option>
                                                <option value="operations">Operations Admin</option>
                                                <option value="verification">Verification Admin</option>
                                                <option value="support">Support Admin</option>
                                                <option value="content">Content Admin</option>
                                            </select>
                                        </div>
                                    </div>


                                    <div class="register-admin-field full-width">
                                        <label>Account Status <span>*</span></label>

                                        <label class="register-admin-status">
                                            <input type="checkbox" name="status" value="active" checked>

                                            <span class="register-admin-switch"></span>
                                            <span class="register-admin-status-text">
                                                Active Account
                                            </span>
                                        </label>
                                    </div>

                                </div>

                            </div>
                        </section>


                        <!-- Additional Information -->
                        <section class="register-admin-card">

                            <div class="register-admin-card-header">
                                <h3>Additional Information (Optional)</h3>
                            </div>

                            <div class="register-admin-card-body">

                                <div class="register-admin-additional">

                                    <div class="register-admin-field">
                                        <label for="adminDepartment">Department / Team</label>

                                        <div class="register-admin-input">
                                            <i class="bi bi-people"></i>

                                            <select name="department" id="adminDepartment">
                                                <option value="">Select Department</option>
                                                <option value="super">Super Admin</option>
                                                <option value="operations">Operations</option>
                                                <option value="verification">Verification</option>
                                                <option value="support">Customer Support</option>
                                                <option value="content">Content Management</option>
                                            </select>
                                        </div>
                                    </div>


                                    <!-- <div class="register-admin-field">
                                        <label for="adminNotes">Notes</label>

                                        <textarea name="notes" id="adminNotes"
                                            placeholder="Add any additional notes..."></textarea>
                                    </div> -->

                                </div>

                            </div>
                        </section>

                    </div>


                    <!-- RIGHT COLUMN -->
                    <div class="register-admin-right">

                        <!-- Permissions -->
                        <section class="register-admin-card">

                            <div class="register-admin-card-header">
                                <h3>Assign Permissions</h3>
                            </div>

                            <div class="register-admin-card-body">

                                <p class="register-admin-permission-intro">
                                    Select the modules and actions this administrator can access.
                                </p>


                                <div class="register-admin-permissions">

                                    <!-- Dashboard -->
                                    <label class="register-admin-permission">
                                        <input type="checkbox" name="permissions[]" value="dashboard" checked>

                                        <span class="register-admin-check"></span>

                                        <span class="register-admin-permission-icon">
                                            <i class="bi bi-bar-chart-fill"></i>
                                        </span>

                                        <span class="register-admin-permission-info">
                                            <strong>Dashboard</strong>
                                            <small>View dashboard and statistics</small>
                                        </span>
                                    </label>


                                    <!-- Students -->
                                    <label class="register-admin-permission">
                                        <input type="checkbox" name="permissions[]" value="students">

                                        <span class="register-admin-check"></span>

                                        <span class="register-admin-permission-icon">
                                            <i class="bi bi-people-fill"></i>
                                        </span>

                                        <span class="register-admin-permission-info">
                                            <strong>Student Management</strong>
                                            <small>Manage students and their accounts</small>
                                        </span>
                                    </label>


                                    <!-- Landlords -->
                                    <label class="register-admin-permission">
                                        <input type="checkbox" name="permissions[]" value="landlords">

                                        <span class="register-admin-check"></span>

                                        <span class="register-admin-permission-icon">
                                            <i class="bi bi-buildings-fill"></i>
                                        </span>

                                        <span class="register-admin-permission-info">
                                            <strong>Landlord Management</strong>
                                            <small>Manage landlords and their accounts</small>
                                        </span>
                                    </label>


                                    <!-- Hostels -->
                                    <label class="register-admin-permission">
                                        <input type="checkbox" name="permissions[]" value="hostels">

                                        <span class="register-admin-check"></span>

                                        <span class="register-admin-permission-icon">
                                            <i class="bi bi-house-door-fill"></i>
                                        </span>

                                        <span class="register-admin-permission-info">
                                            <strong>Hostel Management</strong>
                                            <small>Manage hostels and listings</small>
                                        </span>
                                    </label>


                                    <!-- Bookings -->
                                    <label class="register-admin-permission">
                                        <input type="checkbox" name="permissions[]" value="bookings">

                                        <span class="register-admin-check"></span>

                                        <span class="register-admin-permission-icon">
                                            <i class="bi bi-calendar3"></i>
                                        </span>

                                        <span class="register-admin-permission-info">
                                            <strong>Booking Management</strong>
                                            <small>View and manage bookings</small>
                                        </span>
                                    </label>


                                    <!-- Payments -->
                                    <label class="register-admin-permission">
                                        <input type="checkbox" name="permissions[]" value="payments">

                                        <span class="register-admin-check"></span>

                                        <span class="register-admin-permission-icon">
                                            <i class="bi bi-credit-card-fill"></i>
                                        </span>

                                        <span class="register-admin-permission-info">
                                            <strong>Payments & Transactions</strong>
                                            <small>View and manage payments</small>
                                        </span>
                                    </label>


                                    <!-- Reviews -->
                                    <label class="register-admin-permission">
                                        <input type="checkbox" name="permissions[]" value="reviews">

                                        <span class="register-admin-check"></span>

                                        <span class="register-admin-permission-icon">
                                            <i class="bi bi-star-fill"></i>
                                        </span>

                                        <span class="register-admin-permission-info">
                                            <strong>Reviews & Reports</strong>
                                            <small>View reviews and reports</small>
                                        </span>
                                    </label>


                                    <!-- Settings -->
                                    <label class="register-admin-permission">
                                        <input type="checkbox" name="permissions[]" value="settings">

                                        <span class="register-admin-check"></span>

                                        <span class="register-admin-permission-icon">
                                            <i class="bi bi-gear-fill"></i>
                                        </span>

                                        <span class="register-admin-permission-info">
                                            <strong>Settings</strong>
                                            <small>Manage permitted platform settings</small>
                                        </span>
                                    </label>

                                </div>

                            </div>
                        </section>


                        <!-- Form Actions -->
                        <div class="register-admin-actions">

                            <button type="reset" class="register-admin-reset-btn">
                                <i class="bi bi-arrow-counterclockwise"></i>
                                Reset Form
                            </button>

                            <button type="submit" name="register_admin" class="register-admin-submit-btn">

                                <i class="bi bi-person-plus-fill"></i>
                                Create Administrator

                            </button>

                        </div>

                    </div>

                </div>

            </form>

        </main>


        <script>
        function toggleAdminPassword() {
            const password = document.getElementById('adminPassword');
            const icon = document.getElementById('adminPasswordIcon');

            if (password.type === 'password') {
                password.type = 'text';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
            } else {
                password.type = 'password';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            }
        }
        </script>

    </div>


    <script>
    const sidebarToggle = document.getElementById('sidebarToggle');
    const adminSidebar = document.getElementById('adminSidebar');

    sidebarToggle.addEventListener('click', function() {
        adminSidebar.classList.toggle('sidebar-open');
    });
    </script>

</body>

</html>