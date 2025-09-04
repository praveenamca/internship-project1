<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit();
}
?>

<?php include 'navbar.html'; ?>

<h1>Welcome to Resume Dashboard</h1>
<p><a href="resume_form.html">Create Resume</a></p>
<p><a href="fetch_resume.php">View Latest Resume</a></p>
<p><a href="auth/logout.php">Logout</a></p>
