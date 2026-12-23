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
        <main class="manage-students-main">



            </section>
            <!-- ALL ADMINISTRATORS SECTION -->
            <section class="students-management-panel">

                <!-- SECTION HEADER -->
                <div class="students-panel-header">

                    <div class="students-panel-title">
                        <i class="bi bi-shield-lock-fill"></i>
                        <h2>All Administrators (16)</h2>
                    </div>

                    <div class="students-panel-actions">

                        <div class="students-search">
                            <i class="bi bi-search"></i>
                            <input type="search" placeholder="Search by name, email or role...">
                        </div>

                        <button type="button" class="students-filter-btn">
                            <i class="bi bi-funnel"></i>
                            Filter
                            <i class="bi bi-chevron-down"></i>
                        </button>

                        <button type="button" class="students-export-btn">
                            <i class="bi bi-download"></i>
                            Export
                        </button>

                        <button type="button" class="students-add-btn">
                            <i class="bi bi-plus-circle-fill"></i>
                            Register New Admin
                        </button>

                    </div>

                </div>


                <!-- ADMINISTRATORS TABLE -->
                <div class="students-table-wrapper">

                    <table class="students-table">

                        <thead>
                            <tr>
                                <th class="student-checkbox-column">
                                    <input type="checkbox" aria-label="Select all administrators">
                                </th>

                                <th>Administrator <i class="bi bi-arrow-down-up"></i></th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Access Level</th>
                                <th>Last Login</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>

                            <!-- SUPER ADMIN -->
                            <tr>
                                <td>
                                    <input type="checkbox" aria-label="Select Super Admin">
                                </td>

                                <td>
                                    <div class="student-name">
                                        <img src="<?php echo $websiteUrl; ?>/all-images/body-pix/student1.png"
                                            alt="Super Admin">
                                        <span>Super Admin</span>
                                    </div>
                                </td>

                                <td>admin@hostelbolt.com</td>

                                <td>
                                    <span class="student-status active">Super Admin</span>
                                </td>

                                <td>Full Access</td>

                                <td>10 Dec 2026, 09:24 AM</td>

                                <td>
                                    <span class="student-status active">Active</span>
                                </td>

                                <td>
                                    <div class="student-action-buttons">

                                        <button type="button" class="student-view-btn" title="View Administrator">
                                            <i class="bi bi-eye-fill"></i>
                                        </button>

                                        <button type="button" class="student-edit-btn" title="Edit Administrator">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>

                                        <button type="button" class="student-delete-btn" title="More Actions">
                                            <i class="bi bi-three-dots-vertical"></i>
                                        </button>

                                    </div>
                                </td>
                            </tr>


                            <!-- OPERATIONS ADMIN -->
                            <tr>
                                <td>
                                    <input type="checkbox" aria-label="Select Adebayo Okunola">
                                </td>

                                <td>
                                    <div class="student-name">
                                        <img src="<?php echo $websiteUrl; ?>/all-images/body-pix/student2.png"
                                            alt="Adebayo Okunola">
                                        <span>Adebayo Okunola</span>
                                    </div>
                                </td>

                                <td>operations@hostelbolt.com</td>

                                <td>
                                    <span class="student-status active">Operations Admin</span>
                                </td>

                                <td>Students, Landlords, Bookings, Payments</td>

                                <td>09 Dec 2026, 04:18 PM</td>

                                <td>
                                    <span class="student-status active">Active</span>
                                </td>

                                <td>
                                    <div class="student-action-buttons">

                                        <button type="button" class="student-view-btn" title="View Administrator">
                                            <i class="bi bi-eye-fill"></i>
                                        </button>

                                        <button type="button" class="student-edit-btn" title="Edit Administrator">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>

                                        <button type="button" class="student-delete-btn" title="More Actions">
                                            <i class="bi bi-three-dots-vertical"></i>
                                        </button>

                                    </div>
                                </td>
                            </tr>


                            <!-- VERIFICATION ADMIN -->
                            <tr>
                                <td>
                                    <input type="checkbox" aria-label="Select Chioma Emeka">
                                </td>

                                <td>
                                    <div class="student-name">
                                        <img src="<?php echo $websiteUrl; ?>/all-images/body-pix/student3.png"
                                            alt="Chioma Emeka">
                                        <span>Chioma Emeka</span>
                                    </div>
                                </td>

                                <td>verify@hostelbolt.com</td>

                                <td>
                                    <span class="student-status pending">Verification Admin</span>
                                </td>

                                <td>Hostel & Landlord Verification</td>

                                <td>09 Dec 2026, 11:03 AM</td>

                                <td>
                                    <span class="student-status active">Active</span>
                                </td>

                                <td>
                                    <div class="student-action-buttons">

                                        <button type="button" class="student-view-btn" title="View Administrator">
                                            <i class="bi bi-eye-fill"></i>
                                        </button>

                                        <button type="button" class="student-edit-btn" title="Edit Administrator">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>

                                        <button type="button" class="student-delete-btn" title="More Actions">
                                            <i class="bi bi-three-dots-vertical"></i>
                                        </button>

                                    </div>
                                </td>
                            </tr>


                            <!-- SUPPORT ADMIN -->
                            <tr>
                                <td>
                                    <input type="checkbox" aria-label="Select Ibrahim Yusuf">
                                </td>

                                <td>
                                    <div class="student-name">
                                        <img src="<?php echo $websiteUrl; ?>/all-images/body-pix/student4.png"
                                            alt="Ibrahim Yusuf">
                                        <span>Ibrahim Yusuf</span>
                                    </div>
                                </td>

                                <td>support@hostelbolt.com</td>

                                <td>
                                    <span class="student-status active">Support Admin</span>
                                </td>

                                <td>Students, Bookings, Reviews</td>

                                <td>08 Dec 2026, 06:27 PM</td>

                                <td>
                                    <span class="student-status active">Active</span>
                                </td>

                                <td>
                                    <div class="student-action-buttons">

                                        <button type="button" class="student-view-btn" title="View Administrator">
                                            <i class="bi bi-eye-fill"></i>
                                        </button>

                                        <button type="button" class="student-edit-btn" title="Edit Administrator">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>

                                        <button type="button" class="student-delete-btn" title="More Actions">
                                            <i class="bi bi-three-dots-vertical"></i>
                                        </button>

                                    </div>
                                </td>
                            </tr>


                            <!-- CONTENT ADMIN -->
                            <tr>
                                <td>
                                    <input type="checkbox" aria-label="Select Tolu Martins">
                                </td>

                                <td>
                                    <div class="student-name">
                                        <img src="<?php echo $websiteUrl; ?>/all-images/body-pix/student5.png"
                                            alt="Tolu Martins">
                                        <span>Tolu Martins</span>
                                    </div>
                                </td>

                                <td>content@hostelbolt.com</td>

                                <td>
                                    <span class="student-status pending">Content Admin</span>
                                </td>

                                <td>Hostels, Listings, Reports</td>

                                <td>02 Dec 2026, 10:15 AM</td>

                                <td>
                                    <span class="student-status suspended">Inactive</span>
                                </td>

                                <td>
                                    <div class="student-action-buttons">

                                        <button type="button" class="student-view-btn" title="View Administrator">
                                            <i class="bi bi-eye-fill"></i>
                                        </button>

                                        <button type="button" class="student-edit-btn" title="Edit Administrator">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>

                                        <button type="button" class="student-delete-btn" title="More Actions">
                                            <i class="bi bi-three-dots-vertical"></i>
                                        </button>

                                    </div>
                                </td>
                            </tr>

                            <!-- SUPER ADMIN -->
                            <tr>
                                <td>
                                    <input type="checkbox" aria-label="Select Super Admin">
                                </td>

                                <td>
                                    <div class="student-name">
                                        <img src="<?php echo $websiteUrl; ?>/all-images/body-pix/student1.png"
                                            alt="Super Admin">
                                        <span>Super Admin</span>
                                    </div>
                                </td>

                                <td>admin@hostelbolt.com</td>

                                <td>
                                    <span class="student-status active">Super Admin</span>
                                </td>

                                <td>Full Access</td>

                                <td>10 Dec 2026, 09:24 AM</td>

                                <td>
                                    <span class="student-status active">Active</span>
                                </td>

                                <td>
                                    <div class="student-action-buttons">

                                        <button type="button" class="student-view-btn" title="View Administrator">
                                            <i class="bi bi-eye-fill"></i>
                                        </button>

                                        <button type="button" class="student-edit-btn" title="Edit Administrator">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>

                                        <button type="button" class="student-delete-btn" title="More Actions">
                                            <i class="bi bi-three-dots-vertical"></i>
                                        </button>

                                    </div>
                                </td>
                            </tr>


                            <!-- OPERATIONS ADMIN -->
                            <tr>
                                <td>
                                    <input type="checkbox" aria-label="Select Adebayo Okunola">
                                </td>

                                <td>
                                    <div class="student-name">
                                        <img src="<?php echo $websiteUrl; ?>/all-images/body-pix/student2.png"
                                            alt="Adebayo Okunola">
                                        <span>Adebayo Okunola</span>
                                    </div>
                                </td>

                                <td>operations@hostelbolt.com</td>

                                <td>
                                    <span class="student-status active">Operations Admin</span>
                                </td>

                                <td>Students, Landlords, Bookings, Payments</td>

                                <td>09 Dec 2026, 04:18 PM</td>

                                <td>
                                    <span class="student-status active">Active</span>
                                </td>

                                <td>
                                    <div class="student-action-buttons">

                                        <button type="button" class="student-view-btn" title="View Administrator">
                                            <i class="bi bi-eye-fill"></i>
                                        </button>

                                        <button type="button" class="student-edit-btn" title="Edit Administrator">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>

                                        <button type="button" class="student-delete-btn" title="More Actions">
                                            <i class="bi bi-three-dots-vertical"></i>
                                        </button>

                                    </div>
                                </td>
                            </tr>


                            <!-- VERIFICATION ADMIN -->
                            <tr>
                                <td>
                                    <input type="checkbox" aria-label="Select Chioma Emeka">
                                </td>

                                <td>
                                    <div class="student-name">
                                        <img src="<?php echo $websiteUrl; ?>/all-images/body-pix/student3.png"
                                            alt="Chioma Emeka">
                                        <span>Chioma Emeka</span>
                                    </div>
                                </td>

                                <td>verify@hostelbolt.com</td>

                                <td>
                                    <span class="student-status pending">Verification Admin</span>
                                </td>

                                <td>Hostel & Landlord Verification</td>

                                <td>09 Dec 2026, 11:03 AM</td>

                                <td>
                                    <span class="student-status active">Active</span>
                                </td>

                                <td>
                                    <div class="student-action-buttons">

                                        <button type="button" class="student-view-btn" title="View Administrator">
                                            <i class="bi bi-eye-fill"></i>
                                        </button>

                                        <button type="button" class="student-edit-btn" title="Edit Administrator">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>

                                        <button type="button" class="student-delete-btn" title="More Actions">
                                            <i class="bi bi-three-dots-vertical"></i>
                                        </button>

                                    </div>
                                </td>
                            </tr>


                            <!-- SUPPORT ADMIN -->
                            <tr>
                                <td>
                                    <input type="checkbox" aria-label="Select Ibrahim Yusuf">
                                </td>

                                <td>
                                    <div class="student-name">
                                        <img src="<?php echo $websiteUrl; ?>/all-images/body-pix/student4.png"
                                            alt="Ibrahim Yusuf">
                                        <span>Ibrahim Yusuf</span>
                                    </div>
                                </td>

                                <td>support@hostelbolt.com</td>

                                <td>
                                    <span class="student-status active">Support Admin</span>
                                </td>

                                <td>Students, Bookings, Reviews</td>

                                <td>08 Dec 2026, 06:27 PM</td>

                                <td>
                                    <span class="student-status active">Active</span>
                                </td>

                                <td>
                                    <div class="student-action-buttons">

                                        <button type="button" class="student-view-btn" title="View Administrator">
                                            <i class="bi bi-eye-fill"></i>
                                        </button>

                                        <button type="button" class="student-edit-btn" title="Edit Administrator">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>

                                        <button type="button" class="student-delete-btn" title="More Actions">
                                            <i class="bi bi-three-dots-vertical"></i>
                                        </button>

                                    </div>
                                </td>
                            </tr>


                            <!-- CONTENT ADMIN -->
                            <tr>
                                <td>
                                    <input type="checkbox" aria-label="Select Tolu Martins">
                                </td>

                                <td>
                                    <div class="student-name">
                                        <img src="<?php echo $websiteUrl; ?>/all-images/body-pix/student5.png"
                                            alt="Tolu Martins">
                                        <span>Tolu Martins</span>
                                    </div>
                                </td>

                                <td>content@hostelbolt.com</td>

                                <td>
                                    <span class="student-status pending">Content Admin</span>
                                </td>

                                <td>Hostels, Listings, Reports</td>

                                <td>02 Dec 2026, 10:15 AM</td>

                                <td>
                                    <span class="student-status suspended">Inactive</span>
                                </td>

                                <td>
                                    <div class="student-action-buttons">

                                        <button type="button" class="student-view-btn" title="View Administrator">
                                            <i class="bi bi-eye-fill"></i>
                                        </button>

                                        <button type="button" class="student-edit-btn" title="Edit Administrator">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>

                                        <button type="button" class="student-delete-btn" title="More Actions">
                                            <i class="bi bi-three-dots-vertical"></i>
                                        </button>

                                    </div>
                                </td>
                            </tr>

                            <!-- SUPPORT ADMIN -->
                            <tr>
                                <td>
                                    <input type="checkbox" aria-label="Select Ibrahim Yusuf">
                                </td>

                                <td>
                                    <div class="student-name">
                                        <img src="<?php echo $websiteUrl; ?>/all-images/body-pix/student4.png"
                                            alt="Ibrahim Yusuf">
                                        <span>Ibrahim Yusuf</span>
                                    </div>
                                </td>

                                <td>support@hostelbolt.com</td>

                                <td>
                                    <span class="student-status active">Support Admin</span>
                                </td>

                                <td>Students, Bookings, Reviews</td>

                                <td>08 Dec 2026, 06:27 PM</td>

                                <td>
                                    <span class="student-status active">Active</span>
                                </td>

                                <td>
                                    <div class="student-action-buttons">

                                        <button type="button" class="student-view-btn" title="View Administrator">
                                            <i class="bi bi-eye-fill"></i>
                                        </button>

                                        <button type="button" class="student-edit-btn" title="Edit Administrator">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>

                                        <button type="button" class="student-delete-btn" title="More Actions">
                                            <i class="bi bi-three-dots-vertical"></i>
                                        </button>

                                    </div>
                                </td>
                            </tr>






                        </tbody>

                    </table>

                </div>


                <!-- TABLE FOOTER / PAGINATION -->
                <div class="students-table-footer">

                    <p>Showing 1 to 11 of 16 administrators</p>

                    <div class="students-pagination">

                        <button type="button" title="First page">
                            <i class="bi bi-chevron-double-left"></i>
                        </button>

                        <button type="button" title="Previous page">
                            <i class="bi bi-chevron-left"></i>
                        </button>

                        <button type="button" class="current-page">1</button>
                        <button type="button">2</button>
                        <button type="button">3</button>
                        <button type="button">4</button>

                        <button type="button" title="Next page">
                            <i class="bi bi-chevron-right"></i>
                        </button>

                        <button type="button" title="Last page">
                            <i class="bi bi-chevron-double-right"></i>
                        </button>

                    </div>

                </div>

            </section>
        </main>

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