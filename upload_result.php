<?php
session_start();
include "db.php";

if (!isset($_SESSION['teacher'])) {
  header("Location: teacher_login.php");
  exit;
}

$teacher_email = $_SESSION['teacher'];
$year_term = $_POST['year_term'];
$subject = $_POST['subject'];

$target_dir = "uploads/";
if (!file_exists($target_dir)) {
  mkdir($target_dir, 0777, true);
}

$file_name = basename($_FILES["pdf"]["name"]);
$target_file = $target_dir . time() . "_" . $file_name;

if (move_uploaded_file($_FILES["pdf"]["tmp_name"], $target_file)) {
  $conn->query("INSERT INTO results (teacher_email, year_term, subject, file_path) 
                VALUES ('$teacher_email', '$year_term', '$subject', '$target_file')");
  echo "<script>alert('✅ Result Uploaded Successfully!'); window.location='teacher_dashboard.php';</script>";
} else {
  echo "<script>alert('❌ Upload Failed! Try Again.'); window.location='teacher_dashboard.php';</script>";
}
?>