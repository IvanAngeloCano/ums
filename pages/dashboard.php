<?php
$pageTitle = "Dashboard";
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
        $pageTitle = "Dashboard";
        include '../partials/_sidebar.php';
        ?>
      </div>
      <div class="layout-main-content">

        <div class="card-wrapper">
          <div class="top-card">

            <h2>User Records</h2>

            <div class="top-actions">
              <form method="GET" action="dashboard.php" class="search-form" id="searchForm">
                <input
                  type="text"
                  name="search"
                  id="searchInput"
                  placeholder="Search by name, email, or username"
                  value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>"
                  class="search-input">
                <a href="dashboard.php" class="btn btn--reset btn--secondary">Reset</a>
              </form>

              <button id="openModalBtn" class="btn btn--secondary">+ Add New User</button>
            </div>



          </div>
          <div class="main-card">

            <!-- Add Record Modal -->
            <div id="addModal" class="modal">
              <div class="modal-content">
                <span class="close" id="closeModalBtn"></span>
                <h2>Add New User</h2>
                <form action="" method="POST" class="add-form">
                  <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="fullname" required>
                  </div>
                  <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" required>
                  </div>
                  <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" required>
                  </div>
                  <div class="form-group">
                    <label>Password</label>
                    <input type="text" name="password" required>
                  </div>
                  <div class="form-group">
                    <label>User Role</label>
                    <select name="user_role" required>
                      <option value="">-- Select Role --</option>
                      <option value="Admin">Admin</option>
                      <option value="Staff">Staff</option>
                      <option value="User">User</option>
                    </select>
                  </div>
                  <button type="submit" name="addUser" class="btn btn--primary">Save</button>
                </form>
              </div>
            </div>

            <!-- PHP for handling form submission (add) -->
            <?php
            if (isset($_POST['addUser'])) {
              $fullname = $_POST['fullname'];
              $email = $_POST['email'];
              $username = $_POST['username'];
              $password = $_POST['password'];
              $user_role = $_POST['user_role'];

              if (empty($fullname) || empty($email) || empty($username) || empty($password) || empty($user_role)) {
                echo "<script>alert('Please fill in all fields.');</script>";
              } else {
                $check = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' OR email='$email'");
                if (mysqli_num_rows($check) > 0) {
                  echo "<script>alert('Username or email already exists!');</script>";
                } else {
                  $insert = mysqli_query($conn, "INSERT INTO users (fullname, email, username, password, user_role)
                                       VALUES ('$fullname', '$email', '$username', '$password', '$user_role')");
                  if ($insert) {
                    echo "<script>alert('Record added successfully!'); window.location.href='dashboard.php';</script>";
                  } else {
                    echo "<script>alert('Error adding record.');</script>";
                  }
                }
              }
            }
            ?>

            <!-- Edit Record Modal -->
            <div id="editModal" class="modal">
              <div class="modal-content">
                <span class="close" id="closeEditModalBtn"></span>
                <h2>Edit User</h2>
                <form action="" method="POST" class="edit-form" id="editForm">
                  <input type="hidden" name="edit_id" id="edit_id">

                  <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="edit_fullname" id="edit_fullname" required>
                  </div>

                  <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="edit_email" id="edit_email" required>
                  </div>

                  <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="edit_username" id="edit_username" required>
                  </div>

                  <div class="form-group">
                    <label>User Role</label>
                    <select name="edit_user_role" id="edit_user_role" required>
                      <option value="">-- Select Role --</option>
                      <option value="Admin">Admin</option>
                      <option value="Staff">Staff</option>
                      <option value="User">User</option>
                    </select>
                  </div>

                  <button type="submit" name="updateUser" class="btn btn--primary">Save Changes</button>
                </form>
              </div>
            </div>

            <!-- PHP for handling form submission (edit) -->
            <?php
            if (isset($_POST['updateUser'])) {
              $id = $_POST['edit_id'];
              $fullname = $_POST['edit_fullname'];
              $email = $_POST['edit_email'];
              $username = $_POST['edit_username'];
              $user_role = $_POST['edit_user_role'];

              if (empty($fullname) || empty($email) || empty($username) || empty($user_role)) {
                echo "<script>alert('Please fill in all fields.');</script>";
              } else {
                $update = mysqli_query($conn, "UPDATE users 
                                   SET fullname='$fullname', 
                                       email='$email', 
                                       username='$username', 
                                       user_role='$user_role' 
                                   WHERE id='$id'");

                if ($update) {
                  echo "<script>alert('Record updated successfully!'); window.location.href='dashboard.php';</script>";
                } else {
                  echo "<script>alert('Error updating record.');</script>";
                }
              }
            }
            ?>



            <table cellspacing="0" width="100%">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Full Name</th>
                  <th>Email</th>
                  <th>Username</th>
                  <th>Role</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php
                if (isset($_GET['search']) && !empty($_GET['search'])) {
                  $search = $_GET['search'];
                  $query = "SELECT * FROM users 
            WHERE fullname LIKE '%$search%' 
               OR email LIKE '%$search%' 
               OR username LIKE '%$search%'";
                } else {
                  $query = "SELECT * FROM users";
                }

                $result = mysqli_query($conn, $query);

                if (mysqli_num_rows($result) > 0) {
                  while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>
                  <td>{$row['id']}</td>
                  <td>{$row['fullname']}</td>
                  <td>{$row['email']}</td>
                  <td>{$row['username']}</td>
                  <td>{$row['user_role']}</td>
                  <td>
                    <a 
                      class='editBtn' 
                      data-id='{$row['id']}'
                      data-fullname='{$row['fullname']}'
                      data-email='{$row['email']}'
                      data-username='{$row['username']}'
                      data-role='{$row['user_role']}'>
                      <span class=\"material-symbols-outlined\">edit</span>
                    </a>


                    <a href='..\config\delete-user.php?id={$row['id']}' onclick='return confirm(\"Are you sure you want to delete this record?\")'>
                      <span class=\"material-symbols-outlined\">delete</span>
                    </a>
                  </td>

                </tr>";
                  }
                } else {
                  echo "<tr><td colspan='6' style='text-align:center;'>No records found.</td></tr>";
                }
                ?>
              </tbody>
            </table>
          </div>
        </div>

      </div>
    </div>

  </section>
</body>

<script>
  const modal = document.getElementById("addModal");
  const openBtn = document.getElementById("openModalBtn");
  const closeBtn = document.getElementById("closeModalBtn");

  openBtn.addEventListener("click", () => modal.classList.add("show"));
  closeBtn.addEventListener("click", () => modal.classList.remove("show"));

  window.addEventListener("click", (e) => {
    if (e.target === modal) modal.classList.remove("show");
  });



  const editModal = document.getElementById("editModal");
  const closeEditBtn = document.getElementById("closeEditModalBtn");

  document.querySelectorAll(".editBtn").forEach((btn) => {
    btn.addEventListener("click", () => {
      document.getElementById("edit_id").value = btn.dataset.id;
      document.getElementById("edit_fullname").value = btn.dataset.fullname;
      document.getElementById("edit_email").value = btn.dataset.email;
      document.getElementById("edit_username").value = btn.dataset.username;
      document.getElementById("edit_user_role").value = btn.dataset.role;
      editModal.classList.add("show");
    });
  });

  closeEditBtn.addEventListener("click", () => editModal.classList.remove("show"));
  window.addEventListener("click", (e) => {
    if (e.target === editModal) editModal.classList.remove("show");
  });



  const searchInput = document.getElementById("searchInput");

  // Trigger search automatically on typing
  searchInput.addEventListener("input", () => {
    clearTimeout(window.searchTimer);
    window.searchTimer = setTimeout(() => {
      document.getElementById("searchForm").submit();
    }, 400); // small delay to avoid instant reload every keystroke
  });
</script>



</html>