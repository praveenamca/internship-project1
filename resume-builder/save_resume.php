<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
  header("Location: auth/login.php");
  exit();
}

$user_id   = $_SESSION['user_id'];
$name      = $_POST['name'];
$title     = $_POST['title'];
$objective = $_POST['objective'];
$skills    = $_POST['skills'];
$experience= $_POST['experience'];
$education = $_POST['education'];

$stmt = $conn->prepare("INSERT INTO resumes (user_id, name, title, objective, skills, experience, education)
                        VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("issssss", $user_id, $name, $title, $objective, $skills, $experience, $education);

if ($stmt->execute()) {
  echo "Resume saved successfully! <a href='fetch_resume.php'>View Resume</a>";
} else {
  echo "Error: " . $conn->error;
}
?>
