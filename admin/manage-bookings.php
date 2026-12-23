<?php include '../config/constants.php'; ?>
<?php include 'config/functions.php'; ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <?php include 'meta.php' ?>
    <title><?php echo $appName ?> | Manage Bookings</title>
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

                    <h2>Manage Bookings</h2>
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
                            <i class="bi bi-calendar-check-fill"></i>
                            Manage Bookings
                        </h1>

                        <p>View, monitor and manage all hostel bookings on HostelBolt.</p>
                    </div>

                    <button class="date-selector" type="button">
                        <i class="bi bi-calendar3"></i>
                        Booking Management
                        <i class="bi bi-chevron-down"></i>
                    </button>

                </section>


                <!-- STATISTICS -->
                <section class="statistics-grid">

                    <!-- TOTAL BOOKINGS -->
                    <div class="stat-card students-card">

                        <div class="stat-icon">
                            <i class="bi bi-calendar-check-fill"></i>
                        </div>

                        <div class="stat-info">
                            <p>Total Bookings</p>
                            <h2>1,850</h2>
                        </div>

                    </div>


                    <!-- CONFIRMED BOOKINGS -->
                    <div class="stat-card bookings-card">

                        <div class="stat-icon">
                            <i class="bi bi-check-circle-fill"></i>
                        </div>

                        <div class="stat-info">
                            <p>Confirmed Bookings</p>
                            <h2>1,520</h2>
                        </div>

                    </div>


                    <!-- PENDING BOOKINGS -->
                    <div class="stat-card hostels-card">

                        <div class="stat-icon">
                            <i class="bi bi-clock-fill"></i>
                        </div>

                        <div class="stat-info">
                            <p>Pending Bookings</p>
                            <h2>215</h2>
                        </div>

                    </div>


                    <!-- CANCELLED BOOKINGS -->
                    <div class="stat-card revenue-card">

                        <div class="stat-icon">
                            <i class="bi bi-x-circle-fill"></i>
                        </div>

                        <div class="stat-info">
                            <p>Cancelled Bookings</p>
                            <h2>115</h2>
                        </div>

                    </div>

                </section>


                <!-- ALL BOOKINGS SECTION -->
                <section class="students-management-panel">

                    <!-- SECTION HEADER -->
                    <div class="students-panel-header">

                        <div class="students-panel-title">
                            <i class="bi bi-calendar2-week-fill"></i>
                            <h2>All Bookings (1,850)</h2>
                        </div>


                        <div class="students-panel-actions">

                            <!-- SEARCH -->
                            <div class="students-search">
                                <i class="bi bi-search"></i>

                                <input type="search" placeholder="Search by student, hostel or booking ID...">
                            </div>


                            <!-- DATE FILTER -->
                            <button type="button" class="students-filter-btn">
                                <i class="bi bi-calendar3"></i>
                                All Dates
                                <i class="bi bi-chevron-down"></i>
                            </button>


                            <!-- STATUS FILTER -->
                            <button type="button" class="students-filter-btn">
                                <i class="bi bi-funnel"></i>
                                All Status
                                <i class="bi bi-chevron-down"></i>
                            </button>


                            <!-- PAYMENT FILTER -->
                            <button type="button" class="students-filter-btn">
                                <i class="bi bi-credit-card"></i>
                                All Payments
                                <i class="bi bi-chevron-down"></i>
                            </button>


                            <!-- EXPORT -->
                            <button type="button" class="students-export-btn">
                                <i class="bi bi-download"></i>
                                Export
                            </button>

                        </div>

                    </div>


                    <!-- BOOKINGS TABLE -->
                    <div class="students-table-wrapper">

                        <table class="students-table">

                            <thead>
                                <tr>

                                    <th class="student-checkbox-column">
                                        <input type="checkbox" aria-label="Select all bookings">
                                    </th>

                                    <th>Booking ID</th>

                                    <th>Student</th>

                                    <th>Hostel</th>

                                    <th>Check-in</th>

                                    <th>Check-out</th>

                                    <th>Amount</th>

                                    <th>Status</th>

                                    <th>Booked On</th>

                                    <th>Actions</th>

                                </tr>
                            </thead>


                            <tbody>

                                <!-- BOOKING 1 -->
                                <tr>

                                    <td>
                                        <input type="checkbox" aria-label="Select booking HB001">
                                    </td>

                                    <td>
                                        <strong>HB001</strong>
                                    </td>

                                    <td>
                                        <div class="student-name">
                                            <img src="<?php echo $websiteUrl; ?>/all-images/body-pix/student1.png"
                                                alt="Samuel Ade">
                                            <span>Samuel Ade</span>
                                        </div>
                                    </td>

                                    <td>Daniel Hostel</td>

                                    <td>15 Jan 2027</td>

                                    <td>15 Jan 2028</td>

                                    <td>₦350,000</td>

                                    <td>
                                        <span class="student-status active">
                                            Confirmed
                                        </span>
                                    </td>

                                    <td>10 Jan 2027</td>

                                    <td>
                                        <div class="student-action-buttons">

                                            <button type="button" class="student-view-btn" title="View Booking">
                                                <i class="bi bi-eye-fill"></i>
                                            </button>

                                            <button type="button" class="student-edit-btn" title="Edit Booking">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>

                                            <button type="button" class="student-delete-btn" title="More Actions">
                                                <i class="bi bi-three-dots-vertical"></i>
                                            </button>

                                        </div>
                                    </td>

                                </tr>


                                <!-- BOOKING 2 -->
                                <tr>

                                    <td>
                                        <input type="checkbox" aria-label="Select booking HB002">
                                    </td>

                                    <td>
                                        <strong>HB002</strong>
                                    </td>

                                    <td>
                                        <div class="student-name">
                                            <img src="<?php echo $websiteUrl; ?>/all-images/body-pix/student2.png"
                                                alt="Mary Johnson">
                                            <span>Mary Johnson</span>
                                        </div>
                                    </td>

                                    <td>Victor Hostel</td>

                                    <td>20 Jan 2027</td>

                                    <td>20 Jul 2027</td>

                                    <td>₦280,000</td>

                                    <td>
                                        <span class="student-status pending">
                                            Pending
                                        </span>
                                    </td>

                                    <td>15 Jan 2027</td>

                                    <td>
                                        <div class="student-action-buttons">

                                            <button type="button" class="student-view-btn" title="View Booking">
                                                <i class="bi bi-eye-fill"></i>
                                            </button>

                                            <button type="button" class="student-edit-btn" title="Edit Booking">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>

                                            <button type="button" class="student-delete-btn" title="More Actions">
                                                <i class="bi bi-three-dots-vertical"></i>
                                            </button>

                                        </div>
                                    </td>

                                </tr>


                                <!-- BOOKING 3 -->
                                <tr>

                                    <td>
                                        <input type="checkbox" aria-label="Select booking HB003">
                                    </td>

                                    <td>
                                        <strong>HB003</strong>
                                    </td>

                                    <td>
                                        <div class="student-name">
                                            <img src="<?php echo $websiteUrl; ?>/all-images/body-pix/student3.png"
                                                alt="David James">
                                            <span>David James</span>
                                        </div>
                                    </td>

                                    <td>Moses Hostel</td>

                                    <td>10 Jan 2027</td>

                                    <td>10 Jul 2027</td>

                                    <td>₦320,000</td>

                                    <td>
                                        <span class="student-status active">
                                            Confirmed
                                        </span>
                                    </td>

                                    <td>6 Jan 2027</td>

                                    <td>
                                        <div class="student-action-buttons">

                                            <button type="button" class="student-view-btn" title="View Booking">
                                                <i class="bi bi-eye-fill"></i>
                                            </button>

                                            <button type="button" class="student-edit-btn" title="Edit Booking">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>

                                            <button type="button" class="student-delete-btn" title="More Actions">
                                                <i class="bi bi-three-dots-vertical"></i>
                                            </button>

                                        </div>
                                    </td>

                                </tr>


                                <!-- BOOKING 4 -->
                                <tr>

                                    <td>
                                        <input type="checkbox" aria-label="Select booking HB004">
                                    </td>

                                    <td>
                                        <strong>HB004</strong>
                                    </td>

                                    <td>
                                        <div class="student-name">
                                            <img src="<?php echo $websiteUrl; ?>/all-images/body-pix/student4.png"
                                                alt="Grace Peter">
                                            <span>Grace Peter</span>
                                        </div>
                                    </td>

                                    <td>Tolu Hostel</td>

                                    <td>05 Jan 2027</td>

                                    <td>05 Jan 2028</td>

                                    <td>₦400,000</td>

                                    <td>
                                        <span class="student-status suspended">
                                            Cancelled
                                        </span>
                                    </td>

                                    <td>20 Jan 2027</td>

                                    <td>
                                        <div class="student-action-buttons">

                                            <button type="button" class="student-view-btn" title="View Booking">
                                                <i class="bi bi-eye-fill"></i>
                                            </button>

                                            <button type="button" class="student-edit-btn" title="Edit Booking">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>

                                            <button type="button" class="student-delete-btn" title="More Actions">
                                                <i class="bi bi-three-dots-vertical"></i>
                                            </button>

                                        </div>
                                    </td>

                                </tr>


                                <!-- BOOKING 5 -->
                                <tr>

                                    <td>
                                        <input type="checkbox" aria-label="Select booking HB005">
                                    </td>

                                    <td>
                                        <strong>HB005</strong>
                                    </td>

                                    <td>
                                        <div class="student-name">
                                            <img src="<?php echo $websiteUrl; ?>/all-images/body-pix/student5.png"
                                                alt="Oluchi David">
                                            <span>Oluchi David</span>
                                        </div>
                                    </td>

                                    <td>Afoo Hostel</td>

                                    <td>12 Jan 2027</td>

                                    <td>12 Jan 2028</td>

                                    <td>₦300,000</td>

                                    <td>
                                        <span class="student-status active">
                                            Confirmed
                                        </span>
                                    </td>

                                    <td>2 Jan 2027</td>

                                    <td>
                                        <div class="student-action-buttons">

                                            <button type="button" class="student-view-btn" title="View Booking">
                                                <i class="bi bi-eye-fill"></i>
                                            </button>

                                            <button type="button" class="student-edit-btn" title="Edit Booking">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>

                                            <button type="button" class="student-delete-btn" title="More Actions">
                                                <i class="bi bi-three-dots-vertical"></i>
                                            </button>

                                        </div>
                                    </td>

                                </tr>


                                <!-- BOOKING 6 -->
                                <tr>

                                    <td>
                                        <input type="checkbox" aria-label="Select booking HB006">
                                    </td>

                                    <td>
                                        <strong>HB006</strong>
                                    </td>

                                    <td>
                                        <div class="student-name">
                                            <img src="<?php echo $websiteUrl; ?>/all-images/body-pix/student1.png"
                                                alt="Ibrahim Yusuf">
                                            <span>Ibrahim Yusuf</span>
                                        </div>
                                    </td>

                                    <td>Emmanuel Hostel</td>

                                    <td>18 Jan 2027</td>

                                    <td>18 Jul 2027</td>

                                    <td>₦275,000</td>

                                    <td>
                                        <span class="student-status pending">
                                            Pending
                                        </span>
                                    </td>

                                    <td>4 Jan 2027</td>

                                    <td>
                                        <div class="student-action-buttons">

                                            <button type="button" class="student-view-btn" title="View Booking">
                                                <i class="bi bi-eye-fill"></i>
                                            </button>

                                            <button type="button" class="student-edit-btn" title="Edit Booking">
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

                        <p>Showing 1 to 6 of 1,850 bookings</p>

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

                            <button type="button">309</button>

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