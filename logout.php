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
<?php
session_start();
session_destroy();
header("Location: teacher_login.php");
?>