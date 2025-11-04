<?php
include "db.php";
$year_term = $_GET['year_term'];
$sql = "SELECT * FROM results WHERE year_term LIKE '%$year_term%'";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Results for <?php echo htmlspecialchars($year_term); ?></title>
  <style>/* Global Style */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: 'Poppins', sans-serif;
}

/* Background */
body {
  background: linear-gradient(135deg, #6dd5fa, #2980b9);
  color: #333;
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
}

/* Main Result Box */
.container {
  max-width: 600px;
  width: 90%;
  background: #fff;
  padding: 40px 45px;
  border-radius: 20px;
  box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
  transition: 0.3s ease-in-out;
  text-align: center;
}

.container:hover {
  transform: translateY(-5px);
  box-shadow: 0 12px 35px rgba(0, 0, 0, 0.25);
}

/* Title */
h2 {
  color: #2b5acf;
  font-size: 1.8rem;
  margin-bottom: 25px;
  border-bottom: 2px solid #2980b9;
  display: inline-block;
  padding-bottom: 5px;
}

/* Information text */
.info {
  margin: 15px 0;
  font-size: 16px;
  color: #444;
  text-align: left;
}

.info strong {
  color: #2c3e50;
}

/* Button group */
.btn-group {
  margin-top: 30px;
  text-align: center;
}

/* Buttons */
a.button {
  display: inline-block;
  background: #2980b9;
  color: #fff;
  padding: 10px 20px;
  margin: 8px;
  border-radius: 8px;
  text-decoration: none;
  font-weight: 600;
  transition: 0.3s;
}

a.button:hover {
  background: #3498db;
  box-shadow: 0 4px 12px rgba(41, 128, 185, 0.4);
}

/* Responsive layout */
@media (max-width: 480px) {
  .container {
    padding: 30px 25px;
  }
  h2 {
    font-size: 1.5rem;
  }
  .info {
    font-size: 15px;
  }
  a.button {
    padding: 8px 15px;
  }
}</style>
</head>
<body class="bg-light">
  <div class="container mt-5">
    <div class="card shadow p-4">
      <h3 class="mb-4 text-center">📄 Results for <?php echo htmlspecialchars($year_term); ?></h3>

      <?php if ($result->num_rows > 0): ?>
        <table class="table table-bordered">
          <thead class="table-dark">
            <tr>
              <th>Subject</th>
              <th>Uploaded By</th>
              <th>View</th>
              <th>Uploaded At</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
              <tr>
                <td><?php echo htmlspecialchars($row['subject']); ?></td>
                <td><?php echo htmlspecialchars($row['teacher_email']); ?></td>
                <td><a href="<?php echo $row['file_path']; ?>" target="_blank" class="btn btn-sm btn-success">View PDF</a></td>
                <td><?php echo $row['uploaded_at']; ?></td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      <?php else: ?>
        <p class="text-center text-danger">No results found for this term.</p>
      <?php endif; ?>
      <div class="text-center mt-3">
        <a href="index.php" class="btn btn-secondary">🔙 Back</a>
      </div>
    </div>
  </div>
</body>
</html>