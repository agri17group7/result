<?php
session_start();
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $email = $_POST['email'];
  $password = $_POST['password'];

  $check = $conn->query("SELECT * FROM teachers WHERE email='$email' AND password='$password'");
  if ($check->num_rows > 0) {
    $_SESSION['teacher'] = $email;
    header("Location: teacher_dashboard.php");
    exit;
  } else {
    $error = "Invalid Email or Password!";
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Teacher Login</title>
  <style>/* Reset */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: "Poppins", sans-serif;
}

/* Background and alignment */
body {
  background: linear-gradient(135deg, #6dd5fa, #2980b9);
  height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
}

/* Main card */
.container {
  background: #fff;
  padding: 40px 50px;
  border-radius: 20px;
  box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
  text-align: center;
  width: 360px;
  transition: 0.3s ease-in-out;
}

.container:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25);
}

/* Title */
h2 {
  color: #2c3e50;
  font-size: 1.8rem;
  margin-bottom: 20px;
  border-bottom: 2px solid #2980b9;
  display: inline-block;
  padding-bottom: 5px;
}

/* Input fields */
input[type="email"],
input[type="password"] {
  width: 100%;
  padding: 10px 12px;
  margin: 15px 0;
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

/* Login button */
button {
  background: #2980b9;
  color: #fff;
  padding: 10px 18px;
  border: none;
  border-radius: 8px;
  font-size: 15px;
  cursor: pointer;
  margin-top: 10px;
  transition: 0.3s;
}

button:hover {
  background: #3498db;
  box-shadow: 0 4px 10px rgba(41, 128, 185, 0.4);
}

/* Back link */
a {
  display: inline-block;
  margin-top: 15px;
  color: #2980b9;
  text-decoration: none;
  font-weight: 600;
}

a:hover {
  text-decoration: underline;
}

/* Responsive */
@media (max-width: 420px) {
  .container {
    width: 90%;
    padding: 30px;
  }
  h2 {
    font-size: 1.5rem;
  }
}</style>
</head>
<body class="bg-light">
  <div class="container mt-5">
    <div class="card shadow p-4 mx-auto" style="max-width: 400px;">
      <h3 class="text-center mb-3">👨‍🏫 Teacher Login</h3>
      <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
      <?php endif; ?>
      <form method="POST">
        <div class="mb-3">
          <input type="email" name="email" class="form-control" placeholder="Enter Gmail" required>
        </div>
        <div class="mb-3">
          <input type="password" name="password" class="form-control" placeholder="Enter Password" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Login</button>
      </form>
      <div class="text-center mt-3">
        <a href="index.php">← Back to Student Portal</a>
      </div>
    </div>
  </div>
</body>
</html>