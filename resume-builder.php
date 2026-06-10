<?php

session_start();

if(!isset($_SESSION['user'])){
header("Location: login.html");
exit();
}

?>

<!DOCTYPE html>

<html>

<head>

<title>Resume Builder - ResumeForge</title>
<link rel="stylesheet" href="style.css">

</head>

<body>

<nav class="navbar">

<div class="logo">
ResumeForge
</div>

<div class="navlinks">
<a href="dashboard.php">Dashboard</a>
<a href="logout.php">Logout</a>
</div>

</nav>

<section class="hero">

<h1>Resume Builder</h1>

<p>Fill in your details below to generate your resume.</p>

</section>

<div class="formcontainer">

<form action="resume-preview.php" method="POST">

<input type="text" name="fullname" placeholder="Full Name" required>

<input type="email" name="email" placeholder="Email Address" required>

<input type="text" name="phone" placeholder="Phone Number" required>

<input type="text" name="education" placeholder="Education">

<input type="text" name="skills" placeholder="Skills (comma separated)">

<input type="text" name="experience" placeholder="Work Experience">

<input type="text" name="projects" placeholder="Projects">

<button class="mainbutton" type="submit">
Generate Resume
</button>

</form>

</div>

</body>
</html>
