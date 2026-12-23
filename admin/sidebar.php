  <!-- SIDEBAR -->
  <aside class="admin-sidebar" id="adminSidebar">

      <div class="admin-logo">
          <a href="<?php echo $websiteUrl; ?>">
              <img src="<?php echo $websiteUrl; ?>/all-images/body-pix/hostelbolt white logo.png" alt="HostelBolt">
          </a>
      </div>

      <div class="admin-profile">
          <div class="admin-avatar">
              SA
              <span class="online-indicator"></span>
          </div>

          <div class="admin-profile-info">
              <h4>Super Admin</h4>
              <p>Administrator</p>
          </div>
      </div>

      <div class="sidebar-menu">

          <p class="sidebar-heading">MAIN MENU</p>

          <a href="<?= $websiteUrl ?>admin/admin-dashboard" class="sidebar-link">
              <i class="bi bi-house-door-fill"></i>
              <span>Dashboard</span>
          </a>

          <a href="<?= $websiteUrl ?>admin/manage-students"
              class="sidebar-link <?= ($websiteAutoUrl == $websiteUrl . '/admin/manage-students') ? 'active' : ''; ?>">
              <i class="bi bi-people"></i>
              <span>Manage Students</span>
          </a>
          <a href="<?= $websiteUrl ?>admin/manage-landlords" class="sidebar-link">
              <i class="bi bi-person"></i>
              <span>Manage Landlords</span>
          </a>

          <div class="sidebar-dropdown">

              <div>
                  <a href="<?= $websiteUrl ?>admin/admin-management" class="sidebar-link dropdown-toggle">
                      <i class="bi bi-shield-check"></i>
                      <span>Admin Management</span>
                      <!-- <i class="bi bi-chevron-down dropdown-arrow"></i> -->
                  </a>
              </div>
              <!-- 

              <div class="sidebar-submenu">
                  <a href="<?= $websiteUrl ?>admin/all-admin">All Administrators</a>
                  <a href="<?= $websiteUrl ?>admin/register-admin">Register New Admin</a>
                  <a href="<?= $websiteUrl ?>admin/admin-activity-logs">Admin Activity Logs</a>
              </div> -->

          </div>

          <a href="<?= $websiteUrl ?>admin/manage-hostel" class="sidebar-link">
              <i class="bi bi-buildings"></i>
              <span>Manage Hostels</span>
              <span class="sidebar-badge">12</span>
          </a>

          <a href="<?= $websiteUrl ?>admin/manage-bookings" class="sidebar-link">
              <i class="bi bi-calendar-check"></i>
              <span>Manage Bookings</span>
          </a>

          <a href="<?= $websiteUrl ?>admin/payment" class="sidebar-link">
              <i class="bi bi-wallet2"></i>
              <span>Payments & Transactions</span>
          </a>

          <a href="<?= $websiteUrl ?>admin/reviews-reports" class="sidebar-link">
              <i class="bi bi-star"></i>
              <span>Reviews & Reports</span>
          </a>

          <p class="sidebar-heading platform-heading">PLATFORM</p>

          <a href="<?= $websiteUrl ?>admin/admin-settings" class="sidebar-link">
              <i class="bi bi-gear"></i>
              <span>Settings</span>
          </a>

      </div>

      <div class="sidebar-logout">
          <a href="logout">
              <i class="bi bi-box-arrow-right"></i>
              <span>Logout</span>
          </a>
      </div>

  </aside>