<?php

$fullname = $_POST['fullname'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$education = $_POST['education'];
$skills = $_POST['skills'];
$experience = $_POST['experience'];
$projects = $_POST['projects'];

header("Content-Type: application/octet-stream");
header("Content-Disposition: attachment; filename=resume.html");

echo "

<h1>$fullname</h1>

<p>$email</p>
<p>$phone</p>

<h2>Education</h2>
<p>$education</p>

<h2>Skills</h2>
<p>$skills</p>

<h2>Experience</h2>
<p>$experience</p>

<h2>Projects</h2>
<p>$projects</p>

";

?>