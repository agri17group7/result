<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Result Portal - Student</title>
  <style>/* Reset */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: "Poppins", sans-serif;
}

/* Body styling */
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

/* Heading */
h2 {
  color: #2c3e50;
  font-size: 1.8rem;
  margin-bottom: 20px;
  border-bottom: 2px solid #2980b9;
  display: inline-block;
  padding-bottom: 5px;
}

/* Input */
input[type="text"] {
  width: 100%;
  padding: 10px 12px;
  margin: 15px 0;
  border: 1.5px solid #ccc;
  border-radius: 8px;
  transition: 0.3s;
  font-size: 15px;
}

input[type="text"]:focus {
  border-color: #2980b9;
  outline: none;
  box-shadow: 0 0 8px rgba(41, 128, 185, 0.4);
}

/* Buttons */
button {
  background: #2980b9;
  color: #fff;
  padding: 10px 18px;
  border: none;
  border-radius: 8px;
  font-size: 15px;
  cursor: pointer;
  margin: 5px;
  transition: 0.3s;
}

button:hover {
  background: #3498db;
  box-shadow: 0 4px 10px rgba(41, 128, 185, 0.4);
}

/* Teacher Login link */
a {
  display: inline-block;
  margin-top: 10px;
  color: #2980b9;
  text-decoration: none;
  font-weight: 600;
}

a:hover {
  text-decoration: underline;
}

/* Responsive design */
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
    <div class="card shadow p-4">
      <h2 class="text-center mb-4">🎓 Student Result Search</h2>
      <form method="GET" action="view_results.php" class="text-center">
        <div class="mb-3">
          <input type="text" name="year_term" class="form-control" placeholder="Enter Year & Term (e.g., Year 1 - Term 1)" required>
        </div>
        <button type="submit" class="btn btn-primary">Search Result</button>
      </form>
      <div class="text-center mt-3">
        <a href="teacher_login.php" class="btn btn-link">Teacher Login</a>
      </div>
    </div>
  </div>
</body>
</html>