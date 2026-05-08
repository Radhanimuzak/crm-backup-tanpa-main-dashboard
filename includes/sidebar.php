<?php

/* Base URL */
$base = defined('BASE_URL')
  ? BASE_URL
  : "/kaiadmin-lite-1.2.0/";

/* Logo */
$logo = $base . "assets/img/logo_crm.png";

?>

<style>
  /* TAMBAHAN: Bigger logo header */
  .logo-header {
    height: 95px;
    display: flex;
    align-items: center;
    padding-left: 20px;
  }

  /* TAMBAHAN: Resize logo image */
  .logo-header .logo img {
    height: 48px;
    transform: scale(1.6);
    transform-origin: left center;
  }

  /* TAMBAHAN: Sidebar gradient theme */
  .sidebar {
    background: linear-gradient(180deg,
        #1e293b 0%,
        #0f172a 100%);
  }

  /* TAMBAHAN: Rounded menu item */
  .sidebar .nav-item>a {
    border-radius: 10px;
    margin: 4px 8px;
  }

  /* TAMBAHAN: Better active effect */
  .sidebar .nav-item.active>a {
    background: rgba(255, 255, 255, .08);
  }
</style>

<!-- Sidebar -->
<div class="sidebar" data-background-color="dark">
  <div class="sidebar-logo">

    <!-- Logo Header -->
    <div class="logo-header" data-background-color="dark">
      <a href="<?= $base ?>dashboard/main.php" class="logo">
        <img src="<?= $logo ?>" alt="logo" />
      </a>

      <div class="nav-toggle">
        <button class="btn btn-toggle toggle-sidebar">
          <i class="gg-menu-right"></i>
        </button>
        <button class="btn btn-toggle sidenav-toggler">
          <i class="gg-menu-left"></i>
        </button>
      </div>

      <button class="topbar-toggler more">
        <i class="gg-more-vertical-alt"></i>
      </button>
    </div>
    <!-- End Logo Header -->

  </div>

        <div class="sidebar-wrapper scrollbar scrollbar-inner">
          <div class="sidebar-content"> 
            <ul class="nav nav-secondary">
              <!--<li class="nav-item <?= $activeMenu['dashboard'] ? 'show' : '' ?>" id="dashboard">
                <a
                  data-bs-toggle="collapse"
                  href="#dashboard"
                  class="collapsed"
                  aria-expanded="false"
                ><a href="<?= BASE_URL ?>dashboard/main.php" class="load-page nav-link <?= $activeMenu['dashboard'] ?>" data-page="main.php">
                  <i class="fas fa-home"></i>
                  <p>Dashboard</p></a>
                </a>
              </li>-->
              <li class="nav-item <?= $activeMenu['main'] ?>">
                <a href="<?= BASE_URL ?>dashboard/main.php" data-page="main.php">
                  <i class="fas fa-home"></i>
                  <p>Dashboard</p>
                </a>
              </li>
              <!--<li class="nav-item <?= $activeMenu['dashboard'] ?>">
                <a href="widgets.html">
                  <i class="fas fa-home"></i>
                  <p>Dashboard1</p>
                </a>
              </li>-->
              <?php if (in_array('manage_user', PERMISSIONS)) { ?>
              <li class="nav-item <?= $activeMenu['user_parent'] ?>">
                <a
                  data-bs-toggle="collapse"
                  href="#user"
                  class="collapsed"
                  aria-expanded="false"
                >
                <!--<a data-bs-toggle="collapse" href="#user" aria-expanded="<?= $activeMenu['user_parent'] ? 'true' : 'false' ?>" aria-controls="user">-->
                  <i class="fas fa-user-circle"></i>
                  <p>User Management</p>
                  <span class="caret"></span>
                </a>
                <div class="collapse <?= $activeMenu['user_parent'] ? 'show' : '' ?>" id="user">
                  <ul class="nav nav-collapse">
                    <li class="<?= $activeMenu['user'] ?>">
                      <a href="<?= BASE_URL ?>user/user.php" class="load-page" data-page="user.php">
                        <span class="sub-item">User</span>
                      </a>
                    </li>
                    <li class="<?= $activeMenu['division'] ?>">
                      <a href="<?= BASE_URL ?>user/division.php" class="load-page" data-page="division.php">
                        <span class="sub-item">Division</span>
                      </a>
                    </li>
                    <li class="<?= $activeMenu['unit'] ?>">
                      <a href="<?= BASE_URL ?>user/unit.php" class="load-page" data-page="unit.php">
                        <span class="sub-item">Unit</span>
                      </a>
                    </li>
                    <!--<li>
                      <a href="#" class="load-page" data-page="user_list.php">
                        <span class="sub-item">Module</span>
                      </a>
                    </li>-->
                    <li class="<?= $activeMenu['role'] ?>">
                      <a href="<?= BASE_URL ?>user/role.php" class="load-page" data-page="role.php">
                        <span class="sub-item">Roles</span>
                      </a>
                    </li>
                    <li class="<?= $activeMenu['role_pms'] ?>">
                      <a href="<?= BASE_URL ?>user/role_pms.php" class="load-page" data-page="role_pms.php">
                        <span class="sub-item">Role Permissions</span>
                      </a>
                    </li>
                  </ul>
                </div>
              </li>
              <?php } ?>
              <?php if (in_array('view_data', PERMISSIONS) || in_array('add_data', PERMISSIONS) || in_array('edit_data', PERMISSIONS) || in_array('delete_data', PERMISSIONS)) { ?>
              <li class="nav-item <?= $activeMenu['sale_parent'] ?>">
                <a
                  data-bs-toggle="collapse"
                  href="#sale"
                  class="collapsed"
                  aria-expanded="false"
                >
                  <i class="fas fa-chart-line"></i>
                  <p>Sale Management</p>
                  <span class="caret"></span>
                </a>
                <div class="collapse <?= $activeMenu['sale_parent'] ? 'show' : '' ?>" id="sale">
                  <ul class="nav nav-collapse">
                    <li class="<?= $activeMenu['product'] ?>">
                      <a href="<?= BASE_URL ?>sale/product.php" class="load-page" data-page="product.php">
                        <span class="sub-item">Product</span>
                      </a>
                    </li>
                    <li class="<?= $activeMenu['lead'] ?>">
                      <a href="<?= BASE_URL ?>sale/lead.php" class="load-page" data-page="lead.php">
                        <span class="sub-item">Lead</span>
                      </a>
                    </li>
                    <li class="<?= $activeMenu['task'] ?>">
                      <a href="<?= BASE_URL ?>sale/task.php" class="load-page" data-page="task.php">
                        <span class="sub-item">Tasks</span>
                      </a>
                    </li>
                    <li class="<?= $activeMenu['opportunity'] ?>">
                      <a href="<?= BASE_URL ?>sale/opportunity.php" class="load-page" data-page="opportunity.php">
                        <span class="sub-item">Opportunity</span>
                      </a>
                    </li>
                    <li class="<?= $activeMenu['quote'] ?>">
                      <a href="<?= BASE_URL ?>sale/quote.php" class="load-page" data-page="quote.php">
                        <span class="sub-item">Quote</span>
                      </a>
                    </li>
                    <li class="<?= $activeMenu['customer'] ?>">
                      <a href="<?= BASE_URL ?>sale/customer.php" class="load-page" data-page="customer.php">
                        <span class="sub-item">Customer</span>
                      </a>
                    </li>
                    <!--<li class="<?= $activeMenu['role_pms'] ?>">
                      <a href="role_pms.php" class="load-page" data-page="role_pms.php">
                        <span class="sub-item">Role Permissions</span>
                      </a>
                    </li>-->
                  </ul>
                </div>
              </li>
              <li class="nav-item <?= $activeMenu['cs_parent'] ?>">
                <a
                  data-bs-toggle="collapse"
                  href="#cs"
                  class="collapsed"
                  aria-expanded="false"
                >
                  <i class="fas fa-handshake"></i>
                  <p>Customer Support</p>
                  <span class="caret"></span>
                </a>
                <div class="collapse <?= $activeMenu['cs_parent'] ? 'show' : '' ?>" id="cs">
                  <ul class="nav nav-collapse">
                    <li class="<?= $activeMenu['workOrder'] ?>">
                      <a href="<?= BASE_URL ?>cs/workOrder.php" class="load-page" data-page="workOrder.php">
                        <span class="sub-item">Work Order</span>
                      </a>
                    </li>
                    <!--<li class="<?= $activeMenu['lead'] ?>">
                      <a href="<?= BASE_URL ?>sale/lead.php" class="load-page" data-page="lead.php">
                        <span class="sub-item">Lead</span>
                      </a>
                    </li>
                    <li class="<?= $activeMenu['task'] ?>">
                      <a href="<?= BASE_URL ?>sale/task.php" class="load-page" data-page="task.php">
                        <span class="sub-item">Tasks</span>
                      </a>
                    </li>
                    <li class="<?= $activeMenu['opportunity'] ?>">
                      <a href="<?= BASE_URL ?>sale/opportunity.php" class="load-page" data-page="opportunity.php">
                        <span class="sub-item">Opportunity</span>
                      </a>
                    </li>
                    <li class="<?= $activeMenu['quote'] ?>">
                      <a href="<?= BASE_URL ?>sale/quote.php" class="load-page" data-page="quote.php">
                        <span class="sub-item">Quote</span>
                      </a>
                    </li>
                    <li class="<?= $activeMenu['customer'] ?>">
                      <a href="<?= BASE_URL ?>sale/customer.php" class="load-page" data-page="customer.php">
                        <span class="sub-item">Customer</span>
                      </a>
                    </li>-->
                  </ul>
                </div>
              </li>
              <li class="nav-item <?= $activeMenu['at_parent'] ?>">
                <a
                  data-bs-toggle="collapse"
                  href="#at"
                  class="collapsed"
                  aria-expanded="false"
                >
                  <i class="fab fa-searchengin"></i>
                  <p>Audit Trail</p>
                  <span class="caret"></span>
                </a>
                <div class="collapse <?= $activeMenu['at_parent'] ? 'show' : '' ?>" id="at">
                  <ul class="nav nav-collapse">
                    <li class="<?= $activeMenu['auditTrail'] ?>">
                      <a href="<?= BASE_URL ?>auditTrail/auditTrail.php" class="load-page" data-page="auditTrail.php">
                        <span class="sub-item">Audit Trail</span>
                      </a>
                    </li>
                    <!--<li class="<?= $activeMenu['lead'] ?>">
                      <a href="<?= BASE_URL ?>sale/lead.php" class="load-page" data-page="lead.php">
                        <span class="sub-item">Lead</span>
                      </a>
                    </li>
                    <li class="<?= $activeMenu['task'] ?>">
                      <a href="<?= BASE_URL ?>sale/task.php" class="load-page" data-page="task.php">
                        <span class="sub-item">Tasks</span>
                      </a>
                    </li>
                    <li class="<?= $activeMenu['opportunity'] ?>">
                      <a href="<?= BASE_URL ?>sale/opportunity.php" class="load-page" data-page="opportunity.php">
                        <span class="sub-item">Opportunity</span>
                      </a>
                    </li>
                    <li class="<?= $activeMenu['quote'] ?>">
                      <a href="<?= BASE_URL ?>sale/quote.php" class="load-page" data-page="quote.php">
                        <span class="sub-item">Quote</span>
                      </a>
                    </li>
                    <li class="<?= $activeMenu['customer'] ?>">
                      <a href="<?= BASE_URL ?>sale/customer.php" class="load-page" data-page="customer.php">
                        <span class="sub-item">Customer</span>
                      </a>
                    </li>-->
                  </ul>
                </div>
              </li>
              <?php } ?>
            </ul>
          </div>
        </div>
      </div>
      <!-- End Sidebar -->