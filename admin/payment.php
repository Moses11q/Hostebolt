<?php include '../config/constants.php'; ?>
<?php include 'config/functions.php'; ?>

<!DOCTYPE html
    PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http: //www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html lang="en" xmlns="http://www.w3.org/1999/xhtml">

<head>
    <?php include 'meta.php' ?>
    <title><?php echo $appName ?> | Payments & Transactions</title>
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

                    <h2>Payments & Transactions</h2>
                </div>

                <div class="topbar-right">

                    <div class="admin-search">
                        <i class="bi bi-search"></i>
                        <input type="search" placeholder="Search transactions, students, hostels...">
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
                            <i class="bi bi-wallet-fill"></i>
                            Payments & Transactions
                        </h1>

                        <p>Track all payments and financial transactions on HostelBolt.</p>
                    </div>

                    <button class="date-selector" type="button">
                        <i class="bi bi-shield-check"></i>
                        Payment Management
                        <i class="bi bi-chevron-down"></i>
                    </button>

                </section>


                <!-- STATISTICS -->
                <section class="statistics-grid">

                    <!-- TOTAL REVENUE -->
                    <div class="stat-card students-card">

                        <div class="stat-icon">
                            <i class="bi bi-wallet-fill"></i>
                        </div>

                        <div class="stat-info">
                            <p>Total Revenue</p>
                            <h2>₦8,750,000</h2>
                            <span><i class="bi bi-arrow-up"></i> +12.5%</span>
                            <small>vs. last month</small>
                        </div>

                    </div>


                    <!-- SUCCESSFUL PAYMENTS -->
                    <div class="stat-card bookings-card">

                        <div class="stat-icon">
                            <i class="bi bi-check-circle-fill"></i>
                        </div>

                        <div class="stat-info">
                            <p>Successful Payments</p>
                            <h2>1,248</h2>
                            <span><i class="bi bi-arrow-up"></i> +10.8%</span>
                            <small>vs. last month</small>
                        </div>

                    </div>


                    <!-- PENDING PAYMENTS -->
                    <div class="stat-card hostels-card">

                        <div class="stat-icon">
                            <i class="bi bi-clock-fill"></i>
                        </div>

                        <div class="stat-info">
                            <p>Pending Payments</p>
                            <h2>142</h2>
                            <span><i class="bi bi-arrow-up"></i> +5.6%</span>
                            <small>vs. last month</small>
                        </div>

                    </div>


                    <!-- FAILED PAYMENTS -->
                    <div class="stat-card revenue-card">

                        <div class="stat-icon">
                            <i class="bi bi-x-circle-fill"></i>
                        </div>

                        <div class="stat-info">
                            <p>Failed Payments</p>
                            <h2>87</h2>
                            <span><i class="bi bi-arrow-up"></i> +2.1%</span>
                            <small>vs. last month</small>
                        </div>

                    </div>

                </section>


                <!-- ALL TRANSACTIONS SECTION -->
                <section class="students-management-panel">

                    <!-- SECTION HEADER -->
                    <div class="students-panel-header">

                        <div class="students-panel-title">
                            <i class="bi bi-wallet-fill"></i>
                            <h2>All Transactions (1,477)</h2>
                        </div>


                        <div class="students-panel-actions">

                            <!-- SEARCH -->
                            <div class="students-search">
                                <i class="bi bi-search"></i>

                                <input type="search" placeholder="Search by student, reference or description...">
                            </div>


                            <!-- DATE FILTER -->
                            <button type="button" class="students-filter-btn">
                                <i class="bi bi-calendar3"></i>
                                All Dates
                                <i class="bi bi-chevron-down"></i>
                            </button>


                            <!-- PAYMENT TYPE FILTER -->
                            <button type="button" class="students-filter-btn">
                                <i class="bi bi-funnel"></i>
                                All Payment Types
                                <i class="bi bi-chevron-down"></i>
                            </button>


                            <!-- STATUS FILTER -->
                            <button type="button" class="students-filter-btn">
                                <i class="bi bi-check-circle"></i>
                                All Status
                                <i class="bi bi-chevron-down"></i>
                            </button>


                            <!-- EXPORT -->
                            <button type="button" class="students-export-btn">
                                <i class="bi bi-download"></i>
                                Export
                            </button>


                            <!-- VIEW TRANSACTIONS -->
                            <button type="button" class="students-add-btn">
                                <i class="bi bi-plus-circle-fill"></i>
                                View Transactions
                            </button>

                        </div>

                    </div>


                    <!-- TRANSACTIONS TABLE -->
                    <div class="students-table-wrapper">

                        <table class="students-table">

                            <thead>
                                <tr>

                                    <th class="student-checkbox-column">
                                        <input type="checkbox" aria-label="Select all transactions">
                                    </th>

                                    <th>Transaction ID</th>

                                    <th>Student</th>

                                    <th>Payment Type</th>

                                    <th>Amount</th>

                                    <th>Status</th>

                                    <th>Method</th>

                                    <th>Date</th>

                                    <th>Actions</th>

                                </tr>
                            </thead>


                            <tbody>

                                <!-- TRANSACTION 1 -->
                                <tr>

                                    <td>
                                        <input type="checkbox" aria-label="Select transaction TRX-2026-1047">
                                    </td>

                                    <td>
                                        <strong>TRX-2026-1047</strong>
                                    </td>

                                    <td>
                                        <div class="student-name">
                                            <img src="<?php echo $websiteUrl; ?>/all-images/body-pix/student1.png"
                                                alt="Samuel Ade">
                                            <span>Samuel Ade</span>
                                        </div>
                                    </td>

                                    <td>
                                        <span>
                                            <i class="bi bi-house-door-fill"></i>
                                            Hostel Booking
                                        </span>
                                    </td>

                                    <td>₦350,000</td>

                                    <td>
                                        <span class="student-status active">
                                            Successful
                                        </span>
                                    </td>

                                    <td>
                                        <i class="bi bi-credit-card-fill"></i>
                                        Card
                                    </td>

                                    <td>16 Dec 2026</td>

                                    <td>
                                        <div class="student-action-buttons">

                                            <button type="button" class="student-view-btn" title="View Transaction">
                                                <i class="bi bi-eye-fill"></i>
                                            </button>

                                            <button type="button" class="student-edit-btn" title="Download Receipt">
                                                <i class="bi bi-download"></i>
                                            </button>

                                            <button type="button" class="student-delete-btn" title="More Actions">
                                                <i class="bi bi-three-dots-vertical"></i>
                                            </button>

                                        </div>
                                    </td>

                                </tr>


                                <!-- TRANSACTION 2 -->
                                <tr>

                                    <td>
                                        <input type="checkbox" aria-label="Select transaction TRX-2026-1046">
                                    </td>

                                    <td>
                                        <strong>TRX-2026-1046</strong>
                                    </td>

                                    <td>
                                        <div class="student-name">
                                            <img src="<?php echo $websiteUrl; ?>/all-images/body-pix/student2.png"
                                                alt="Mary Johnson">
                                            <span>Mary Johnson</span>
                                        </div>
                                    </td>

                                    <td>
                                        <span>
                                            <i class="bi bi-house-door-fill"></i>
                                            Hostel Booking
                                        </span>
                                    </td>

                                    <td>₦280,000</td>

                                    <td>
                                        <span class="student-status active">
                                            Successful
                                        </span>
                                    </td>

                                    <td>
                                        <i class="bi bi-bank2"></i>
                                        Bank Transfer
                                    </td>

                                    <td>15 Dec 2026</td>

                                    <td>
                                        <div class="student-action-buttons">

                                            <button type="button" class="student-view-btn" title="View Transaction">
                                                <i class="bi bi-eye-fill"></i>
                                            </button>

                                            <button type="button" class="student-edit-btn" title="Download Receipt">
                                                <i class="bi bi-download"></i>
                                            </button>

                                            <button type="button" class="student-delete-btn" title="More Actions">
                                                <i class="bi bi-three-dots-vertical"></i>
                                            </button>

                                        </div>
                                    </td>

                                </tr>


                                <!-- TRANSACTION 3 -->
                                <tr>

                                    <td>
                                        <input type="checkbox" aria-label="Select transaction TRX-2026-1045">
                                    </td>

                                    <td>
                                        <strong>TRX-2026-1045</strong>
                                    </td>

                                    <td>
                                        <div class="student-name">
                                            <img src="<?php echo $websiteUrl; ?>/all-images/body-pix/student3.png"
                                                alt="David James">
                                            <span>David James</span>
                                        </div>
                                    </td>

                                    <td>
                                        <span>
                                            <i class="bi bi-arrow-repeat"></i>
                                            Renewal
                                        </span>
                                    </td>

                                    <td>₦200,000</td>

                                    <td>
                                        <span class="student-status pending">
                                            Pending
                                        </span>
                                    </td>

                                    <td>
                                        <i class="bi bi-credit-card-fill"></i>
                                        Card
                                    </td>

                                    <td>14 Dec 2026</td>

                                    <td>
                                        <div class="student-action-buttons">

                                            <button type="button" class="student-view-btn" title="View Transaction">
                                                <i class="bi bi-eye-fill"></i>
                                            </button>

                                            <button type="button" class="student-edit-btn" title="Download Receipt">
                                                <i class="bi bi-download"></i>
                                            </button>

                                            <button type="button" class="student-delete-btn" title="More Actions">
                                                <i class="bi bi-three-dots-vertical"></i>
                                            </button>

                                        </div>
                                    </td>

                                </tr>


                                <!-- TRANSACTION 4 -->
                                <tr>

                                    <td>
                                        <input type="checkbox" aria-label="Select transaction TRX-2026-1044">
                                    </td>

                                    <td>
                                        <strong>TRX-2026-1044</strong>
                                    </td>

                                    <td>
                                        <div class="student-name">
                                            <img src="<?php echo $websiteUrl; ?>/all-images/body-pix/student4.png"
                                                alt="Grace Peter">
                                            <span>Grace Peter</span>
                                        </div>
                                    </td>

                                    <td>
                                        <span>
                                            <i class="bi bi-house-door-fill"></i>
                                            Hostel Booking
                                        </span>
                                    </td>

                                    <td>₦300,000</td>

                                    <td>
                                        <span class="student-status active">
                                            Successful
                                        </span>
                                    </td>

                                    <td>
                                        <i class="bi bi-telephone-fill"></i>
                                        USSD
                                    </td>

                                    <td>13 Dec 2026</td>

                                    <td>
                                        <div class="student-action-buttons">

                                            <button type="button" class="student-view-btn" title="View Transaction">
                                                <i class="bi bi-eye-fill"></i>
                                            </button>

                                            <button type="button" class="student-edit-btn" title="Download Receipt">
                                                <i class="bi bi-download"></i>
                                            </button>

                                            <button type="button" class="student-delete-btn" title="More Actions">
                                                <i class="bi bi-three-dots-vertical"></i>
                                            </button>

                                        </div>
                                    </td>

                                </tr>


                                <!-- TRANSACTION 5 -->
                                <tr>

                                    <td>
                                        <input type="checkbox" aria-label="Select transaction TRX-2026-1043">
                                    </td>

                                    <td>
                                        <strong>TRX-2026-1043</strong>
                                    </td>

                                    <td>
                                        <div class="student-name">
                                            <img src="<?php echo $websiteUrl; ?>/all-images/body-pix/student5.png"
                                                alt="Oluchi David">
                                            <span>Oluchi David</span>
                                        </div>
                                    </td>

                                    <td>
                                        <span>
                                            <i class="bi bi-gavel"></i>
                                            Fine Payment
                                        </span>
                                    </td>

                                    <td>₦50,000</td>

                                    <td>
                                        <span class="student-status active">
                                            Successful
                                        </span>
                                    </td>

                                    <td>
                                        <i class="bi bi-bank2"></i>
                                        Bank Transfer
                                    </td>

                                    <td>12 Dec 2026</td>

                                    <td>
                                        <div class="student-action-buttons">

                                            <button type="button" class="student-view-btn" title="View Transaction">
                                                <i class="bi bi-eye-fill"></i>
                                            </button>

                                            <button type="button" class="student-edit-btn" title="Download Receipt">
                                                <i class="bi bi-download"></i>
                                            </button>

                                            <button type="button" class="student-delete-btn" title="More Actions">
                                                <i class="bi bi-three-dots-vertical"></i>
                                            </button>

                                        </div>
                                    </td>

                                </tr>


                                <!-- TRANSACTION 6 -->
                                <tr>

                                    <td>
                                        <input type="checkbox" aria-label="Select transaction TRX-2026-1042">
                                    </td>

                                    <td>
                                        <strong>TRX-2026-1042</strong>
                                    </td>

                                    <td>
                                        <div class="student-name">
                                            <img src="<?php echo $websiteUrl; ?>/all-images/body-pix/student1.png"
                                                alt="Chinwe Okafor">
                                            <span>Chinwe Okafor</span>
                                        </div>
                                    </td>

                                    <td>
                                        <span>
                                            <i class="bi bi-gear-fill"></i>
                                            Service Charge
                                        </span>
                                    </td>

                                    <td>₦25,000</td>

                                    <td>
                                        <span class="student-status suspended">
                                            Failed
                                        </span>
                                    </td>

                                    <td>
                                        <i class="bi bi-credit-card-fill"></i>
                                        Card
                                    </td>

                                    <td>11 Dec 2026</td>

                                    <td>
                                        <div class="student-action-buttons">

                                            <button type="button" class="student-view-btn" title="View Transaction">
                                                <i class="bi bi-eye-fill"></i>
                                            </button>

                                            <button type="button" class="student-edit-btn" title="Transaction Details">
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

                        <p>Showing 1 to 6 of 1,477 transactions</p>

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

                            <button type="button">246</button>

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