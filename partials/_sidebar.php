<?php
// Define the navigation items and their corresponding page titles
$nav_items = [
  "Dashboard" => ["icon" => "dashboard", "url" => "dashboard.php"],
  "About" => ["icon" => "info", "url" => "about.php"],
  // "Archived" => ["icon" => "inventory_2", "url" => "archived.php"],
  // "Disposal" => ["icon" => "delete", "url" => "disposal.php"],
  // "Reports" => ["icon" => "bar_chart", "url" => "reports.php"],
  // "User Management" => ["icon" => "manage_accounts", "url" => "user-management.php"],
];

// NOTE: Assumes $pageTitle is defined in the calling file (e.g., $pageTitle = "Dashboard";)

include '../config/db.php';


?>

<section class="sidebar">
  <div class="logo-wrapper">
    <img src="../assets/images/UMS-logo.png" alt="UMS Logo">
    <h2>UMS</h2>
  </div>

  <!-- <a href="" class="add-button">
    <span class="material-symbols-outlined icon">
      add_2
    </span>
    Add new
  </a> -->

  <div class="navigation-wrapper">
    <ul>
      <?php foreach ($nav_items as $title => $data):
        // Check if the current item title matches the set $pageTitle
        $is_active = ($pageTitle === $title) ? ' active' : '';
      ?>
        <a href="<?php echo $data['url']; ?>">
          <li class="nav-item<?php echo $is_active; ?>">

            <span class="material-symbols-outlined icon">
              <?php echo $data['icon']; ?>
            </span>
            <?php echo $title; ?>

          </li>
        </a>
      <?php endforeach; ?>
    </ul>
  </div>


  <div class="profile-wrapper">
    <div class="profile-card">
      <!-- <img src="../assets/images/LSPU-logo.png" alt=""> -->
      <div class="profile-info">
        <h3><?php echo $_SESSION['fullname']; ?></h3>
        <i><?php echo $_SESSION['user_role']; ?></i>
      </div>
      <a href="../logout.php" onclick='return confirm("Are you sure you want to logout?")'>
        <span class="material-symbols-outlined icon">
          logout
        </span>
      </a>
    </div>
  </div>
</section>