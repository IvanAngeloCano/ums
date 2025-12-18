<?php
$pageTitle = "About";
include '../partials/_head.php';


session_start();
if (!isset($_SESSION['user_id'])) {
  header("Location: ../index.php");
  exit;
}
include '../config/db.php';

?>

<body>
  <section class="section-main">
    <div class="rectangle rectangle--big-r"></div>
    <div class="rectangle rectangle--small-r"></div>

    <div class="layout">
      <div class="layout-sidebar">
        <?php
        include '../partials/_sidebar.php';
        ?>
      </div>
      <div class="layout-main-content">


        <div class="card-wrapper">
          <div class="top-card">
            <h2>MIDTERM PRACTICAL EXAMINATION</h2>
          </div>
          <div class="main-card">
            <h3>
              Ivan Angelo S. Cano - BSIT 3A WMAD
            </h3>
            <p>
              Design taken from a pre-existing system.
            </p>
          </div>
        </div>
      </div>


  </section>
</body>




</html>