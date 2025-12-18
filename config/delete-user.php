<?php
include 'db.php';
session_start();

if (isset($_GET['id'])) {
  $id = $_GET['id'];

  $delete = mysqli_query($conn, "DELETE FROM users WHERE id='$id'");

  if ($delete) {
    echo "<script>alert('Record deleted successfully!'); window.location.href='../pages/dashboard.php';</script>";
  } else {
    echo "<script>alert('Error deleting record.'); window.location.href='../pages/dashboard.php';</script>";
  }
} else {
  echo "<script>window.location.href='../pages/dashboard.php';</script>";
}
?>
