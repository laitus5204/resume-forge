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

<title>Dashboard - ResumeForge</title>
<link rel="stylesheet" href="style.css">

</head>

<body>

<nav class="navbar">

<div class="logo">
ResumeForge
</div>

<div class="navlinks">
<a href="logout.php">Logout</a>
</div>

</nav>

<section class="hero">

<h1>Welcome, <?php echo $_SESSION['user']; ?></h1>
<p>Your resume builder dashboard</p>

</section>

<div class="dashboard">

<div class="dashboardcard">

<h2>Create Resume</h2>

<p>
Start building a new professional resume.
</p>

<a class="mainbutton" href="resume-builder.php">
Start
</a>

</div>

<div class="dashboardcard">

<h2>Edit Resume</h2>

<p>
Update your resume details anytime.
</p>

<a class="mainbutton" href="resume-builder.php">
Edit
</a>

</div>

<div class="dashboardcard">

<h2>Preview Resume</h2>

<p>
View your resume layout before downloading.
</p>

<a class="mainbutton" href="resume-builder.php">
Preview
</a>

</div>

</div>

</body>
</html>