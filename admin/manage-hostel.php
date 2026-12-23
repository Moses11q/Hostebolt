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

            <!-- TOPBAR -->
            <header class="admin-topbar">

                <div class="topbar-left">
                    <button class="sidebar-toggle" id="sidebarToggle">
                        <i class="bi bi-list"></i>
                    </button>

                    <h2>Manage Hostels</h2>
                </div>

                <div class="topbar-right">

                    <div class="admin-search">
                        <i class="bi bi-search"></i>
                        <input type="search" placeholder="Search students, hostels, bookings...">
                    </div>

                    <button class="notification-btn">
                        <i class="bi bi-bell"></i>
                        <span></span>
                    </button>

                    <div class="topbar-profile">
                        <div class="topbar-avatar">SA</div>
                        <span>Super Admin</span>
                        <i class="bi bi-chevron-down"></i>
                    </div>

                </div>

            </header>


            <!-- DASHBOARD CONTENT -->
            <div class="dashboard-content">

                <!-- PAGE HEADING -->
                <section class="dashboard-welcome">

                    <div>
                        <h1>
                            <i class="bi bi-house-door-fill"></i>
                            Manage Hostels
                        </h1>

                        <p>View, manage and oversee all hostels on the platform.</p>
                    </div>

                    <button class="date-selector" type="button">
                        <i class="bi bi-shield-check"></i>
                        Hostel Management
                        <i class="bi bi-chevron-down"></i>
                    </button>

                </section>


                <!-- STATISTICS -->
                <section class="statistics-grid">

                    <!-- TOTAL HOSTELS -->
                    <div class="stat-card students-card">

                        <div class="stat-icon">
                            <i class="bi bi-house-door-fill"></i>
                        </div>

                        <div class="stat-info">
                            <p>Total Hostels</p>
                            <h2>248</h2>
                        </div>

                    </div>


                    <!-- APPROVED HOSTELS -->
                    <div class="stat-card bookings-card">

                        <div class="stat-icon">
                            <i class="bi bi-check-circle-fill"></i>
                        </div>

                        <div class="stat-info">
                            <p>Approved Hostels</p>
                            <h2>231</h2>
                        </div>

                    </div>


                    <!-- PENDING HOSTELS -->
                    <div class="stat-card hostels-card">

                        <div class="stat-icon">
                            <i class="bi bi-clock-fill"></i>
                        </div>

                        <div class="stat-info">
                            <p>Pending Approval</p>
                            <h2>12</h2>
                        </div>

                    </div>


                    <!-- REJECTED HOSTELS -->
                    <div class="stat-card revenue-card">

                        <div class="stat-icon">
                            <i class="bi bi-x-circle-fill"></i>
                        </div>

                        <div class="stat-info">
                            <p>Rejected Hostels</p>
                            <h2>5</h2>
                        </div>

                    </div>

                </section>


                <!-- ALL HOSTELS SECTION -->
                <section class="students-management-panel">

                    <!-- SECTION HEADER -->
                    <div class="students-panel-header">

                        <div class="students-panel-title">
                            <i class="bi bi-buildings-fill"></i>
                            <h2>All Hostels (248)</h2>
                        </div>


                        <div class="students-panel-actions">

                            <!-- SEARCH -->
                            <div class="students-search">
                                <i class="bi bi-search"></i>

                                <input type="search" placeholder="Search by hostel name, location or landlord...">
                            </div>


                            <!-- LOCATION FILTER -->
                            <button type="button" class="students-filter-btn">
                                <i class="bi bi-geo-alt-fill"></i>
                                All Locations
                                <i class="bi bi-chevron-down"></i>
                            </button>


                            <!-- STATUS FILTER -->
                            <button type="button" class="students-filter-btn">
                                <i class="bi bi-funnel"></i>
                                All Status
                                <i class="bi bi-chevron-down"></i>
                            </button>


                            <!-- LANDLORD FILTER -->
                            <button type="button" class="students-filter-btn">
                                <i class="bi bi-buildings-fill"></i>
                                All Landlords
                                <i class="bi bi-chevron-down"></i>
                            </button>


                            <!-- EXPORT -->
                            <button type="button" class="students-export-btn">
                                <i class="bi bi-download"></i>
                                Export
                            </button>


                            <!-- ADD HOSTEL -->
                            <button type="button" class="students-add-btn">
                                <i class="bi bi-plus-lg"></i>
                                Add Hostel
                            </button>

                        </div>

                    </div>


                    <!-- HOSTELS TABLE -->
                    <div class="students-table-wrapper">

                        <table class="students-table">

                            <thead>
                                <tr>

                                    <th class="student-checkbox-column">
                                        <input type="checkbox" aria-label="Select all hostels">
                                    </th>

                                    <th>Hostel Image</th>

                                    <th>Hostel Name</th>

                                    <th>Location</th>

                                    <th>Landlord</th>

                                    <th>Rooms</th>

                                    <th>Status</th>

                                    <th>Listed On</th>

                                    <th>Actions</th>

                                </tr>
                            </thead>


                            <tbody>

                                <!-- HOSTEL 1 -->
                                <tr>

                                    <td>
                                        <input type="checkbox" aria-label="Select Greenview Hostel">
                                    </td>

                                    <td>
                                        <div class="student-name">
                                            <img src="<?php echo $websiteUrl; ?>/all-images/body-pix/featured1.jpeg"
                                                alt="Greenview Hostel">
                                        </div>
                                    </td>

                                    <td>
                                        <div class="student-name">
                                            <span>
                                                <strong>Daniel Hostel</strong><br>
                                                Comfort Redefined
                                            </span>
                                        </div>
                                    </td>

                                    <td>
                                        <i class="bi bi-geo-alt-fill"></i>
                                        Sapaade, Ogun State
                                    </td>

                                    <td>
                                        <div class="student-name">
                                            <img src="<?php echo $websiteUrl; ?>/all-images/body-pix/student1.png"
                                                alt="Emeka Johnson">
                                            <span>Emeka Johnson</span>
                                        </div>
                                    </td>

                                    <td>
                                        <i class="bi bi-house-door-fill"></i> 24
                                    </td>

                                    <td>
                                        <span class="student-status active">
                                            Approved
                                        </span>
                                    </td>

                                    <td>16 Dec 2026</td>

                                    <td>
                                        <div class="student-action-buttons">

                                            <button type="button" class="student-view-btn" title="View Hostel">
                                                <i class="bi bi-eye-fill"></i>
                                            </button>

                                            <button type="button" class="student-edit-btn" title="Edit Hostel">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>

                                            <button type="button" class="student-delete-btn" title="More Actions">
                                                <i class="bi bi-three-dots-vertical"></i>
                                            </button>

                                        </div>
                                    </td>

                                </tr>


                                <!-- HOSTEL 2 -->
                                <tr>

                                    <td>
                                        <input type="checkbox" aria-label="Select Royal Campus Hostel">
                                    </td>

                                    <td>
                                        <div class="student-name">
                                            <img src="<?php echo $websiteUrl; ?>/all-images/body-pix/featured2.jpeg"
                                                alt="Royal Campus Hostel">
                                        </div>
                                    </td>

                                    <td>
                                        <div class="student-name">
                                            <span>
                                                <strong>Victor Hostel</strong><br>
                                                Live Smart, Study Better
                                            </span>
                                        </div>
                                    </td>

                                    <td>
                                        <i class="bi bi-geo-alt-fill"></i>
                                        Sapaade, Ogun State
                                    </td>

                                    <td>
                                        <div class="student-name">
                                            <img src="<?php echo $websiteUrl; ?>/all-images/body-pix/student2.png"
                                                alt="Funmi Adekunle">
                                            <span>Funmi Adekunle</span>
                                        </div>
                                    </td>

                                    <td>
                                        <i class="bi bi-house-door-fill"></i> 32
                                    </td>

                                    <td>
                                        <span class="student-status pending">
                                            Pending
                                        </span>
                                    </td>

                                    <td>15 Dec 2026</td>

                                    <td>
                                        <div class="student-action-buttons">

                                            <button type="button" class="student-view-btn" title="View Hostel">
                                                <i class="bi bi-eye-fill"></i>
                                            </button>

                                            <button type="button" class="student-edit-btn" title="Edit Hostel">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>

                                            <button type="button" class="student-delete-btn" title="More Actions">
                                                <i class="bi bi-three-dots-vertical"></i>
                                            </button>

                                        </div>
                                    </td>

                                </tr>


                                <!-- HOSTEL 3 -->
                                <tr>

                                    <td>
                                        <input type="checkbox" aria-label="Select Prime Stay Hostel">
                                    </td>

                                    <td>
                                        <div class="student-name">
                                            <img src="<?php echo $websiteUrl; ?>/all-images/body-pix/featured4.jpeg"
                                                alt="Prime Stay Hostel">
                                        </div>
                                    </td>

                                    <td>
                                        <div class="student-name">
                                            <span>
                                                <strong>Moses Hostel</strong><br>
                                                Your Home Away From Home
                                            </span>
                                        </div>
                                    </td>

                                    <td>
                                        <i class="bi bi-geo-alt-fill"></i>
                                        Ikire, Osun State
                                    </td>

                                    <td>
                                        <div class="student-name">
                                            <img src="<?php echo $websiteUrl; ?>/all-images/body-pix/student3.png"
                                                alt="Tunde Alabi">
                                            <span>Tunde Alabi</span>
                                        </div>
                                    </td>

                                    <td>
                                        <i class="bi bi-house-door-fill"></i> 28
                                    </td>

                                    <td>
                                        <span class="student-status active">
                                            Approved
                                        </span>
                                    </td>

                                    <td>14 Dec 2026</td>

                                    <td>
                                        <div class="student-action-buttons">

                                            <button type="button" class="student-view-btn" title="View Hostel">
                                                <i class="bi bi-eye-fill"></i>
                                            </button>

                                            <button type="button" class="student-edit-btn" title="Edit Hostel">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>

                                            <button type="button" class="student-delete-btn" title="More Actions">
                                                <i class="bi bi-three-dots-vertical"></i>
                                            </button>

                                        </div>
                                    </td>

                                </tr>


                                <!-- HOSTEL 4 -->
                                <tr>

                                    <td>
                                        <input type="checkbox" aria-label="Select Dreamhouse Hostel">
                                    </td>

                                    <td>
                                        <div class="student-name">
                                            <img src="<?php echo $websiteUrl; ?>/all-images/body-pix/featured3.jpeg"
                                                alt="Dreamhouse Hostel">
                                        </div>
                                    </td>

                                    <td>
                                        <div class="student-name">
                                            <span>
                                                <strong>Tolu Hostel</strong><br>
                                                Dream. Stay. Excel.
                                            </span>
                                        </div>
                                    </td>

                                    <td>
                                        <i class="bi bi-geo-alt-fill"></i>
                                        Surulere, Lagos
                                    </td>

                                    <td>
                                        <div class="student-name">
                                            <img src="<?php echo $websiteUrl; ?>/all-images/body-pix/student4.png"
                                                alt="Bola Martins">
                                            <span>Bola Martins</span>
                                        </div>
                                    </td>

                                    <td>
                                        <i class="bi bi-house-door-fill"></i> 36
                                    </td>

                                    <td>
                                        <span class="student-status suspended">
                                            Rejected
                                        </span>
                                    </td>

                                    <td>12 Dec 2026</td>

                                    <td>
                                        <div class="student-action-buttons">

                                            <button type="button" class="student-view-btn" title="View Hostel">
                                                <i class="bi bi-eye-fill"></i>
                                            </button>

                                            <button type="button" class="student-edit-btn" title="Edit Hostel">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>

                                            <button type="button" class="student-delete-btn" title="More Actions">
                                                <i class="bi bi-three-dots-vertical"></i>
                                            </button>

                                        </div>
                                    </td>

                                </tr>


                                <!-- HOSTEL 5 -->
                                <tr>

                                    <td>
                                        <input type="checkbox" aria-label="Select Skyline Hostel">
                                    </td>

                                    <td>
                                        <div class="student-name">
                                            <img src="<?php echo $websiteUrl; ?>/all-images/body-pix/featured2.jpeg"
                                                alt="Skyline Hostel">
                                        </div>
                                    </td>

                                    <td>
                                        <div class="student-name">
                                            <span>
                                                <strong>Afoo Hostel</strong><br>
                                                Higher Standards
                                            </span>
                                        </div>
                                    </td>

                                    <td>
                                        <i class="bi bi-geo-alt-fill"></i>
                                        Sapaade, Ogun State
                                    </td>

                                    <td>
                                        <div class="student-name">
                                            <img src="<?php echo $websiteUrl; ?>/all-images/body-pix/student5.png"
                                                alt="David Onwuka">
                                            <span>David Onwuka</span>
                                        </div>
                                    </td>

                                    <td>
                                        <i class="bi bi-house-door-fill"></i> 30
                                    </td>

                                    <td>
                                        <span class="student-status active">
                                            Approved
                                        </span>
                                    </td>

                                    <td>10 Dec 2026</td>

                                    <td>
                                        <div class="student-action-buttons">

                                            <button type="button" class="student-view-btn" title="View Hostel">
                                                <i class="bi bi-eye-fill"></i>
                                            </button>

                                            <button type="button" class="student-edit-btn" title="Edit Hostel">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>

                                            <button type="button" class="student-delete-btn" title="More Actions">
                                                <i class="bi bi-three-dots-vertical"></i>
                                            </button>

                                        </div>
                                    </td>

                                </tr>


                                <!-- HOSTEL 6 -->
                                <tr>

                                    <td>
                                        <input type="checkbox" aria-label="Select Metro Lodge Hostel">
                                    </td>

                                    <td>
                                        <div class="student-name">
                                            <img src="<?php echo $websiteUrl; ?>/all-images/body-pix/featured1.jpeg"
                                                alt="Metro Lodge Hostel">
                                        </div>
                                    </td>

                                    <td>
                                        <div class="student-name">
                                            <span>
                                                <strong>Emmanuel Hostel</strong><br>
                                                Comfort in the City
                                            </span>
                                        </div>
                                    </td>

                                    <td>
                                        <i class="bi bi-geo-alt-fill"></i>
                                        Sapaade, Ogun State
                                    </td>

                                    <td>
                                        <div class="student-name">
                                            <img src="<?php echo $websiteUrl; ?>/all-images/body-pix/student5.png"
                                                alt="Grace Samuel">
                                            <span>Grace Samuel</span>
                                        </div>
                                    </td>

                                    <td>
                                        <i class="bi bi-house-door-fill"></i> 20
                                    </td>

                                    <td>
                                        <span class="student-status active">
                                            Approved
                                        </span>
                                    </td>

                                    <td>08 Dec 2026</td>

                                    <td>
                                        <div class="student-action-buttons">

                                            <button type="button" class="student-view-btn" title="View Hostel">
                                                <i class="bi bi-eye-fill"></i>
                                            </button>

                                            <button type="button" class="student-edit-btn" title="Edit Hostel">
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

                        <p>Showing 1 to 6 of 248 hostels</p>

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

                            <span>...</span>

                            <button type="button">42</button>

                            <button type="button" title="Next page">
                                <i class="bi bi-chevron-right"></i>
                            </button>

                            <button type="button" title="Last page">
                                <i class="bi bi-chevron-double-right"></i>
                            </button>

                        </div>

                    </div>

                </section>

            </div>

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