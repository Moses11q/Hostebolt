<?php include '../config/constants.php'; ?>
<?php include 'config/functions.php'; ?>
<!DOCTYPE html
    PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http: //www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html lang="en" xmlns="http://www.w3.org/1999/xhtml">

<head>
    <?php include 'meta.php' ?>
    <title><?php echo $appName ?> | Admin Portal</title>
    <script>
    window.onload = function() {

        var options = {
            height: 250,
            animationEnabled: true,
            title: {
                text: ""
            },
            axisY: {
                title: "Revenue in Naira",
                valueFormatString: "#0,,.",
                suffix: "mn",
                prefix: "₦"
            },
            data: [{
                type: "area",
                markerSize: 5,
                xValueFormatString: "YYYY",
                yValueFormatString: "₦#,##0.##",
                dataPoints: [{
                        x: new Date(2026, 0, 1),
                        y: 228900
                    },
                    {
                        x: new Date(2026, 1, 1),
                        y: 283000
                    },
                    {
                        x: new Date(2026, 2, 1),
                        y: 100900
                    },
                    {
                        x: new Date(2026, 3, 1),
                        y: 184000
                    },
                    {
                        x: new Date(2026, 4, 1),
                        y: 139600
                    },
                    {
                        x: new Date(2026, 5, 1),
                        y: 261300
                    },
                    {
                        x: new Date(2026, 6, 1),
                        y: 182100
                    },
                    {
                        x: new Date(2026, 7, 1),
                        y: 100000
                    },
                    {
                        x: new Date(2026, 8, 1),
                        y: 139700
                    },
                    {
                        x: new Date(2026, 9, 1),
                        y: 150600
                    },
                    {
                        x: new Date(2026, 10, 1),
                        y: 179800
                    },
                    {
                        x: new Date(2026, 11, 1),
                        y: 238600
                    }

                ]
            }]
        };
        $("#chartContainer").CanvasJSChart(options);

    }
    </script>
</head>

