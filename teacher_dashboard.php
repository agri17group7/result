<?php
session_start();
include "db.php";

if (!isset($_SESSION['teacher'])) {
  header("Location: teacher_login.php");
  exit;
}

$email = $_SESSION['teacher'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Teacher Dashboard</title>
 <style>/* Reset */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: "Poppins", sans-serif;
}

/* Background and layout */
body {
  background: linear-gradient(135deg, #6dd5fa, #2980b9);
  height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
}

/* Main card */
.dashboard {
  background: #fff;
  padding: 40px 50px;
  border-radius: 20px;
  box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
  text-align: center;
  width: 420px;
  transition: 0.3s ease-in-out;
}

.dashboard:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25);
}

/* Header text */
h2 {
  color: #2c3e50;
  font-size: 1.6rem;
  margin-bottom: 20px;
}

h2 span {
  color: #2980b9;
  font-weight: 600;
}

/* Form fields */
label {
  display: block;
  text-align: left;
  color: #34495e;
  font-weight: 600;
  margin-top: 10px;
  font-size: 14px;
}

input[type="text"],
input[type="file"] {
  width: 100%;
  padding: 10px 12px;
  margin: 8px 0 15px;
  border: 1.5px solid #ccc;
  border-radius: 8px;
  transition: 0.3s;
  font-size: 15px;
}

input:focus {
  border-color: #2980b9;
  outline: none;
  box-shadow: 0 0 8px rgba(41, 128, 185, 0.4);
}

/* Upload button */
button {
  background: #2980b9;
  color: #fff;
  padding: 10px 18px;
  border: none;
  border-radius: 8px;
  font-size: 15px;
  cursor: pointer;
  transition: 0.3s;
  margin-top: 10px;
}

button:hover {
  background: #3498db;
  box-shadow: 0 4px 10px rgba(41, 128, 185, 0.4);
}

/* Logout link */
a.logout {
  display: inline-block;
  margin-top: 20px;
  color: #2980b9;
  text-decoration: none;
  font-weight: 600;
}

a.logout:hover {
  text-decoration: underline;
}

/* Responsive */
@media (max-width: 450px) {
  .dashboard {
    width: 90%;
    padding: 30px;
  }
  h2 {
    font-size: 1.4rem;
  }
}</style>
</head>
<body class="bg-light">
  <div class="container mt-5">
    <div class="card shadow p-4">
      <h3 class="mb-4 text-center">👨‍🏫 Welcome, <?php echo htmlspecialchars($email); ?></h3>
      <form action="upload_result.php" method="POST" enctype="multipart/form-data">
        <div class="mb-3">
          <label>Year & Term:</label>
          <input type="text" name="year_term" class="form-control" placeholder="e.g., Year 2 - Term 1" required>
        </div>
        <div class="mb-3">
          <label>Subject:</label>
          <input type="text" name="subject" class="form-control" placeholder="e.g., Soil Science" required>
        </div>
        <div class="mb-3">
          <label>Upload Result (PDF):</label>
          <input type="file" name="pdf" class="form-control" accept="application/pdf" required>
        </div>
        <button type="submit" class="btn btn-success w-100">📤 Upload Result</button>
      </form>

      <div class="text-center mt-3">
        <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
      </div>
    </div>
  </div>
</body>
</html>