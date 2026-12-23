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

                    <h2>Admin Dashboard</h2>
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

                <!-- WELCOME SECTION -->
                <section class="dashboard-welcome">

                    <div>
                        <h1>Good morning, Super Admin 👋</h1>
                        <p>Here's an overview of what's happening on HostelBolt today.</p>
                    </div>

                    <button class="date-selector">
                        <i class="bi bi-calendar3"></i>
                        December 2026
                        <i class="bi bi-chevron-down"></i>
                    </button>

                </section>


                <!-- STATISTICS -->
                <section class="statistics-grid">

                    <div class="stat-card students-card">

                        <div class="stat-icon">
                            <i class="bi bi-people-fill"></i>
                        </div>

                        <div class="stat-info">
                            <p>Total Landlord</p>
                            <h2>320</h2>
                            <span><i class="bi bi-arrow-up"></i> +12.5%</span>
                            <small>vs. last month</small>
                        </div>

                    </div>


                    <div class="stat-card hostels-card">

                        <div class="stat-icon">
                            <i class="bi bi-person-add"></i>
                        </div>

                        <div class="stat-info">
                            <p>Verified Landlords</p>
                            <h2>216</h2>
                            <span><i class="bi bi-arrow-up"></i> +8.2%</span>
                            <small>vs. last month</small>
                        </div>

                    </div>


                    <div class="stat-card bookings-card">

                        <div class="stat-icon">
                            <i class="bi bi-check-circle"></i>
                        </div>

                        <div class="stat-info">
                            <p>Pending Approval</p>
                            <h2>40</h2>
                            <span><i class="bi bi-arrow-up"></i> +15.8%</span>
                            <small>vs. last month</small>
                        </div>

                    </div>


                    <div class="stat-card revenue-card">

                        <div class="stat-icon">
                            <i class="bi bi-dash-circle"></i>
                        </div>

                        <div class="stat-info">
                            <p>Suspended Accounts</p>
                            <h2>12</h2>
                            <span><i class="bi bi-arrow-up"></i> +2.3%</span>
                            <small>vs. last month</small>
                        </div>

                    </div>

                </section>
                <!-- ALL LANDLORDS SECTION -->
                <section class="students-management-panel">

                    <!-- SECTION HEADER -->
                    <div class="students-panel-header">

                        <div class="students-panel-title">
                            <i class="bi bi-people-fill"></i>
                            <h2>All Landlords (320)</h2>
                        </div>

                        <div class="students-panel-actions">

                            <div class="students-search">
                                <i class="bi bi-search"></i>
                                <input type="search" placeholder="Search by name, email or phone...">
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

                            <!-- <button type="button" class="students-add-btn">
                                <i class="bi bi-plus-circle-fill"></i>
                                Add Landlord
                            </button> -->

                        </div>

                    </div>


                    <!-- LANDLORDS TABLE -->
                    <div class="students-table-wrapper">

                        <table class="students-table">

                            <thead>
                                <tr>
                                    <th class="student-checkbox-column">
                                        <input type="checkbox" aria-label="Select all landlords">
                                    </th>

                                    <th>Landlord <i class="bi bi-arrow-down-up"></i></th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Hostels</th>
                                    <th>Joined</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>

                            <tbody>

                                <tr>
                                    <td><input type="checkbox" aria-label="Select Mr. Ibrahim Akinola"></td>

                                    <td>
                                        <div class="student-name">
                                            <img src="<?php echo $websiteUrl; ?>/all-images/body-pix/student1.png"
                                                alt="Mr. Ibrahim Akinola">
                                            <span>Mr. Ibrahim Akinola</span>
                                        </div>
                                    </td>

                                    <td>ibrahim@akinolaproperties.com</td>
                                    <td>0803 456 7890</td>
                                    <td>5</td>
                                    <td>10 Dec 2026</td>

                                    <td><span class="student-status active">Verified</span></td>

                                    <td>
                                        <div class="student-action-buttons">

                                            <button type="button" class="student-view-btn" title="View Landlord">
                                                <i class="bi bi-eye-fill"></i>
                                            </button>

                                            <button type="button" class="student-edit-btn" title="Edit Landlord">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>

                                            <button type="button" class="student-delete-btn" title="Suspend Landlord">
                                                <i class="bi bi-slash-circle"></i>
                                            </button>

                                        </div>
                                    </td>
                                </tr>


                                <tr>
                                    <td><input type="checkbox" aria-label="Select Mrs. Funke Adeyemi"></td>

                                    <td>
                                        <div class="student-name">
                                            <img src="<?php echo $websiteUrl; ?>/all-images/body-pix/student2.png"
                                                alt="Mrs. Funke Adeyemi">
                                            <span>Mrs. Funke Adeyemi</span>
                                        </div>
                                    </td>

                                    <td>funke@funkehomes.com</td>
                                    <td>0812 345 6789</td>
                                    <td>3</td>
                                    <td>09 Dec 2026</td>

                                    <td><span class="student-status active">Verified</span></td>

                                    <td>
                                        <div class="student-action-buttons">

                                            <button type="button" class="student-view-btn" title="View Landlord">
                                                <i class="bi bi-eye-fill"></i>
                                            </button>

                                            <button type="button" class="student-edit-btn" title="Edit Landlord">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>

                                            <button type="button" class="student-delete-btn" title="Suspend Landlord">
                                                <i class="bi bi-slash-circle"></i>
                                            </button>

                                        </div>
                                    </td>
                                </tr>


                                <tr>
                                    <td><input type="checkbox" aria-label="Select Mr. Chinedu Okafor"></td>

                                    <td>
                                        <div class="student-name">
                                            <img src="<?php echo $websiteUrl; ?>/all-images/body-pix/student4.png"
                                                alt="Mr. Chinedu Okafor">
                                            <span>Mr. Chinedu Okafor</span>
                                        </div>
                                    </td>

                                    <td>chinedu@okaforestates.com</td>
                                    <td>0901 234 5678</td>
                                    <td>7</td>
                                    <td>08 Dec 2026</td>

                                    <td><span class="student-status pending">Pending</span></td>

                                    <td>
                                        <div class="student-action-buttons">

                                            <button type="button" class="student-view-btn" title="View Landlord">
                                                <i class="bi bi-eye-fill"></i>
                                            </button>

                                            <button type="button" class="student-edit-btn" title="Edit Landlord">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>

                                            <button type="button" class="student-delete-btn" title="Suspend Landlord">
                                                <i class="bi bi-slash-circle"></i>
                                            </button>

                                        </div>
                                    </td>
                                </tr>


                                <tr>
                                    <td><input type="checkbox" aria-label="Select Mr. Segun Lawal"></td>

                                    <td>
                                        <div class="student-name">
                                            <img src="<?php echo $websiteUrl; ?>/all-images/body-pix/student5.png"
                                                alt="Mr. Segun Lawal">
                                            <span>Mr. Segun Lawal</span>
                                        </div>
                                    </td>

                                    <td>segun@lawalholdings.com</td>
                                    <td>0809 876 5432</td>
                                    <td>4</td>
                                    <td>07 Dec 2026</td>

                                    <td><span class="student-status active">Verified</span></td>

                                    <td>
                                        <div class="student-action-buttons">

                                            <button type="button" class="student-view-btn" title="View Landlord">
                                                <i class="bi bi-eye-fill"></i>
                                            </button>

                                            <button type="button" class="student-edit-btn" title="Edit Landlord">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>

                                            <button type="button" class="student-delete-btn" title="Suspend Landlord">
                                                <i class="bi bi-slash-circle"></i>
                                            </button>

                                        </div>
                                    </td>
                                </tr>


                                <tr>
                                    <td><input type="checkbox" aria-label="Select Mrs. Rita Daniel"></td>

                                    <td>
                                        <div class="student-name">
                                            <img src="<?php echo $websiteUrl; ?>/all-images/body-pix/student.png"
                                                alt="Mrs. Rita Daniel">
                                            <span>Mrs. Rita Daniel</span>
                                        </div>
                                    </td>

                                    <td>rita@ritadanielproperties.com</td>
                                    <td>0810 987 6543</td>
                                    <td>2</td>
                                    <td>06 Dec 2026</td>

                                    <td><span class="student-status suspended">Suspended</span></td>

                                    <td>
                                        <div class="student-action-buttons">

                                            <button type="button" class="student-view-btn" title="View Landlord">
                                                <i class="bi bi-eye-fill"></i>
                                            </button>

                                            <button type="button" class="student-edit-btn" title="Edit Landlord">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>

                                            <button type="button" class="student-delete-btn" title="Activate Landlord">
                                                <i class="bi bi-slash-circle"></i>
                                            </button>

                                        </div>
                                    </td>
                                </tr>

                            </tbody>

                        </table>

                    </div>


                    <!-- TABLE FOOTER / PAGINATION -->
                    <div class="students-table-footer">

                        <p>Showing 1 to 5 of 320 landlords</p>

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

                            <span>...</span>

                            <button type="button">64</button>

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