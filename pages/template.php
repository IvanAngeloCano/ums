<?php
$pageTitle = "Dashboard";
include '../partials/_head.php';
include '../config/db.php';
?>

<body>
  <section class="section-main">
    <div class="rectangle rectangle--big-r"></div>
    <div class="rectangle rectangle--small-r"></div>

    <div class="layout">
      <div class="layout-sidebar">
        <?php
        $pageTitle = "Template";
        include '../partials/_sidebar.php';
        ?>
      </div>
      <div class="layout-main-content">

      </div>
    </div>

  </section>
</body>




</html>