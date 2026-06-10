<?php

session_start();

if(!isset($_SESSION['user'])){
header("Location: login.html");
exit();
}

$fullname = $_POST['fullname'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$education = $_POST['education'];
$skills = $_POST['skills'];
$experience = $_POST['experience'];
$projects = $_POST['projects'];

?>

<!DOCTYPE html>

<html>

<head>

<title>Resume Preview</title>
<link rel="stylesheet" href="style.css">

<style>

.resume{
max-width:700px;
margin:40px auto;
background:#111;
padding:40px;
border-radius:10px;
}

.resume h1{
margin-bottom:10px;
}

.resume h2{
margin-top:25px;
color:#7a5cff;
}

.resume p{
margin-top:5px;
line-height:1.6;
}

.downloadbtn{
display:block;
margin:30px auto;
width:200px;
text-align:center;
}

</style>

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

<div class="resume">

<h1><?php echo $fullname; ?></h1>

<p><?php echo $email; ?></p>
<p><?php echo $phone; ?></p>

<h2>Education</h2>
<p><?php echo $education; ?></p>

<h2>Skills</h2>
<p><?php echo $skills; ?></p>

<h2>Experience</h2>
<p><?php echo $experience; ?></p>

<h2>Projects</h2>
<p><?php echo $projects; ?></p>

</div>

<form action="download-resume.php" method="POST">

<input type="hidden" name="fullname" value="<?php echo $fullname; ?>">
<input type="hidden" name="email" value="<?php echo $email; ?>">
<input type="hidden" name="phone" value="<?php echo $phone; ?>">
<input type="hidden" name="education" value="<?php echo $education; ?>">
<input type="hidden" name="skills" value="<?php echo $skills; ?>">
<input type="hidden" name="experience" value="<?php echo $experience; ?>">
<input type="hidden" name="projects" value="<?php echo $projects; ?>">

<button class="mainbutton downloadbtn">
Download Resume
</button>

</form>

</body>
</html>