<body>

    <div class="admin-wrapper">

        <!-- SIDEBAR -->
        <?php include 'sidebar.php'; ?>

        <!-- MAIN CONTENT -->
        <main class="admin-main">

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
                            <p>Total Students</p>
                            <h2>5,240</h2>
                            <span><i class="bi bi-arrow-up"></i> +12.5%</span>
                            <small>vs. last month</small>
                        </div>

                    </div>


                    <div class="stat-card hostels-card">

                        <div class="stat-icon">
                            <i class="bi bi-buildings"></i>
                        </div>

                        <div class="stat-info">
                            <p>Registered Hostels</p>
                            <h2>320</h2>
                            <span><i class="bi bi-arrow-up"></i> +8.2%</span>
                            <small>vs. last month</small>
                        </div>

                    </div>


                    <div class="stat-card bookings-card">

                        <div class="stat-icon">
                            <i class="bi bi-calendar-check"></i>
                        </div>

                        <div class="stat-info">
                            <p>Total Bookings</p>
                            <h2>1,850</h2>
                            <span><i class="bi bi-arrow-up"></i> +15.8%</span>
                            <small>vs. last month</small>
                        </div>

                    </div>


                    <div class="stat-card revenue-card">

                        <div class="stat-icon">
                            <i class="bi bi-wallet2"></i>
                        </div>

                        <div class="stat-info">
                            <p>Total Revenue</p>
                            <h2>₦8.5M</h2>
                            <span><i class="bi bi-arrow-up"></i> +10.3%</span>
                            <small>vs. last month</small>
                        </div>

                    </div>

                </section>


                <!-- DASHBOARD MIDDLE SECTION -->
                <section class="dashboard-middle">

                    <!-- BOOKING ANALYTICS -->
                    <div class="dashboard-panel booking-analytics">

                        <div class="panel-heading">

                            <div class="panel-title">
                                <i class="bi bi-bar-chart-line"></i>

                                <div>
                                    <h3>Booking Analytics</h3>
                                    <p>Overview of platform bookings</p>
                                </div>
                            </div>

                            <select>
                                <option>This Year</option>
                                <option>This Month</option>
                                <option>This Week</option>
                            </select>

                        </div>
                        <div id="chartContainer" style="height: 370px; width: 100%;"></div>
                        <script src="https://canvasjs.com/assets/script/jquery-1.11.1.min.js"></script>
                        <script src="https://cdn.canvasjs.com/jquery.canvasjs.min.js"></script>

                    </div>


                    <!-- PENDING APPROVALS -->
                    <div class="dashboard-panel pending-approvals">

                        <div class="panel-heading">

                            <div class="panel-title">
                                <i class="bi bi-person-fill-gear orange-icon"></i>

                                <div>
                                    <h3>Pending Approvals</h3>
                                    <p>Items that need your attention.</p>
                                </div>
                            </div>

                            <span class="approval-count">12</span>

                        </div>


                        <div class="approval-item">

                            <div class="approval-icon hostel-approval">
                                <i class="bi bi-buildings"></i>
                            </div>

                            <div>
                                <h4>Hostel Verification</h4>
                                <p>8 hostels awaiting review</p>
                            </div>

                            <i class="bi bi-chevron-right"></i>

                        </div>


                        <div class="approval-item">

                            <div class="approval-icon landlord-approval">
                                <i class="bi bi-person"></i>
                            </div>

                            <div>
                                <h4>Landlord Accounts</h4>
                                <p>4 accounts awaiting approval</p>
                            </div>

                            <i class="bi bi-chevron-right"></i>

                        </div>


                        <a href="pending-approvals" class="view-approvals">
                            View All Pending Approvals
                            <i class="bi bi-arrow-right"></i>
                        </a>

                    </div>

                </section>


                <!-- DASHBOARD BOTTOM SECTION -->
                <section class="dashboard-bottom">

                    <!-- RECENT BOOKINGS -->
                    <div class="dashboard-panel recent-bookings">

                        <div class="panel-heading">

                            <div class="panel-title">
                                <i class="bi bi-calendar2-week"></i>

                                <div>
                                    <h3>Recent Bookings</h3>
                                    <p>Latest booking activities on HostelBolt.</p>
                                </div>
                            </div>

                            <a href="<?= $websiteUrl ?>admin/manage-bookings" class="view-all">
                                View All Bookings
                                <i class="bi bi-arrow-right"></i>
                            </a>

                        </div>


                        <div class="table-responsive">

                            <table class="booking-table">

                                <thead>
                                    <tr>
                                        <th>Booking ID</th>
                                        <th>Student</th>
                                        <th>Hostel</th>
                                        <th>Amount</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    <tr>
                                        <td>#HB00125</td>
                                        <td>Samuel Ade</td>
                                        <td>Royal Lodge</td>
                                        <td>₦120,000</td>
                                        <td>10 Dec 2026</td>
                                        <td><span class="status confirmed">Confirmed</span></td>
                                    </tr>

                                    <tr>
                                        <td>#HB00124</td>
                                        <td>Mary Johnson</td>
                                        <td>Green Villa</td>
                                        <td>₦95,000</td>
                                        <td>09 Dec 2026</td>
                                        <td><span class="status pending">Pending</span></td>
                                    </tr>

                                    <tr>
                                        <td>#HB00123</td>
                                        <td>David James</td>
                                        <td>Peace Estate</td>
                                        <td>₦150,000</td>
                                        <td>08 Dec 2026</td>
                                        <td><span class="status confirmed">Confirmed</span></td>
                                    </tr>

                                    <tr>
                                        <td>#HB00122</td>
                                        <td>Grace Peter</td>
                                        <td>Campus View</td>
                                        <td>₦85,000</td>
                                        <td>07 Dec 2026</td>
                                        <td><span class="status cancelled">Cancelled</span></td>
                                    </tr>

                                </tbody>

                            </table>

                        </div>

                    </div>


                    <!-- RECENT ACTIVITIES -->
                    <div class="dashboard-panel recent-activities">

                        <div class="panel-heading">

                            <div class="panel-title">
                                <i class="bi bi-clock-history"></i>

                                <div>
                                    <h3>Recent Activities</h3>
                                    <p>Latest actions on the platform.</p>
                                </div>
                            </div>

                            <a href="activity-logs" class="view-all">
                                View All
                                <i class="bi bi-arrow-right"></i>
                            </a>

                        </div>


                        <div class="activity-list">

                            <div class="activity-item">
                                <span class="activity-dot green-dot"></span>

                                <div class="activity-details">
                                    <h4>New hostel submitted</h4>
                                    <p>Campus Palace Hostel by Mr. Ibrahim</p>
                                </div>

                                <small>2 mins ago</small>
                            </div>


                            <div class="activity-item">
                                <span class="activity-dot blue-dot"></span>

                                <div class="activity-details">
                                    <h4>Landlord account approved</h4>
                                    <p>Akinsola Properties</p>
                                </div>

                                <small>15 mins ago</small>
                            </div>


                            <div class="activity-item">
                                <span class="activity-dot orange-dot"></span>

                                <div class="activity-details">
                                    <h4>New student registered</h4>
                                    <p>Oluchi David</p>
                                </div>

                                <small>27 mins ago</small>
                            </div>


                            <div class="activity-item">
                                <span class="activity-dot purple-dot"></span>

                                <div class="activity-details">
                                    <h4>Booking confirmed</h4>
                                    <p>#HB00125 – Royal Lodge</p>
                                </div>

                                <small>35 mins ago</small>
                            </div>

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